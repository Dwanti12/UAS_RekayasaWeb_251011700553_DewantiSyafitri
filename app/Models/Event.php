<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Event extends Model {
    protected $fillable = ['kategori_event_id','nama_event','slug','deskripsi','lokasi','tanggal_mulai','tanggal_selesai','harga_tiket','kuota','status'];
    public function kategoriEvent(): BelongsTo { return $this->belongsTo(KategoriEvent::class); }
    public function pendaftarans(): HasMany { return $this->hasMany(Pendaftaran::class); }
}