<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailTransaksi extends Model
{
    /**
     * Model DetailTransaksi
     * Merepresentasikan item-item dalam setiap transaksi
     */

    protected $table = 'detail_transaksi';

    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'catatan_item',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Boot model: auto-calculate subtotal
     */
    protected static function booted(): void
    {
        static::creating(function (DetailTransaksi $detail) {
            // Set harga satuan dari produk jika belum diisi
            if (empty($detail->harga_satuan) && $detail->produk_id) {
                $produk = Produk::find($detail->produk_id);
                if ($produk) {
                    $detail->harga_satuan = $produk->harga;
                }
            }

            // Hitung subtotal
            $detail->subtotal = $detail->harga_satuan * $detail->jumlah;
        });

        static::saved(function (DetailTransaksi $detail) {
            // Update total harga transaksi
            if ($detail->transaksi) {
                $detail->transaksi->hitungTotalHarga();
            }
        });

        static::deleted(function (DetailTransaksi $detail) {
            // Update total harga transaksi setelah hapus
            if ($detail->transaksi) {
                $detail->transaksi->hitungTotalHarga();
            }
        });
    }

    /**
     * Relasi: Detail milik satu transaksi
     */
    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    /**
     * Relasi: Detail milik satu produk
     */
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
