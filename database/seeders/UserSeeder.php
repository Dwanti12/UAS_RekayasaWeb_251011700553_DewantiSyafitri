<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder {
    public function run(): void {
        User::create(['name' => 'Admin SeminarKu','email' => 'admin@seminarku.test','password' => Hash::make('password123'),'role' => 'admin']);
        User::create(['name' => 'Peserta Satu','email' => 'peserta1@seminarku.test','password' => Hash::make('password123'),'role' => 'peserta']);
        User::create(['name' => 'Peserta Dua','email' => 'peserta2@seminarku.test','password' => Hash::make('password123'),'role' => 'peserta']);
    }
}