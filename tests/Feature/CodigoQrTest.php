<?php

namespace Tests\Feature;

use App\Models\Fallecido;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodigoQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_administrador_puede_ver_y_descargar_el_codigo_qr(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'administrador', 'is_active' => true])->save();

        $fallecido = Fallecido::create([
            'nombres' => 'Persona',
            'apellidos' => 'De Prueba',
            'fecha_fallecimiento' => '2026-01-01',
            'registrado_por' => $admin->id,
        ]);

        foreach (['admin.fallecidos.codigo-qr.mostrar', 'admin.fallecidos.codigo-qr'] as $ruta) {
            $respuesta = $this->actingAs($admin)->get(route($ruta, $fallecido));

            $respuesta->assertOk()->assertHeader('Content-Type', 'image/png');
            $this->assertStringStartsWith("\x89PNG", $respuesta->getContent());
        }
    }
}
