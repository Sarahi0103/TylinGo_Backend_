<?php

use PHPUnit\Framework\TestCase;

class AuthControllerTest extends TestCase
{
    public function testLogin()
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $this->assertAuthenticatedAs(User::find(1)); // Asegúrate de que el ID del usuario sea correcto
    }

    public function testUnauthorizedAccess()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/admin/login');
    }
}