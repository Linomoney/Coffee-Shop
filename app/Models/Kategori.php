<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    /**
     * Model Kategori
     * Merepresentasikan kategori produk (Kopi, Non-Kopi, Makanan, dll)
     */

    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'ikon',
        'urutan',
    ];

    /**
     * Relasi: Kategori memiliki banyak produk
     */
    public function produk(): HasMany
    {
        return $this->hasMany(Produk::class, 'kategori_id');
    }
}
