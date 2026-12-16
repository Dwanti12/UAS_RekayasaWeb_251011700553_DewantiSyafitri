<?php
namespace Database\Seeders;
use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;
class KategoriEventSeeder extends Seeder {
    public function run(): void {
        $data = [
            ['nama_kategori' => 'Teknologi', 'deskripsi' => 'Seminar seputar teknologi dan pemrograman.'],
            ['nama_kategori' => 'Bisnis', 'deskripsi' => 'Seminar seputar bisnis dan kewirausahaan.'],
            ['nama_kategori' => 'Pendidikan', 'deskripsi' => 'Seminar seputar pendidikan dan pengembangan diri.'],
        ];
        foreach ($data as $item) { KategoriEvent::create($item); }
    }
}