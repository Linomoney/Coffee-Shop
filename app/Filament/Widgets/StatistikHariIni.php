<?php

namespace App\Filament\Widgets;

use App\Models\Transaksi;
use App\Models\Meja;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;

class StatistikHariIni extends BaseWidget
{
    use HasWidgetShield;
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        $transaksiHariIni = Transaksi::hariIni();
        $totalTransaksi = $transaksiHariIni->count();
        $totalPendapatan = $transaksiHariIni->where('status_transaksi', '!=', 'dibatalkan')->sum('total_harga');
        $mejaTerisi = Meja::terisi()->count();
        $totalMeja = Meja::count();
        $antrianAktif = Transaksi::hariIni()->aktif()->max('nomor_antrian') ?? 0;
        $pesananPending = Transaksi::hariIni()->where('status_transaksi', 'pending')->count();

        return [
            Stat::make('📊 Total Transaksi Hari Ini', $totalTransaksi)
                ->description('Semua transaksi hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info')
                ->chart([7, 3, 4, 5, 6, $totalTransaksi]),

            Stat::make('💰 Pendapatan Hari Ini', 'Rp ' . number_format($totalPendapatan, 0, ',', '.'))
                ->description('Total pendapatan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('🪑 Meja Terisi', "{$mejaTerisi} / {$totalMeja}")
                ->description('Meja yang sedang dipakai')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color($mejaTerisi > 0 ? 'warning' : 'success'),

            Stat::make('🔢 Antrian Berjalan', "#{$antrianAktif}")
                ->description("{$pesananPending} pesanan menunggu")
                ->descriptionIcon('heroicon-m-queue-list')
                ->color('warning'),
        ];
    }
}
