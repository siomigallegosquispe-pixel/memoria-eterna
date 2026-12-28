<?php

namespace App\Http\Controllers;

use App\Models\Fallecido;

class MemorialController extends Controller
{
    /**
     * Mostrar el memorial público mediante su código permanente.
     */
    public function mostrar(string $codigo)
    {
        $fallecido = Fallecido::where('codigo_memorial', $codigo)
            ->where('is_active', true)
            ->with([
                'recuerdos' => function ($consulta) {
                    $consulta->where('estado', 'aprobado')
                        ->latest();
                },
                'testimonios' => function ($consulta) {
                    $consulta->where('estado', 'aprobado')
                        ->latest();
                },
            ])
            ->firstOrFail();

        return view('memoriales.mostrar', compact('fallecido'));
    }
}
