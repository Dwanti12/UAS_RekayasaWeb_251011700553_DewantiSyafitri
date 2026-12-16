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
git clone https://github.com/Dwanti12/seminarku.git
cd seminarku

# 2. Install dependency PHP
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generateBuat database kosong di MySQL (misalnya seminarku), lalu atur koneksi di .env:envDB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seminarku
DB_USERNAME=root
DB_PASSWORD=Lanjutkan:bash# 5. Migrasi tabel + isi data awal (akun uji, kategori, event contoh)
php artisan migrate --seed

# 6. Install dependency frontend & build asset
npm install
npm run build

# 7. Jalankan aplikasi
php artisan serveBuka http://127.0.0.1:8000.
Akun UjiRoleEmailPasswordAdminadmin@seminarku.testpassword123Pesertapeserta1@seminarku.testpassword123Akun ini dibuat otomatis oleh seeder. Ganti password jika aplikasi dipakai di server publik.Endpoint API
Base URL: /api/v1. Endpoint yang dilindungi memerlukan header Authorization: Bearer <token> dan Accept: application/json.MethodEndpointAksesKeteranganPOST/api/v1/loginPublikLogin, mendapat tokenPOST/api/v1/logoutTerautentikasiLogoutGET/api/v1/eventsPublikDaftar event (filter/paginasi)GET/api/v1/events/{id}PublikDetail eventPOST/api/v1/eventsAdminTambah eventPUT/api/v1/events/{id}AdminUbah eventDELETE/api/v1/events/{id}AdminHapus eventGET/api/v1/events/{id}/checkPublikCek aturan bisnis (sisa kuota, bisa daftar?)Koleksi lengkap untuk uji coba ada di docs/postman_collection.json.
Menjalankan Testbashphp artisan testHasil yang diharapkan:javascriptTests: 39 passed (146 assertions)Struktur test (tests/Feature/):FileCakupanAuthTestLogin, logoutOtorisasiRoleTestPembatasan akses admin vs pesertaEventCrudApiTestCRUD Event via APIEventListApiTestDaftar event, filter, paginasiAturanBisnisTestKuota, tanggal, aturan pendaftaranBugFixTestBukti perbaikan 3 bug (lihat Debugging)Helper pembuat data uji: tests/Concerns/MembuatData.php.
Debugging
Tiga bug yang ditemukan saat pengujian, beserta perbaikannya. Ketiganya dibuktikan dengan test di tests/Feature/BugFixTest.php.
Bug 1 — N+1 Query di Daftar Event Admin
Gejala: Halaman daftar event admin lambat dan jumlah query membengkak seiring bertambahnya event (1 query untuk event + 1 query per baris untuk kategori).Penyebab: Relasi kategoriEvent diakses di view untuk setiap event tanpa di-eager load, sehingga terjadi N+1 query.Perbaikan: Gunakan eager loading saat mengambil data:php  Event::with('kategoriEvent')->latest()->paginate(10);Bug 2 — Validasi Event Terlalu Longgar
Gejala: Event bisa disimpan dengan tanggal_selesai sama persis dengan tanggal_mulai, dan kuota bisa diturunkan di bawah jumlah tiket yang sudah terjual.Penyebab: Aturan tanggal_selesai memakai after_or_equal:tanggal_mulai, dan tidak ada validasi kuota terhadap jumlah pendaftar yang sudah ada.Perbaikan: Ubah aturan menjadi after:tanggal_mulai dan tambahkan validasi kuota minimal sama dengan tiket terjual. Diterapkan di Admin/EventController dan Api/V1/EventController.Bug 3 — Pendaftaran Web Tidak Mengecek Tanggal Event yang Sudah Lewat
Gejala: Peserta masih bisa mendaftar ke event yang tanggalnya sudah lewat lewat jalur web (jalur API sudah menolak, jalur web tidak). Pesan error juga tidak konsisten antar jalur.Penyebab: store() di PendaftaranController (web) tidak memiliki pengecekan tanggal.Perbaikan: Tambahkan pengecekan dan samakan pesan errornya:php  if ($eventKunci->tanggal_mulai < now()->toDateString()) {
      // tolak dengan pesan:
      // 'Pendaftaran ditutup karena tanggal event sudah lewat.'
  }Lisensi
Proyek ini dibuat untuk keperluan tugas perkuliahan.