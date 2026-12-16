<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class KategoriEvent extends Model {
    protected $fillable = ['nama_kategori', 'deskripsi'];
    public function events(): HasMany { return $this->hasMany(Event::class); }
}