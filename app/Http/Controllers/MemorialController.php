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
            ->firstOrFail();

        return view('memoriales.mostrar', compact('fallecido'));
    }
}
