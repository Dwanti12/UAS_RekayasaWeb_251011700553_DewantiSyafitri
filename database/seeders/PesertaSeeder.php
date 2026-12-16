<?php
namespace Database\Seeders;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Database\Seeder;
class PesertaSeeder extends Seeder {
    public function run(): void {
        $user1 = User::where('email', 'peserta1@seminarku.test')->first();
        $user2 = User::where('email', 'peserta2@seminarku.test')->first();
        Peserta::create(['user_id' => $user1->id,'nama_lengkap' => 'Peserta Satu','no_hp' => '081234567891','instansi' => 'Universitas Contoh']);
        Peserta::create(['user_id' => $user2->id,'nama_lengkap' => 'Peserta Dua','no_hp' => '081234567892','instansi' => 'PT Contoh Maju']);
    }
}