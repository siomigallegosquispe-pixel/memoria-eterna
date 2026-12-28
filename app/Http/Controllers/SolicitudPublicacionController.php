<?php

namespace App\Http\Controllers;

use App\Models\AutorizacionPublicacion;
use App\Models\Fallecido;
use App\Models\SolicitudPublicacion;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SolicitudPublicacionController extends Controller
{
    private function verificarAdministrador(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdministrator(),
            403,
            'No tienes autorización para acceder a este módulo.'
        );
    }

    public function solicitar(Fallecido $fallecido)
    {
        $resultado = DB::transaction(function () use ($fallecido) {
            $familiar = User::whereKey(auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $familiar->isFamilyMember()
                && $familiar->is_active
                && $fallecido->is_active
                && (int) $familiar->fallecido_id === (int) $fallecido->id,
                403,
                'No tienes autorización para solicitar publicaciones en este memorial.'
            );

            $autorizacionVigente = AutorizacionPublicacion::where(
                'familiar_id',
                $familiar->id
            )
                ->whereNull('revocada_en')
                ->where('fecha_inicio', '<=', now())
                ->where('fecha_fin', '>', now())
                ->exists();

            if ($autorizacionVigente) {
                return 'autorizada';
            }

            $solicitudPendiente = SolicitudPublicacion::where(
                'familiar_id',
                $familiar->id
            )
                ->where('fallecido_id', $fallecido->id)
                ->where('estado', 'pendiente')
                ->exists();

            if ($solicitudPendiente) {
                return 'pendiente';
            }

            SolicitudPublicacion::create([
                'familiar_id' => $familiar->id,
                'fallecido_id' => $fallecido->id,
                'estado' => 'pendiente',
            ]);

            return 'creada';
        });

        if ($resultado === 'autorizada') {
            return back()->with(
                'success',
                'Ya tienes una autorización vigente para publicar.'
            );
        }

        if ($resultado === 'pendiente') {
            return back()->with(
                'success',
                'Tu solicitud ya está pendiente de revisión por el administrador.'
            );
        }

        return back()->with(
            'success',
            'Tu solicitud fue enviada correctamente. El administrador revisará tu petición.'
        );
    }

    public function index()
    {
        $this->verificarAdministrador();

        $solicitudes = SolicitudPublicacion::with([
            'familiar',
            'fallecido',
            'revisor',
        ])
            ->latest()
            ->paginate(15);

        return view('admin.solicitudes.index', compact('solicitudes'));
    }

    public function aprobar(SolicitudPublicacion $solicitud)
    {
        $this->verificarAdministrador();

        $resultado = DB::transaction(function () use ($solicitud) {
            $solicitud = SolicitudPublicacion::whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente') {
                return false;
            }

            $familiar = $solicitud->familiar;

            if (
                !$familiar
                || !$familiar->isFamilyMember()
                || !$familiar->is_active
                || (int) $familiar->fallecido_id !== (int) $solicitud->fallecido_id
            ) {
                return false;
            }

            $ahora = now();

            AutorizacionPublicacion::where('familiar_id', $familiar->id)
                ->whereNull('revocada_en')
                ->where('fecha_inicio', '<=', $ahora)
                ->where('fecha_fin', '>', $ahora)
                ->update([
                    'revocada_en' => $ahora,
                ]);

            $autorizacion = AutorizacionPublicacion::create([
                'familiar_id' => $familiar->id,
                'autorizado_por' => auth()->id(),
                'fecha_inicio' => $ahora,
                'fecha_fin' => $ahora->copy()->addMinutes(30),
            ]);

            $solicitud->update([
                'estado' => 'aprobada',
                'revisado_por' => auth()->id(),
                'revisado_en' => $ahora,
                'autorizacion_id' => $autorizacion->id,
            ]);

            return true;
        });

        if (!$resultado) {
            return back()->with(
                'error',
                'No se pudo aprobar la solicitud. Comprueba que siga pendiente y que el familiar esté activo y vinculado al memorial.'
            );
        }

        return back()->with(
            'success',
            'Solicitud aprobada. Se concedieron exactamente 30 minutos de publicación.'
        );
    }

    public function rechazar(SolicitudPublicacion $solicitud)
    {
        $this->verificarAdministrador();

        $resultado = DB::transaction(function () use ($solicitud) {
            $solicitud = SolicitudPublicacion::whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente') {
                return false;
            }

            $solicitud->update([
                'estado' => 'rechazada',
                'revisado_por' => auth()->id(),
                'revisado_en' => now(),
            ]);

            return true;
        });

        if (!$resultado) {
            return back()->with(
                'error',
                'Esta solicitud ya fue revisada y no puede rechazarse nuevamente.'
            );
        }

        return back()->with(
            'success',
            'La solicitud fue rechazada correctamente.'
        );
    }
}
