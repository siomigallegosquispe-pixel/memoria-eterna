<?php

namespace App\Http\Controllers;

use App\Models\Testimonio;
use Illuminate\Http\Request;

class TestimonioController extends Controller
{
    /**
     * Verificar que el usuario sea administrador.
     */
    private function verificarAdministrador(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdministrator(),
            403,
            'No tienes autorización para acceder a este módulo.'
        );
    }

    /**
     * Mostrar todos los testimonios registrados.
     */
    public function index(Request $request)
    {
        $this->verificarAdministrador();

        $consulta = Testimonio::with([
            'fallecido',
            'familiar',
            'moderador',
        ])->orderByDesc('created_at');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;

            $consulta->whereHas('fallecido', function ($query) use ($buscar) {
                $query->where('nombres', 'like', "%{$buscar}%")
                    ->orWhere('apellidos', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->estado);
        }

        $testimonios = $consulta->paginate(10)->withQueryString();

        return view('admin.testimonios.index', compact('testimonios'));
    }

    /**
     * Aprobar un testimonio.
     */
    public function aprobar(Testimonio $testimonio)
    {
        $this->verificarAdministrador();

        $testimonio->update([
            'estado' => 'aprobado',
            'moderado_por' => auth()->id(),
            'moderado_en' => now(),
        ]);

        return back()->with(
            'success',
            'El testimonio fue aprobado correctamente.'
        );
    }

    /**
     * Rechazar un testimonio.
     */
    public function rechazar(Testimonio $testimonio)
    {
        $this->verificarAdministrador();

        $testimonio->update([
            'estado' => 'rechazado',
            'moderado_por' => auth()->id(),
            'moderado_en' => now(),
        ]);

        return back()->with(
            'success',
            'El testimonio fue rechazado correctamente.'
        );
    }

    /**
     * Eliminar un testimonio.
     */
    public function destroy(Testimonio $testimonio)
    {
        $this->verificarAdministrador();

        $testimonio->delete();

        return back()->with(
            'success',
            'El testimonio fue eliminado correctamente.'
        );
    }
}
