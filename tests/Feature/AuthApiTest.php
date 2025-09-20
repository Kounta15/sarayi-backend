<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login_works()
    {
        $email = 'john'.uniqid().'@test.com';

        // Inscription
        $this->postJson('/register', [
            'name' => 'John',
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password'
        ])->assertStatus(201);

        // Connexion
        $this->postJson('/login', [
            'email' => $email,
            'password' => 'password'
        ])->assertOk()->assertJsonStructure(['token', 'user']);

        // Vérifie que l’API user marche
        $user = User::whereEmail($email)->first();
        $this->actingAs($user)->getJson('/api/user')->assertOk();
    }
}
