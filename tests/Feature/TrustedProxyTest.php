<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_login_form_uses_https_behind_a_proxy(): void
    {
        $response = $this->get('/login', ['X-Forwarded-Proto' => 'https']);

        $response->assertOk();
        $response->assertSee('action="https://', false);
    }
}
