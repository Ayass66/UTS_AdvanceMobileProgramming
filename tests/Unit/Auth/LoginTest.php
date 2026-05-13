<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login berhasil
     */
    public function test_user_can_login()
    {
        // membuat user dummy
        $user = User::factory()->create([
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // proses login
        $response = $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'password'
        ]);

        // memastikan redirect ke dashboard
        $response->assertRedirect('/dashboard');

        // memastikan user berhasil login
        $this->assertAuthenticated();
    }

    /**
     * Test login gagal
     */
    public function test_user_cannot_login_with_wrong_password()
    {
        // membuat user dummy
        $user = User::factory()->create([
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password')
        ]);

        // login dengan password salah
        $response = $this->post('/login', [
            'email' => 'admin@gmail.com',
            'password' => 'salahpassword'
        ]);

        // memastikan kembali ke halaman sebelumnya
        $response->assertSessionHas('error');

        // memastikan user tidak login
        $this->assertGuest();
    }

    /**
     * Test logout
     */
    public function test_user_can_logout()
    {
        // membuat user
        $user = User::factory()->create();

        // login sebagai user
        $this->actingAs($user);

        // proses logout
        $response = $this->post('/logout');

        // memastikan redirect ke login
        $response->assertRedirect('/login');

        // memastikan user logout
        $this->assertGuest();
    }
}
