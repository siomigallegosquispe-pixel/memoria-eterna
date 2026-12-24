<?php

namespace App\Http\Controllers;

use App\Models\Recuerdo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecuerdoController extends Controller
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
     * Mostrar todos los recuerdos registrados.
     */
    public function index(Request $request)
    {
        $this->verificarAdministrador();

        $consulta = Recuerdo::with(['fallecido', 'familiar', 'moderador'])
            ->orderByDesc('created_at');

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

        $recuerdos = $consulta->paginate(10)->withQueryString();

        return view('admin.recuerdos.index', compact('recuerdos'));
    }

    /**
     * Aprobar un recuerdo.
     */
    public function aprobar(Recuerdo $recuerdo)
    {
        $this->verificarAdministrador();

        $recuerdo->update([
            'estado' => 'aprobado',
            'moderado_por' => auth()->id(),
            'moderado_en' => now(),
        ]);

        return back()->with(
            'success',
            'El recuerdo fue aprobado correctamente.'
        );
    }

    /**
     * Rechazar un recuerdo.
     */
    public function rechazar(Recuerdo $recuerdo)
    {
        $this->verificarAdministrador();

        $recuerdo->update([
            'estado' => 'rechazado',
            'moderado_por' => auth()->id(),
            'moderado_en' => now(),
        ]);

        return back()->with(
            'success',
            'El recuerdo fue rechazado correctamente.'
        );
    }

    /**
     * Eliminar un recuerdo.
     */
    public function destroy(Recuerdo $recuerdo)
    {
        $this->verificarAdministrador();

        if ($recuerdo->fotografia) {
            Storage::disk('public')->delete($recuerdo->fotografia);
        }

        $recuerdo->delete();

        return back()->with(
            'success',
            'El recuerdo fue eliminado correctamente.'
        );
    }
}
