<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SessionPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_session_persists()
    {
        // Create user
        $user = User::create([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Login
        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        
        // Assert user is authenticated
        $this->assertAuthenticatedAs($user);

        // Access main page and assert still authenticated
        $this->get('/')
            ->assertOk()
            ->assertSee('Test User');
    }

    public function test_login_session_persists_with_remember_me()
    {
        // Create user
        $user = User::create([
            'nama' => 'Remembered User',
            'email' => 'remembered@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Login with remember
        $response = $this->post('/login', [
            'email' => 'remembered@example.com',
            'password' => 'password123',
            'remember' => 'on',
        ]);

        $response->assertRedirect('/');
        
        // Assert user is authenticated
        $this->assertAuthenticatedAs($user);

        // Check user has remember token populated in database
        $user->refresh();
        $this->assertNotNull($user->remember_token);
    }
}
