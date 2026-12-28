<?php

namespace App\Http\Controllers;

use App\Models\Fallecido;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class CodigoQrController extends Controller
{
    /**
     * Verificar que solamente el administrador pueda acceder.
     */
    private function verificarAdministrador(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->isAdministrator(),
            403,
            'No tienes autorización para acceder a este código QR.'
        );
    }

    /**
     * Generar el código QR permanente del memorial.
     */
    private function generarQr(Fallecido $fallecido)
    {
        $baseUrl = app()->environment('production')
            ? 'https://memoria-eterna-production.up.railway.app'
            : config('app.url');

        $urlMemorial = rtrim($baseUrl, '/') . route(
            'memorial.mostrar',
            ['codigo' => $fallecido->codigo_memorial],
            false
        );

        $builder = new Builder(
            writer: new PngWriter(),
            data: $urlMemorial,
            size: 500,
            margin: 20
        );

        return $builder->build();
    }

    /**
     * Mostrar el código QR dentro de la ficha.
     */
    public function mostrar(Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        $resultado = $this->generarQr($fallecido);

        return response($resultado->getString())
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'inline');
    }

    /**
     * Descargar el código QR como imagen PNG.
     */
    public function descargar(Fallecido $fallecido)
    {
        $this->verificarAdministrador();

        $resultado = $this->generarQr($fallecido);

        $nombreArchivo = 'memorial-' . $fallecido->codigo_memorial . '.png';

        return response($resultado->getString())
            ->header('Content-Type', 'image/png')
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $nombreArchivo . '"'
            );
    }
}
