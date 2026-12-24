<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AutorizacionPublicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AutorizacionPublicacionController extends Controller
{
    private function verificarAdministrador(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdministrator(),
            403,
            'No tienes autorización para acceder a este módulo.'
        );
    }

    /**
     * Mostrar familiares y sus autorizaciones.
     */
    public function index()
    {
        $this->verificarAdministrador();

        $familiares = User::where('role', 'familiar')
            ->where('is_active', true)
            ->with('fallecido')
            ->orderBy('name')
            ->get();

        $autorizaciones = AutorizacionPublicacion::with([
            'familiar',
            'administrador',
        ])->latest()->paginate(15);

        return view('admin.autorizaciones.index', compact(
            'familiares',
            'autorizaciones'
        ));
    }

    /**
     * Conceder 30 minutos de publicación.
     */
    public function autorizar(User $familiar)
    {
        $this->verificarAdministrador();

        abort_unless(
            $familiar->isFamilyMember() && $familiar->is_active,
            404
        );

        DB::transaction(function () use ($familiar) {

            $ahora = now();

            // Revocar cualquier autorización que siga vigente.
            AutorizacionPublicacion::where('familiar_id', $familiar->id)
                ->whereNull('revocada_en')
                ->where('fecha_fin', '>', $ahora)
                ->update([
                    'revocada_en' => $ahora,
                ]);

            // Crear una nueva autorización de 30 minutos.
            AutorizacionPublicacion::create([
                'familiar_id' => $familiar->id,
                'autorizado_por' => auth()->id(),
                'fecha_inicio' => $ahora,
                'fecha_fin' => $ahora->copy()->addMinutes(30),
            ]);
        });

        return back()->with(
            'success',
            'Se concedieron 30 minutos de publicación al familiar.'
        );
    }

    /**
     * Revocar una autorización.
     */
    public function revocar(AutorizacionPublicacion $autorizacion)
    {
        $this->verificarAdministrador();

        if (
            $autorizacion->revocada_en === null &&
            $autorizacion->fecha_fin->isFuture()
        ) {
            $autorizacion->update([
                'revocada_en' => now(),
            ]);
        }

        return back()->with(
            'success',
            'La autorización fue revocada.'
        );
    }
}
