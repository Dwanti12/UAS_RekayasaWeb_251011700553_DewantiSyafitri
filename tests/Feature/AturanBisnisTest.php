<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class AturanBisnisTest extends TestCase
{
    use RefreshDatabase, MembuatData;

    public function test_peserta_berhasil_daftar_dan_kode_tiket_terbentuk(): void
    {
        $event = $this->buatEvent(['harga_tiket' => 100000, 'kuota' => 5]);
        $user = $this->buatPeserta();

        $response = $this->actingAs($user)
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 2]);

        $response->assertRedirect(route('peserta.pendaftaran.index'));

        $p = Pendaftaran::first();
        $this->assertNotNull($p);
        $this->assertMatchesRegularExpression('/^SMK-[A-Z0-9]{6}$/', $p->kode_tiket);
        $this->assertEquals(200000.0, (float) $p->total_harga);
        $this->assertSame('pending', $p->status);
    }

    public function test_peserta_tidak_bisa_daftar_dua_kali_di_event_yang_sama(): void
    {
        $event = $this->buatEvent();
        $user = $this->buatPeserta();

        $this->actingAs($user)->post(route('peserta.events.store', $event), ['jumlah_tiket' => 1]);

        $this->actingAs($user)
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 1])
            ->assertSessionHas('error', 'Anda sudah terdaftar di event ini.');

        $this->assertDatabaseCount('pendaftarans', 1);
    }

    public function test_tidak_bisa_daftar_jika_kuota_sudah_habis(): void
    {
        $event = $this->buatEvent(['kuota' => 1]);
        $this->daftarkan($event, $this->buatPeserta('peserta2@seminarku.test'), 1);

        $this->actingAs($this->buatPeserta('peserta1@seminarku.test'))
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 1])
            ->assertSessionHas('error', 'Maaf, kuota event ini sudah habis.');

        $this->assertDatabaseCount('pendaftarans', 1);
    }

    public function test_tidak_bisa_daftar_jika_jumlah_tiket_melebihi_sisa_kuota(): void
    {
        $event = $this->buatEvent(['kuota' => 3]);
        $this->daftarkan($event, $this->buatPeserta('peserta2@seminarku.test'), 2);

        $this->actingAs($this->buatPeserta('peserta1@seminarku.test'))
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 2])
            ->assertSessionHas('error', 'Jumlah tiket melebihi sisa kuota. Sisa kuota tinggal 1.');

        $this->assertDatabaseCount('pendaftarans', 1);
    }

    public function test_tidak_bisa_daftar_jika_event_tidak_berstatus_open(): void
    {
        $event = $this->buatEvent(['status' => 'closed']);

        $this->actingAs($this->buatPeserta())
            ->post(route('peserta.events.store', $event), ['jumlah_tiket' => 1])
            ->assertSessionHas('error', 'Pendaftaran event ini sudah ditutup.');

        $this->assertDatabaseCount('pendaftarans', 0);
    }

    public function test_check_event_bisa_daftar_menghitung_sisa_kuota(): void
    {
        $event = $this->buatEvent(['kuota' => 5]);
        $this->daftarkan($event, $this->buatPeserta(), 2);

        $this->getJson("/api/v1/events/{$event->id}/check")
            ->assertOk()
            ->assertJsonPath('data.terpakai', 2)
            ->assertJsonPath('data.sisa_kuota', 3)
            ->assertJsonPath('data.bisa_daftar', true)
            ->assertJsonPath('data.alasan', []);
    }

    public function test_check_event_yang_sudah_lewat_tidak_bisa_didaftar(): void
    {
        $event = $this->buatEvent([
            'tanggal_mulai'   => now()->subDays(3),
            'tanggal_selesai' => now()->subDays(3)->addHours(4),
        ]);

        $this->getJson("/api/v1/events/{$event->id}/check")
            ->assertOk()
            ->assertJsonPath('data.bisa_daftar', false)
            ->assertJsonFragment(['Tanggal mulai sudah lewat.']);
    }

    public function test_check_event_kuota_penuh_tidak_bisa_didaftar(): void
    {
        $event = $this->buatEvent(['kuota' => 2]);
        $this->daftarkan($event, $this->buatPeserta(), 2);

        $this->getJson("/api/v1/events/{$event->id}/check")
            ->assertOk()
            ->assertJsonPath('data.sisa_kuota', 0)
            ->assertJsonPath('data.bisa_daftar', false)
            ->assertJsonFragment(['Kuota sudah penuh.']);
    }
}