<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class EventCrudApiTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    private function payload(int $kategoriId, array $ubah = []): array
    {
        return array_merge([
            'kategori_event_id' => $kategoriId,
            'nama_event'        => 'Seminar Keamanan Siber',
            'deskripsi'         => 'Belajar keamanan siber.',
            'lokasi'            => 'Aula Kampus',
            'tanggal_mulai'     => now()->addDays(10)->format('Y-m-d H:i:s'),
            'tanggal_selesai'   => now()->addDays(10)->addHours(5)->format('Y-m-d H:i:s'),
            'kuota'             => 100,
            'harga_tiket'       => 75000,
            'status'            => 'open',
        ], $ubah);
    }

    public function test_admin_bisa_membuat_event_dan_slug_terbentuk_otomatis(): void
    {
        $kategori = $this->buatKategori();
        Sanctum::actingAs($this->buatAdmin());

        $response = $this->postJson('/api/v1/events', $this->payload($kategori->id));

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Event berhasil ditambahkan.')
            ->assertJsonPath('data.slug', 'seminar-keamanan-siber')
            ->assertJsonPath('data.sisa_kuota', 100);

        $this->assertDatabaseHas('events', [
            'nama_event' => 'Seminar Keamanan Siber',
            'slug'       => 'seminar-keamanan-siber',
            'kuota'      => 100,
        ]);
    }

    public function test_validasi_membuat_event_gagal_mengembalikan_422(): void
    {
        $kategori = $this->buatKategori();
        Sanctum::actingAs($this->buatAdmin());

        $response = $this->postJson('/api/v1/events', $this->payload($kategori->id, [
            'nama_event'      => '',
            'tanggal_mulai'   => '2027-02-10 10:00:00',
            'tanggal_selesai' => '2027-02-09 10:00:00',
            'kuota'           => 0,
            'harga_tiket'     => -5000,
            'status'          => 'archived',
        ]));

        $response->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['data' => [
                'nama_event', 'tanggal_selesai', 'kuota', 'harga_tiket', 'status',
            ]]);
        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_bisa_mengubah_event(): void
    {
        $event = $this->buatEvent();
        Sanctum::actingAs($this->buatAdmin());

        $response = $this->putJson("/api/v1/events/{$event->id}", $this->payload($event->kategori_event_id, [
            'nama_event'  => 'Nama Event Baru',
            'kuota'       => 50,
            'harga_tiket' => 90000,
        ]));

        $response->assertOk()
            ->assertJsonPath('message', 'Event berhasil diperbarui.')
            ->assertJsonPath('data.nama_event', 'Nama Event Baru')
            ->assertJsonPath('data.kuota', 50);

        $this->assertDatabaseHas('events', [
            'id'         => $event->id,
            'nama_event' => 'Nama Event Baru',
            'kuota'      => 50,
        ]);
    }

    public function test_mengubah_event_yang_tidak_ada_mengembalikan_404(): void
    {
        $kategori = $this->buatKategori();
        Sanctum::actingAs($this->buatAdmin());

        $this->putJson('/api/v1/events/999', $this->payload($kategori->id))
            ->assertNotFound()
            ->assertJson(['success' => false, 'message' => 'Event tidak ditemukan.']);
    }

    public function test_admin_bisa_menghapus_event(): void
    {
        $event = $this->buatEvent();
        Sanctum::actingAs($this->buatAdmin());

        $this->deleteJson("/api/v1/events/{$event->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Event berhasil dihapus.']);

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_event_yang_sudah_punya_pendaftar_tidak_bisa_dihapus(): void
    {
        $event = $this->buatEvent();
        $this->daftarkan($event, $this->buatPeserta());
        Sanctum::actingAs($this->buatAdmin());

        $this->deleteJson("/api/v1/events/{$event->id}")
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('events', ['id' => $event->id]);
    }
}