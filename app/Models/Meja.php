<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
    /**
     * Model Meja
     * Merepresentasikan meja di cafe
     */

    protected $table = 'meja';

    protected $fillable = [
        'nomor_meja',
        'status_meja',
        'posisi_x',
        'posisi_y',
        'kapasitas',
        'qr_code',
    ];

    /**
     * Relasi: Meja memiliki banyak transaksi
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'meja_id');
    }

    /**
     * Cek apakah meja memiliki transaksi aktif (pending/diproses)
     */
    public function transaksiAktif()
    {
        return $this->transaksi()
            ->whereIn('status_transaksi', ['pending', 'diproses'])
            ->first();
    }

    /**
     * Scope: Meja kosong
     */
    public function scopeKosong($query)
    {
        return $query->where('status_meja', 'kosong');
    }

    /**
     * Scope: Meja terisi
     */
    public function scopeTerisi($query)
    {
        return $query->where('status_meja', 'terisi');
    }

    /**
     * Ambil nomor antrian aktif di meja ini
     */
    public function getNomorAntrianAktifAttribute()
    {
        $transaksiAktif = $this->transaksiAktif();
        return $transaksiAktif ? $transaksiAktif->nomor_antrian : null;
    }
}
