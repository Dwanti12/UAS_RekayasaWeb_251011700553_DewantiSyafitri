<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Pembayaran extends Model {
    protected $fillable = ['pendaftaran_id','metode_bayar','jumlah_bayar','bukti_bayar','status','tanggal_bayar'];
    public function pendaftaran(): BelongsTo { return $this->belongsTo(Pendaftaran::class); }
}