<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Peserta extends Model {
    protected $fillable = ['user_id', 'nama_lengkap', 'no_hp', 'instansi'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function pendaftarans(): HasMany { return $this->hasMany(Pendaftaran::class); }
}