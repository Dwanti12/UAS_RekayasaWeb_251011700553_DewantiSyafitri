<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class BugFixTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    private function payload(int $kategoriId, array $ubah = []): array
    {
        return array_merge([
            'kategori_event_id' => $kategoriId,
            'nama_event'        => 'Seminar Uji Bug',
            'deskripsi'         => 'Deskripsi uji.',
            'lokasi'            => 'Aula Kampus',
            'tanggal_mulai'     => now()->addDays(10)->format('Y-m-d H:i:s'),
            'tanggal_selesai'   => now()->addDays(10)->addHours(4)->format('Y-m-d H:i:s'),
            'kuota'             => 10,
            'harga_tiket'       => 50000,
            'status'            => 'open',
        ], $ubah);
    }

    public function test_list_event_admin_tidak_n_plus_1(): void
    {
        foreach (range(1, 10) as $i) {
            $this->buatEvent(['nama_event' => "Event {$i}"]);
        }
        $admin = $this->buatAdmin();

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($admin)->get('/admin/events')->assertOk();

        $jumlahQuery = count(DB::getQueryLog());
        $this->assertLessThan(8, $jumlahQuery, "Terlalu banyak query ({$jumlahQuery}), kemungkinan N+1.");
    }

    public function test_web_tanggal_selesai_sama_dengan_mulai_ditolak(): void
    {
        $event = $this->buatEvent();
        $sama = now()->addDays(10)->format('Y-m-d H:i:s');

        $this->actingAs($this->buatAdmin())
            ->put(route('admin.events.update', $event), $this->payload($event->kategori_event_id, [
                'tanggal_mulai'   => $sama,
                'tanggal_selesai' => $sama,
            ]))
            ->assertSessionHasErrors('tanggal_selesai');
    }

    public function test_web_kuota_tidak_boleh_kurang_dari_tiket_terjual(): void
    {
        $event = $this->buatEvent(['kuota' => 5]);
        $this->daftarkan($event, $this->buatPeserta(), 3);

        $this->actingAs($this->buatAdmin())
            ->put(route('admin.events.update', $event), $this->payload($event->kategori_event_id, ['kuota' => 2]))
            ->assertSessionHasErrors('kuota');

        $this->assertDatabaseHas('events', ['id' => $event->id, 'kuota' => 5]);
    }

    public function test_api_kuota_tidak_boleh_kurang_dari_tiket_terjual(): void
    {
        $event = $this->buatEvent(['kuota' => 5]);
        $this->daftarkan($event, $this->buatPeserta(), 3);
        Sanctum::actingAs($this->buatAdmin());

        $this->putJson("/api/v1/events/{$event->id}", $this->payload($event->kategori_event_id, ['kuota' => 2]))
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['data' => ['kuota']]);

        $this->assertDatabaseHas('events', ['id' => $event->id, 'kuota' => 5]);
    }

    public function test_api_kuota_sama_dengan_tiket_terjual_diperbolehkan(): void
    {
        $event = $this->buatEvent(['kuota' => 5]);
        $this->daftarkan($event, $this->buatPeserta(), 3);
        Sanctum::actingAs($this->buatAdmin());

        $this->putJson("/api/v1/events/{$event->id}", $this->payload($event->kategori_event_id, ['kuota' => 3]))
            ->assertOk()
            ->assertJsonPath('data.sisa_kuota', 0);
    }

    public function test_tidak_bisa_daftar_event_yang_tanggalnya_sudah_lewat(): void
    {
        $event = $this->buatEvent([
            'tanggal_mulai'   => now()->subDays(3),
            'tanggal_selesai' => now()->subDays(3)->addHours(4),
        ]);

        $this->actingAs($this->buatPeserta())
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 1])
            ->assertSessionHas('error', 'Pendaftaran ditutup karena tanggal event sudah lewat.');

        $this->assertDatabaseCount('pendaftarans', 0);
    }

    public function test_form_daftar_event_lewat_dialihkan_dengan_pesan_error(): void
    {
        $event = $this->buatEvent([
            'tanggal_mulai'   => now()->subDays(3),
            'tanggal_selesai' => now()->subDays(3)->addHours(4),
        ]);

        $this->actingAs($this->buatPeserta())
            ->get(route('peserta.events.daftar', $event))
            ->assertRedirect(route('peserta.events.index'))
            ->assertSessionHas('error', 'Pendaftaran ditutup karena tanggal event sudah lewat.');
    }

    public function test_event_lewat_tidak_tampil_di_daftar_event_peserta(): void
    {
        $this->buatEvent(['nama_event' => 'Event Masih Buka']);
        $this->buatEvent([
            'nama_event'      => 'Event Sudah Lewat',
            'tanggal_mulai'   => now()->subDays(3),
            'tanggal_selesai' => now()->subDays(3)->addHours(4),
        ]);

        $this->actingAs($this->buatPeserta())
            ->get(route('peserta.events.index'))
            ->assertOk()
            ->assertSee('Event Masih Buka')
            ->assertDontSee('Event Sudah Lewat');
    }
}