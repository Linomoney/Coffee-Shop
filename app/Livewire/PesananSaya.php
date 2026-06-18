<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Transaksi;
use App\Models\Meja;
use Illuminate\Support\Facades\DB;

class PesananSaya extends Component
{
    public $confirmingCancelId = null;

    public function getListeners()
    {
        return [
            "echo:transaksi,TransaksiUpdated" => '$refresh',
        ];
    }

    public function getActiveOrders()
    {
        return Transaksi::with(['meja', 'detailTransaksi.produk'])
            ->where('pengguna_id', auth()->id())
            ->whereIn('status_transaksi', ['pending', 'diproses'])
            ->latest()
            ->get();
    }

    public function getPastOrders()
    {
        return Transaksi::with(['meja', 'detailTransaksi.produk'])
            ->where('pengguna_id', auth()->id())
            ->whereIn('status_transaksi', ['selesai', 'dibatalkan'])
            ->latest()
            ->take(10)
            ->get();
    }

    public function confirmCancel($id)
    {
        $this->confirmingCancelId = $id;
    }

    public function cancelOrder($id)
    {
        $transaksi = Transaksi::where('id', $id)
            ->where('pengguna_id', auth()->id())
            ->where('status_transaksi', 'pending')
            ->first();

        if ($transaksi) {
            DB::transaction(function () use ($transaksi) {
                $transaksi->update(['status_transaksi' => 'dibatalkan']);
                // status_meja will auto-update to 'kosong' in the model's updated observer if it was set to terisi
                Meja::where('id', $transaksi->meja_id)->update(['status_meja' => 'kosong']);
            });

            $this->confirmingCancelId = null;
            $this->dispatch('notify', ['type' => 'success', 'message' => 'Pesanan berhasil dibatalkan.']);
        } else {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Pesanan tidak dapat dibatalkan karena sedang diproses atau sudah selesai.']);
        }
    }

    public function render()
    {
        return view('livewire.pesanan-saya', [
            'activeOrders' => $this->getActiveOrders(),
            'pastOrders' => $this->getPastOrders(),
        ])->layout('components.layouts.app');
    }
}
