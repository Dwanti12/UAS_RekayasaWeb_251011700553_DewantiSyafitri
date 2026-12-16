<?php

namespace Tests\Concerns;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Support\Str;

trait MembuatData
{
    protected function buatAdmin(): User
    {
        return User::create([
            'name'     => 'Admin Test',
            'email'    => 'admin@seminarku.test',
            'password' => 'password123',
            'role'     => 'admin',
        ]);
    }

    protected function buatPeserta(string $email = 'peserta1@seminarku.test'): User
    {
        $user = User::create([
            'name'     => 'Peserta Test',
            'email'    => $email,
            'password' => 'password123',
            'role'     => 'peserta',
        ]);

        Peserta::create([
            'user_id'      => $user->id,
            'nama_lengkap' => $user->name,
            'no_hp'        => '081234567890',
        ]);

        return $user;
    }

    protected function buatKategori(): KategoriEvent
    {
        return KategoriEvent::firstOrCreate(
            ['nama_kategori' => 'Teknologi'],
            ['deskripsi' => 'Kategori untuk test']
        );
    }

    protected function buatEvent(array $ubah = []): Event
    {
        return Event::create(array_merge([
            'kategori_event_id' => $this->buatKategori()->id,
            'nama_event'        => 'Seminar Test',
            'slug'              => 'seminar-test-'.Str::lower(Str::random(6)),
            'deskripsi'         => 'Deskripsi test',
            'lokasi'            => 'Aula Test',
            'tanggal_mulai'     => now()->addDays(10),
            'tanggal_selesai'   => now()->addDays(10)->addHours(4),
            'harga_tiket'       => 100000,
            'kuota'             => 5,
            'status'            => 'open',
        ], $ubah));
    }

    protected function daftarkan(Event $event, User $user, int $jumlah = 1, string $status = 'pending'): Pendaftaran
    {
        return Pendaftaran::create([
            'kode_tiket'     => 'SMK-'.strtoupper(Str::random(6)),
            'event_id'       => $event->id,
            'peserta_id'     => $user->peserta->id,
            'jumlah_tiket'   => $jumlah,
            'total_harga'    => $jumlah * $event->harga_tiket,
            'status'         => $status,
            'tanggal_daftar' => now(),
        ]);
    }
}