<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaksi extends Model
{
    /**
     * Model Transaksi
     * Merepresentasikan transaksi/pesanan pelanggan
     */

    protected $table = 'transaksi';

    protected $fillable = [
        'nomor_transaksi',
        'pengguna_id',
        'meja_id',
        'nomor_antrian',
        'status_transaksi',
        'total_harga',
        'catatan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
    ];

    /**
     * Boot model: auto-generate nomor transaksi dan nomor antrian
     */
    protected static function booted(): void
    {
        static::creating(function (Transaksi $transaksi) {
            // Generate nomor transaksi: TRX-YYYYMMDD-XXXX
            if (empty($transaksi->nomor_transaksi)) {
                $tanggal = now()->format('Ymd');
                $hitungHariIni = static::whereDate('created_at', today())->count() + 1;
                $transaksi->nomor_transaksi = 'TRX-' . $tanggal . '-' . str_pad($hitungHariIni, 4, '0', STR_PAD_LEFT);
            }

            // Generate nomor antrian harian
            if (empty($transaksi->nomor_antrian)) {
                $antrianTerakhir = static::whereDate('created_at', today())->max('nomor_antrian');
                $transaksi->nomor_antrian = ($antrianTerakhir ?? 0) + 1;
            }

            // Set meja jadi terisi
            if ($transaksi->meja_id) {
                Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'terisi']);
            }
        });

        static::updating(function (Transaksi $transaksi) {
            // Jika status transaksi berubah ke 'selesai' atau 'dibatalkan', reset meja
            if ($transaksi->isDirty('status_transaksi') &&
                in_array($transaksi->status_transaksi, ['selesai', 'dibatalkan'])) {
                Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'kosong']);
            }
        });
    }

    /**
     * Relasi: Transaksi milik satu pengguna
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    /**
     * Relasi: Transaksi milik satu meja
     */
    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class, 'meja_id');
    }

    /**
     * Relasi: Transaksi memiliki banyak detail
     */
    public function detailTransaksi(): HasMany
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }

    /**
     * Hitung ulang total harga dari detail transaksi
     */
    public function hitungTotalHarga(): void
    {
        $this->total_harga = $this->detailTransaksi()->sum('subtotal');
        $this->saveQuietly();
    }

    /**
     * Format total harga ke Rupiah
     */
    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    /**
     * Scope: Transaksi aktif (pending/diproses)
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status_transaksi', ['pending', 'diproses']);
    }

    /**
     * Scope: Transaksi hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', today());
    }
}
