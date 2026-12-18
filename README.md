# SeminarKu

Aplikasi manajemen event seminar berbasis **Laravel**. Admin mengelola event dan kategori, peserta mendaftar ke event yang tersedia. Tersedia juga REST API (`/api/v1`) untuk integrasi.

## Fitur

- **Autentikasi** dengan dua role: `admin` dan `peserta`
- **Otorisasi berbasis role** (peserta tidak bisa mengakses halaman/endpoint admin)
- **CRUD Event** (admin): judul, kategori, tanggal mulai/selesai, kuota, dll.
- **Kategori Event**
- **Pendaftaran peserta** ke event, dengan aturan bisnis:
    - kuota tidak boleh terlampaui
    - pendaftaran ditutup jika tanggal event sudah lewat
- **REST API** versi 1 (`/api/v1`) + Postman collection
- **Automated testing**: 39 test (146 assertions)

## Teknologi

- PHP 8.x, Laravel
- MySQL
- Blade + Vite (npm)
- PHPUnit (via `php artisan test`)

## Instalasi

Prasyarat: PHP 8.x, Composer, Node.js + npm, MySQL.

```bash
# 1. Clone repository
git clone https://github.com/Dwanti12/UAS_RekayasaWeb_251011700553_DewantiSyafitri.git
cd UAS_RekayasaWeb_251011700553_DewantiSyafitri

# 2. Install dependency PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# Buat database kosong di MySQL (misalnya seminarku), lalu atur koneksi di .env:
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=seminarku
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Migrasi tabel + isi data awal (akun uji, kategori, event contoh)
php artisan migrate --seed

# 6. Install dependency frontend & build asset
npm install
npm run build

# 7. Jalankan aplikasi
php artisan serve
```

Buka http://127.0.0.1:8000.

## Akun Uji

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@seminarku.test | password123 |
| Peserta | peserta1@seminarku.test | password123 |