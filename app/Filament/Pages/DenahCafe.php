<?php

namespace App\Filament\Pages;

use App\Models\Meja;
use App\Models\Transaksi;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class DenahCafe extends Page
{
    use HasPageShield;
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Denah Cafe';

    protected static ?string $title = 'Denah Cafe';

    protected static string | \UnitEnum | null $navigationGroup = 'Manajemen Cafe';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.denah-cafe';

    protected ?string $pollingInterval = '5s';

    public array $mejaData = [];
    
    public array $statistik = [];

    public function rendering(): void
    {
        $this->mejaData = $this->getMejaData();
        $this->statistik = $this->getStatistik();
    }

    public function getMejaData(): array
    {
        return Meja::with(['transaksi' => function ($query) {
            $query->whereIn('status_transaksi', ['pending', 'diproses'])
                  ->latest()
                  ->limit(1);
        }, 'transaksi.pengguna', 'transaksi.detailTransaksi.produk'])->orderBy('nomor_meja')->get()->map(function ($meja) {
            $transaksiAktif = $meja->transaksi->first();
            return [
                'id' => $meja->id,
                'nomor_meja' => $meja->nomor_meja,
                'status_meja' => $meja->status_meja,
                'kapasitas' => $meja->kapasitas,
                'posisi_x' => $meja->posisi_x,
                'posisi_y' => $meja->posisi_y,
                'transaksi_id' => $transaksiAktif?->id,
                'nomor_antrian' => $transaksiAktif?->nomor_antrian,
                'status_transaksi' => $transaksiAktif?->status_transaksi,
                'pelanggan' => $transaksiAktif?->pengguna?->name,
                'total_harga' => $transaksiAktif?->total_harga,
                'items' => $transaksiAktif?->detailTransaksi->map(fn($d) => [
                    'nama_produk' => $d->produk->nama_produk,
                    'jumlah' => $d->jumlah,
                    'catatan_item' => $d->catatan_item,
                ])->toArray() ?? [],
            ];
        })->toArray();
    }

    public function getStatistik(): array
    {
        return [
            'total_meja' => Meja::count(),
            'meja_kosong' => Meja::kosong()->count(),
            'meja_terisi' => Meja::terisi()->count(),
            'antrian_aktif' => Transaksi::hariIni()->aktif()->count(),
        ];
    }

    public function prosesTransaksi($transaksiId)
    {
        $transaksi = Transaksi::find($transaksiId);
        if ($transaksi && $transaksi->status_transaksi === 'pending') {
            $transaksi->update(['status_transaksi' => 'diproses']);
            
            Notification::make()
                ->title('Pesanan Diproses')
                ->body("Pesanan Antrian #{$transaksi->nomor_antrian} (Meja {$transaksi->meja->nomor_meja}) sedang dikerjakan.")
                ->success()
                ->send();
        }
    }

    public function selesaiTransaksi($transaksiId)
    {
        $transaksi = Transaksi::find($transaksiId);
        if ($transaksi && $transaksi->status_transaksi === 'diproses') {
            DB::transaction(function () use ($transaksi) {
                $transaksi->update(['status_transaksi' => 'selesai']);
                Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'kosong']);
            });

            Notification::make()
                ->title('Pesanan Selesai')
                ->body("Pesanan Antrian #{$transaksi->nomor_antrian} berhasil diselesaikan.")
                ->success()
                ->send();
        }
    }

    public function batalkanTransaksi($transaksiId)
    {
        $transaksi = Transaksi::find($transaksiId);
        if ($transaksi && in_array($transaksi->status_transaksi, ['pending', 'diproses'])) {
            DB::transaction(function () use ($transaksi) {
                $transaksi->update(['status_transaksi' => 'dibatalkan']);
                Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'kosong']);
            });

            Notification::make()
                ->title('Pesanan Dibatalkan')
                ->body("Pesanan Antrian #{$transaksi->nomor_antrian} telah dibatalkan.")
                ->danger()
                ->send();
        }
    }

    public function kosongkanMeja($mejaId)
    {
        $meja = Meja::find($mejaId);
        if ($meja) {
            $meja->update(['status_meja' => 'kosong']);

            Notification::make()
                ->title('Meja Dikosongkan')
                ->body("Status Meja {$meja->nomor_meja} telah diubah menjadi Kosong.")
                ->success()
                ->send();
        }
    }
}
