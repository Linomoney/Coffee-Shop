<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    /**
     * Model Produk
     * Merepresentasikan produk/menu yang dijual di cafe
     */

    protected $table = 'produk';

    protected $fillable = [
        'nama_produk',
        'harga',
        'deskripsi',
        'gambar',
        'kategori_id',
        'tersedia',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tersedia' => 'boolean',
    ];

    /**
     * Relasi: Produk milik satu kategori
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Relasi: Produk memiliki banyak detail transaksi
     */
    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'produk_id');
    }

    /**
     * Format harga ke Rupiah
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
