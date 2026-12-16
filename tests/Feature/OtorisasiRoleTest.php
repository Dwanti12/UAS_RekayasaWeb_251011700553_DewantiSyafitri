<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class OtorisasiRoleTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    private function payloadEvent(int $kategoriId): array
    {
        return [
            'kategori_event_id' => $kategoriId,
            'nama_event'        => 'Event Coba Akses',
            'lokasi'            => 'Aula',
            'tanggal_mulai'     => now()->addDays(5)->format('Y-m-d H:i:s'),
            'tanggal_selesai'   => now()->addDays(5)->addHours(3)->format('Y-m-d H:i:s'),
            'kuota'             => 10,
            'harga_tiket'       => 50000,
            'status'            => 'open',
        ];
    }

    public function test_peserta_tidak_boleh_membuat_event_lewat_api(): void
    {
        $kategori = $this->buatKategori();
        Sanctum::actingAs($this->buatPeserta());

        $response = $this->postJson('/api/v1/events', $this->payloadEvent($kategori->id));

        $response->assertForbidden()
            ->assertJsonPath('success', false);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_tanpa_token_tidak_boleh_membuat_event(): void
    {
        $kategori = $this->buatKategori();

        $response = $this->postJson('/api/v1/events', $this->payloadEvent($kategori->id));

        $response->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_admin_boleh_membuat_event_lewat_api(): void
    {
        $kategori = $this->buatKategori();
        Sanctum::actingAs($this->buatAdmin());

        $response = $this->postJson('/api/v1/events', $this->payloadEvent($kategori->id));

        $response->assertCreated();
        $this->assertDatabaseCount('events', 1);
    }

    public function test_peserta_tidak_boleh_membuka_halaman_admin(): void
    {
        $this->actingAs($this->buatPeserta())
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_tidak_boleh_membuka_halaman_peserta(): void
    {
        $this->actingAs($this->buatAdmin())
            ->get('/peserta/dashboard')
            ->assertForbidden();
    }

    public function test_tamu_yang_belum_login_diarahkan_ke_halaman_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }
}