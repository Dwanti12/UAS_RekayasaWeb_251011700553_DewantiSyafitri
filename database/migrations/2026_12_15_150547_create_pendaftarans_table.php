<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 20)->unique();
            $table->foreignId('event_id')->constrained()->onDelete('restrict');
            $table->foreignId('peserta_id')->constrained()->onDelete('restrict');
            $table->unsignedInteger('jumlah_tiket')->default(1);
            $table->decimal('total_harga', 12, 2);
            $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending')->index();
            $table->dateTime('tanggal_daftar');
            $table->timestamps();
            $table->unique(['event_id', 'peserta_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('pendaftarans'); }
};