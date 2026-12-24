<?php

namespace App\Http\Controllers;

use App\Models\AutorizacionPublicacion;
use App\Models\Recuerdo;
use App\Models\Testimonio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicacionFamiliarController extends Controller
{
    /**
     * Verificar que el usuario sea un familiar.
     */
    private function verificarFamiliar(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isFamilyMember(),
            403,
            'No tienes permiso para acceder a este espacio.'
        );
    }

    /**
     * Obtener la autorización vigente del familiar.
     */
    private function obtenerAutorizacion()
    {
        return AutorizacionPublicacion::where('familiar_id', auth()->id())
            ->whereNull('revocada_en')
            ->where('fecha_inicio', '<=', now())
            ->where('fecha_fin', '>', now())
            ->latest('fecha_inicio')
            ->first();
    }

    /**
     * Mostrar el espacio privado del familiar.
     */
    public function inicio()
    {
        $this->verificarFamiliar();

        $familiar = auth()->user();
        $fallecido = $familiar->fallecido;

        $autorizacion = $this->obtenerAutorizacion();

        $recuerdosUsados = 0;
        $testimoniosUsados = 0;

        if ($autorizacion) {
            $recuerdosUsados = Recuerdo::where('familiar_id', $familiar->id)
                ->where('created_at', '>=', $autorizacion->fecha_inicio)
                ->where('created_at', '<=', now())
                ->count();

            $testimoniosUsados = Testimonio::where('familiar_id', $familiar->id)
                ->where('created_at', '>=', $autorizacion->fecha_inicio)
                ->where('created_at', '<=', now())
                ->count();
        }

        return view('familiar.inicio', compact(
            'familiar',
            'fallecido',
            'autorizacion',
            'recuerdosUsados',
            'testimoniosUsados'
        ));
    }

    /**
     * Publicar un testimonio.
     */
    public function publicarTestimonio(Request $request)
    {
        $this->verificarFamiliar();

        $request->validate([
            'contenido' => ['required', 'string', 'min:5', 'max:5000'],
        ]);

        $familiar = auth()->user();

        if (!$familiar->fallecido_id || !$familiar->fallecido) {
            throw ValidationException::withMessages([
                'contenido' => 'Tu cuenta no tiene un memorial vinculado.',
            ]);
        }

        DB::transaction(function () use ($familiar, $request) {

            $autorizacion = AutorizacionPublicacion::where(
                'familiar_id',
                $familiar->id
            )
                ->whereNull('revocada_en')
                ->where('fecha_inicio', '<=', now())
                ->where('fecha_fin', '>', now())
                ->lockForUpdate()
                ->latest('fecha_inicio')
                ->first();

            if (!$autorizacion) {
                throw ValidationException::withMessages([
                    'contenido' => 'No tienes una autorización vigente para publicar.',
                ]);
            }

            $cantidad = Testimonio::where('familiar_id', $familiar->id)
                ->where('created_at', '>=', $autorizacion->fecha_inicio)
                ->where('created_at', '<=', now())
                ->count();

            if ($cantidad >= 1) {
                throw ValidationException::withMessages([
                    'contenido' => 'Ya publicaste un testimonio durante esta autorización.',
                ]);
            }

            Testimonio::create([
                'fallecido_id' => $familiar->fallecido_id,
                'familiar_id' => $familiar->id,
                'contenido' => $request->contenido,
                'estado' => 'pendiente',
            ]);
        });

        return back()->with(
            'success',
            'Tu testimonio fue enviado y está pendiente de aprobación.'
        );
    }

    /**
     * Publicar una fotografía.
     */
    public function publicarRecuerdo(Request $request)
    {
        $this->verificarFamiliar();

        $request->validate([
            'fotografia' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ]);

        $familiar = auth()->user();

        if (!$familiar->fallecido_id || !$familiar->fallecido) {
            throw ValidationException::withMessages([
                'fotografia' => 'Tu cuenta no tiene un memorial vinculado.',
            ]);
        }

        $rutaFotografia = null;

        try {
            DB::transaction(function () use (
                $familiar,
                $request,
                &$rutaFotografia
            ) {
                $autorizacion = AutorizacionPublicacion::where(
                    'familiar_id',
                    $familiar->id
                )
                    ->whereNull('revocada_en')
                    ->where('fecha_inicio', '<=', now())
                    ->where('fecha_fin', '>', now())
                    ->lockForUpdate()
                    ->latest('fecha_inicio')
                    ->first();

                if (!$autorizacion) {
                    throw ValidationException::withMessages([
                        'fotografia' => 'No tienes una autorización vigente para publicar.',
                    ]);
                }

                $cantidad = Recuerdo::where('familiar_id', $familiar->id)
                    ->where('created_at', '>=', $autorizacion->fecha_inicio)
                    ->where('created_at', '<=', now())
                    ->count();

                if ($cantidad >= 2) {
                    throw ValidationException::withMessages([
                        'fotografia' => 'Ya alcanzaste el límite de dos fotografías.',
                    ]);
                }

                $rutaFotografia = $request->file('fotografia')
                    ->store('recuerdos', 'public');

                Recuerdo::create([
                    'fallecido_id' => $familiar->fallecido_id,
                    'familiar_id' => $familiar->id,
                    'fotografia' => $rutaFotografia,
                    'descripcion' => $request->descripcion,
                    'estado' => 'pendiente',
                ]);
            });
        } catch (\Throwable $e) {
            if ($rutaFotografia) {
                Storage::disk('public')->delete($rutaFotografia);
            }

            throw $e;
        }

        return back()->with(
            'success',
            'Tu fotografía fue enviada y está pendiente de aprobación.'
        );
    }
}
