<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')->constrained()->onDelete('restrict');
            $table->string('nama_event', 150);
            $table->string('slug', 170)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 150);
            $table->dateTime('tanggal_mulai')->index();
            $table->dateTime('tanggal_selesai');
            $table->decimal('harga_tiket', 12, 2);
            $table->unsignedInteger('kuota');
            $table->enum('status', ['draft', 'open', 'closed', 'selesai'])->default('draft')->index();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('events'); }
};