<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Meja;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class PesanMeja extends Component
{
    public $meja_id;
    public $kategori_id;
    public $search = '';
    public $cart = [];
    public $catatan = '';
    public $step = 1; // 1: Pilih Meja, 2: Pilih Menu & Cart, 3: Konfirmasi

    protected $queryString = ['meja_id'];

    public function mount()
    {
        // Jika ada meja_id di query string (misal scan QR code)
        if ($this->meja_id) {
            $meja = Meja::find($this->meja_id);
            if ($meja) {
                if ($meja->status_meja === 'terisi') {
                    // Check if there is an active transaction for this user on this table
                    $transaksiAktifUser = Transaksi::where('meja_id', $this->meja_id)
                        ->where('pengguna_id', auth()->id())
                        ->whereIn('status_transaksi', ['pending', 'diproses'])
                        ->first();

                    if ($transaksiAktifUser) {
                        session()->flash('warning', 'Anda memiliki pesanan aktif di meja ini. Silakan pantau status pesanan Anda.');
                        return redirect()->route('pesanan-saya');
                    }

                    session()->flash('error', "Meja {$meja->nomor_meja} saat ini sedang terisi. Silakan pilih meja lain.");
                    $this->meja_id = null;
                    $this->step = 1;
                } else {
                    $this->step = 2;
                }
            } else {
                $this->meja_id = null;
            }
        }

        // Set default kategori ke kategori pertama jika ada
        $kategoriPertama = Kategori::orderBy('urutan')->first();
        if ($kategoriPertama) {
            $this->kategori_id = $kategoriPertama->id;
        }

        // Restore cart from session if exists
        $this->cart = session()->get('cart_' . auth()->id(), []);
    }

    public function selectMeja($id)
    {
        $meja = Meja::find($id);
        if ($meja && $meja->status_meja === 'kosong') {
            $this->meja_id = $id;
            $this->step = 2;
            $this->saveSession();
        } else {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Meja ini sedang digunakan.']);
        }
    }

    public function selectKategori($id)
    {
        $this->kategori_id = $id;
    }

    public function addToCart($produkId)
    {
        $produk = Produk::find($produkId);
        if (!$produk || !$produk->tersedia) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Produk tidak tersedia.']);
            return;
        }

        if (isset($this->cart[$produkId])) {
            $this->cart[$produkId]['jumlah']++;
            $this->cart[$produkId]['subtotal'] = $this->cart[$produkId]['jumlah'] * $produk->harga;
        } else {
            $this->cart[$produkId] = [
                'produk_id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'jumlah' => 1,
                'subtotal' => $produk->harga,
                'gambar' => $produk->gambar,
                'catatan_item' => '',
            ];
        }

        $this->saveSession();
        $this->dispatch('notify', ['type' => 'success', 'message' => "{$produk->nama_produk} ditambahkan ke keranjang."]);
    }

    public function updateQuantity($produkId, $qty)
    {
        $qty = intval($qty);
        if ($qty <= 0) {
            $this->removeFromCart($produkId);
            return;
        }

        if (isset($this->cart[$produkId])) {
            $this->cart[$produkId]['jumlah'] = $qty;
            $this->cart[$produkId]['subtotal'] = $qty * $this->cart[$produkId]['harga'];
            $this->saveSession();
        }
    }

    public function updateNote($produkId, $note)
    {
        if (isset($this->cart[$produkId])) {
            $this->cart[$produkId]['catatan_item'] = $note;
            $this->saveSession();
        }
    }

    public function removeFromCart($produkId)
    {
        if (isset($this->cart[$produkId])) {
            $nama = $this->cart[$produkId]['nama_produk'];
            unset($this->cart[$produkId]);
            $this->saveSession();
            $this->dispatch('notify', ['type' => 'info', 'message' => "{$nama} dihapus dari keranjang."]);
        }
    }

    public function getCartTotal()
    {
        return collect($this->cart)->sum('subtotal');
    }

    public function saveSession()
    {
        session()->put('cart_' . auth()->id(), $this->cart);
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Keranjang belanja kosong!']);
            return;
        }

        if (!$this->meja_id) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Silakan pilih meja terlebih dahulu!']);
            $this->step = 1;
            return;
        }

        $meja = Meja::find($this->meja_id);
        if (!$meja || $meja->status_meja === 'terisi') {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Meja sudah terisi, silakan pilih meja lain.']);
            $this->meja_id = null;
            $this->step = 1;
            return;
        }

        DB::transaction(function () use ($meja) {
            // Buat transaksi
            $transaksi = Transaksi::create([
                'pengguna_id' => auth()->id(),
                'meja_id' => $meja->id,
                'status_transaksi' => 'pending',
                'total_harga' => $this->getCartTotal(),
                'catatan' => $this->catatan,
            ]);

            // Buat detail transaksi
            foreach ($this->cart as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['produk_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal' => $item['subtotal'],
                    'catatan_item' => $item['catatan_item'],
                ]);
            }

            // Kirim notifikasi ke Admin/Kasir menggunakan Filament Notifications (jika database channel aktif)
            try {
                $penerima = User::role(['super_admin', 'admin', 'kasir'])->get();
                Notification::make()
                    ->title('Pesanan Baru Masuk! ☕')
                    ->body("Pesanan baru dari Meja {$meja->nomor_meja} senilai Rp " . number_format($transaksi->total_harga, 0, ',', '.'))
                    ->success()
                    ->sendToDatabase($penerima);
            } catch (\Exception $e) {
                // Ignore error if shield or notification tables are missing
            }
        });

        // Clear cart
        $this->cart = [];
        session()->forget('cart_' . auth()->id());
        $this->catatan = '';

        session()->flash('success', 'Pesanan Anda berhasil dikirim! Silakan tunggu pesanan disajikan.');
        return redirect()->route('pesanan-saya');
    }

    public function setStep($step)
    {
        if ($step == 2 && !$this->meja_id) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Silakan pilih meja terlebih dahulu.']);
            return;
        }
        if ($step == 3 && empty($this->cart)) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Keranjang Anda kosong!']);
            return;
        }
        $this->step = $step;
    }

    public function render()
    {
        $mejas = Meja::orderBy('nomor_meja')->get();
        $kategoriList = Kategori::orderBy('urutan')->get();

        $produkQuery = Produk::where('tersedia', true);
        if ($this->kategori_id) {
            $produkQuery->where('kategori_id', $this->kategori_id);
        }
        if ($this->search) {
            $produkQuery->where('nama_produk', 'like', '%' . $this->search . '%');
        }
        $produks = $produkQuery->get();

        return view('livewire.pesan-meja', [
            'mejas' => $mejas,
            'kategoriList' => $kategoriList,
            'produks' => $produks,
        ])->layout('components.layouts.app');
    }
}
