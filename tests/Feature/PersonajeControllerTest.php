<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonajeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_successful_response()
    {
        $response = $this->get('/personajes');
        $response->assertStatus(200);
    }

    public function test_show_returns_successful_response()
    {
        $personaje = \App\Models\Personaje::factory()->create();
        $response = $this->get('/personajes/' . $personaje->id);
        $response->assertStatus(200);
    }

    public function test_store_creates_personaje()
    {
        $data = [
            'nombre' => 'Nuevo Personaje',
            'descripcion' => 'Descripción del nuevo personaje',
        ];

        $response = $this->post('/personajes', $data);
        $response->assertStatus(201);
        $this->assertDatabaseHas('personajes', $data);
    }

    public function test_update_modifies_personaje()
    {
        $personaje = \App\Models\Personaje::factory()->create();
        $data = [
            'nombre' => 'Personaje Actualizado',
            'descripcion' => 'Descripción actualizada',
        ];

        $response = $this->put('/personajes/' . $personaje->id, $data);
        $response->assertStatus(200);
        $this->assertDatabaseHas('personajes', $data);
    }

    public function test_destroy_deletes_personaje()
    {
        $personaje = \App\Models\Personaje::factory()->create();
        $response = $this->delete('/personajes/' . $personaje->id);
        $response->assertStatus(204);
        $this->assertDeleted($personaje);
    }
}