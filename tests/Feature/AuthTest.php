<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    public function test_api_login_berhasil_mengembalikan_token(): void
    {
        $this->buatAdmin();

        $response = $this->postJson('/api/v1/login', [
            'email'    => 'admin@seminarku.test',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.role', 'admin')
            ->assertJsonStructure(['success', 'message', 'data' => ['token', 'token_type', 'user']]);
    }

    public function test_api_login_gagal_jika_password_salah(): void
    {
        $this->buatAdmin();

        $response = $this->postJson('/api/v1/login', [
            'email'    => 'admin@seminarku.test',
            'password' => 'salah-total',
        ]);

        $response->assertUnauthorized()
            ->assertJson([
                'success' => false,
                'message' => 'Email atau password salah.',
                'data'    => null,
            ]);
    }

    public function test_api_login_gagal_jika_input_kosong(): void
    {
        $response = $this->postJson('/api/v1/login', []);

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['data' => ['email', 'password']]);
    }

    public function test_login_web_admin_diarahkan_ke_dashboard_admin(): void
    {
        $this->buatAdmin();

        $response = $this->post('/login', [
            'email'    => 'admin@seminarku.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_web_peserta_diarahkan_ke_dashboard_peserta(): void
    {
        $this->buatPeserta();

        $response = $this->post('/login', [
            'email'    => 'peserta1@seminarku.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('peserta.dashboard'));
        $this->assertAuthenticated();
    }
}