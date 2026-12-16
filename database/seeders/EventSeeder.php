<?php
namespace Database\Seeders;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
class EventSeeder extends Seeder {
    public function run(): void {
        $teknologi = KategoriEvent::where('nama_kategori', 'Teknologi')->first();
        $bisnis = KategoriEvent::where('nama_kategori', 'Bisnis')->first();
        $pendidikan = KategoriEvent::where('nama_kategori', 'Pendidikan')->first();
        $events = [
            ['kategori_event_id' => $teknologi->id,'nama_event' => 'Seminar Web Development dengan Laravel','slug' => 'seminar-web-development-laravel','deskripsi' => 'Belajar membangun aplikasi web modern menggunakan Laravel.','lokasi' => 'Auditorium Utama, Jakarta','tanggal_mulai' => Carbon::now()->addDays(14)->setTime(9, 0),'tanggal_selesai' => Carbon::now()->addDays(14)->setTime(15, 0),'harga_tiket' => 100000,'kuota' => 100,'status' => 'open'],
            ['kategori_event_id' => $bisnis->id,'nama_event' => 'Workshop Startup untuk Pemula','slug' => 'workshop-startup-pemula','deskripsi' => 'Strategi memulai dan mengembangkan bisnis startup.','lokasi' => 'Gedung Kewirausahaan, Bandung','tanggal_mulai' => Carbon::now()->addDays(21)->setTime(10, 0),'tanggal_selesai' => Carbon::now()->addDays(21)->setTime(16, 0),'harga_tiket' => 150000,'kuota' => 50,'status' => 'open'],
            ['kategori_event_id' => $pendidikan->id,'nama_event' => 'Seminar Strategi Belajar Efektif','slug' => 'seminar-strategi-belajar-efektif','deskripsi' => 'Tips dan teknik belajar efektif untuk mahasiswa.','lokasi' => 'Aula Kampus, Yogyakarta','tanggal_mulai' => Carbon::now()->addDays(30)->setTime(8, 0),'tanggal_selesai' => Carbon::now()->addDays(30)->setTime(12, 0),'harga_tiket' => 50000,'kuota' => 200,'status' => 'draft'],
        ];
        foreach ($events as $event) { Event::create($event); }
    }
}