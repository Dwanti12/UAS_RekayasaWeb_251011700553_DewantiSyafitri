<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained()->onDelete('cascade');
            $table->enum('metode_bayar', ['transfer', 'e-wallet', 'tunai']);
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_bayar')->nullable();
            $table->enum('status', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->index();
            $table->dateTime('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pembayarans'); }
};