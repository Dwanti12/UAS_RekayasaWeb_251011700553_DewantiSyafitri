<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class EventListApiTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    public function test_list_event_formatnya_konsisten_dan_publik(): void
    {
        $this->buatEvent(['nama_event' => 'Event Satu']);
        $this->buatEvent(['nama_event' => 'Event Dua']);

        $response = $this->getJson('/api/v1/events');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'success', 'message',
                'data' => [['id', 'nama_event', 'kategori', 'tanggal_mulai', 'lokasi', 'kuota', 'harga_tiket', 'status', 'sisa_kuota']],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            ]);
    }

    public function test_filter_status_hanya_mengembalikan_event_yang_sesuai(): void
    {
        $this->buatEvent(['nama_event' => 'Event Buka', 'status' => 'open']);
        $this->buatEvent(['nama_event' => 'Event Konsep', 'status' => 'draft']);

        $response = $this->getJson('/api/v1/events?status=open');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_event', 'Event Buka');
    }

    public function test_search_mencari_berdasarkan_nama_event(): void
    {
        $this->buatEvent(['nama_event' => 'Workshop Laravel']);
        $this->buatEvent(['nama_event' => 'Seminar Desain']);

        $response = $this->getJson('/api/v1/events?search=laravel');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_event', 'Workshop Laravel');
    }

    public function test_pagination_per_page_berfungsi(): void
    {
        foreach (range(1, 3) as $i) {
            $this->buatEvent(['nama_event' => "Event {$i}"]);
        }

        $response = $this->getJson('/api/v1/events?per_page=2');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('meta.last_page', 2);
    }

    public function test_detail_event_ditemukan_dan_tidak_ditemukan(): void
    {
        $event = $this->buatEvent(['nama_event' => 'Event Detail']);

        $this->getJson("/api/v1/events/{$event->id}")
            ->assertOk()
            ->assertJsonPath('data.nama_event', 'Event Detail');

        $this->getJson('/api/v1/events/999')
            ->assertNotFound()
            ->assertJson(['success' => false, 'message' => 'Event tidak ditemukan.']);
    }
}