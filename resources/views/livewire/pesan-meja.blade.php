<div>
    <!-- Hero Banner for Ordering -->
    <div class="relative py-12 overflow-hidden bg-gradient-to-b from-coffee-950/40 to-transparent border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white tracking-tight">
                Pesan dari <span class="text-coffee-400">Meja Anda</span>
            </h1>
            <p class="mt-3 text-lg text-zinc-400 max-w-xl mx-auto">
                Lakukan pemesanan mandiri secara cepat. Pilih meja, tentukan menu favorit Anda, dan lacak pesanan secara real-time.
            </p>
        </div>
    </div>

    <!-- Stepper Navigation -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 mt-8">
        <div class="flex items-center justify-between relative">
            <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-0.5 bg-zinc-800 z-0"></div>
            
            <!-- Step 1 -->
            <button wire:click="setStep(1)" class="relative z-10 flex flex-col items-center group focus:outline-none">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $step >= 1 ? 'bg-coffee-500 text-white shadow-lg shadow-coffee-500/20' : 'bg-zinc-800 text-zinc-400' }}">
                    1
                </div>
                <span class="text-xs font-semibold mt-2 {{ $step == 1 ? 'text-coffee-400' : 'text-zinc-400' }}">Pilih Meja</span>
            </button>

            <!-- Step 2 -->
            <button wire:click="setStep(2)" class="relative z-10 flex flex-col items-center group focus:outline-none" {{ !$meja_id ? 'disabled' : '' }}>
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $step >= 2 ? 'bg-coffee-500 text-white shadow-lg shadow-coffee-500/20' : 'bg-zinc-800 text-zinc-400' }}">
                    2
                </div>
                <span class="text-xs font-semibold mt-2 {{ $step == 2 ? 'text-coffee-400' : 'text-zinc-400' }}">Pilih Menu</span>
            </button>

            <!-- Step 3 -->
            <button wire:click="setStep(3)" class="relative z-10 flex flex-col items-center group focus:outline-none" {{ empty($cart) ? 'disabled' : '' }}>
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-300 {{ $step >= 3 ? 'bg-coffee-500 text-white shadow-lg shadow-coffee-500/20' : 'bg-zinc-800 text-zinc-400' }}">
                    3
                </div>
                <span class="text-xs font-semibold mt-2 {{ $step == 3 ? 'text-coffee-400' : 'text-zinc-400' }}">Konfirmasi</span>
            </button>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-20">
        
        <!-- STEP 1: PILIH MEJA -->
        @if ($step == 1)
            <div class="space-y-8">
                <div class="text-center">
                    <h2 class="font-heading font-bold text-2xl text-white">Denah Layout Cafe</h2>
                    <p class="text-zinc-400 text-sm mt-1">Silakan pilih meja Anda yang berstatus kosong (hijau) untuk mulai memesan.</p>
                </div>

                <!-- Seating Grid -->
                <div class="glass p-8 rounded-3xl max-w-4xl mx-auto border border-white/5 shadow-2xl">
                    <div class="grid grid-cols-3 gap-6 relative max-w-2xl mx-auto py-6">
                        @foreach ($mejas as $meja)
                            <div 
                                wire:key="meja-{{ $meja->id }}"
                                wire:click="{{ $meja->status_meja === 'kosong' ? 'selectMeja(' . $meja->id . ')' : '' }}"
                                class="glass-card p-6 rounded-2xl flex flex-col items-center justify-between gap-4 relative overflow-hidden group {{ $meja->status_meja === 'kosong' ? 'cursor-pointer hover:border-coffee-500/30' : 'opacity-60 cursor-not-allowed border-red-500/10' }}"
                                style="grid-column-start: {{ $meja->posisi_x }}; grid-row-start: {{ $meja->posisi_y }};"
                            >
                                <!-- Background indicators -->
                                <div class="absolute -top-12 -right-12 w-24 h-24 rounded-full filter blur-xl transition-all duration-300 {{ $meja->status_meja === 'kosong' ? 'bg-emerald-500/5 group-hover:bg-emerald-500/10' : 'bg-red-500/5' }}"></div>
                                
                                <div class="w-full flex items-center justify-between z-10">
                                    <span class="text-xs font-bold uppercase tracking-wider text-zinc-400">Meja</span>
                                    
                                    <!-- Badge status -->
                                    @if ($meja->status_meja === 'kosong')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            🟢 KOSONG
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-500/10 text-red-400 border border-red-500/20">
                                            🔴 TERISI
                                        </span>
                                    @endif
                                </div>

                                <div class="my-3 text-center z-10">
                                    <h3 class="font-heading font-extrabold text-5xl text-white group-hover:scale-110 transition-transform duration-300">
                                        {{ $meja->nomor_meja }}
                                    </h3>
                                    <p class="text-xs text-zinc-500 mt-2">Kapasitas: {{ $meja->kapasitas }} Orang</p>
                                </div>

                                <div class="w-full z-10 mt-2">
                                    @if ($meja->status_meja === 'kosong')
                                        <button class="w-full py-2.5 bg-coffee-500/10 hover:bg-coffee-500 text-coffee-400 hover:text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 border border-coffee-500/20">
                                            Pilih Meja ini
                                        </button>
                                    @else
                                        <button disabled class="w-full py-2.5 bg-zinc-900 text-zinc-600 font-semibold text-xs uppercase tracking-wider rounded-xl border border-white/5 cursor-not-allowed">
                                            Sedang Digunakan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="text-center text-xs text-zinc-500 max-w-sm mx-auto flex items-center justify-center gap-2">
                    <span>💡</span>
                    <span>Status meja diperbarui secara real-time. Hubungi barista jika menemui kendala.</span>
                </div>
            </div>
        @endif

        <!-- STEP 2: PILIH MENU & KERANJANG -->
        @if ($step == 2)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left/Middle Columns: Menu Explorer -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="font-heading font-bold text-2xl text-white flex items-center gap-2">
                                <span>🍽️</span> Menu Pilihan 
                                <span class="px-2 py-0.5 rounded bg-white/5 text-xs text-coffee-400 font-normal">
                                    Meja {{ \App\Models\Meja::find($meja_id)?->nomor_meja }}
                                </span>
                            </h2>
                            <p class="text-zinc-400 text-sm mt-0.5">Eksplorasi rasa premium terbaik kami hari ini.</p>
                        </div>

                        <!-- Search Bar -->
                        <div class="relative w-full sm:w-64">
                            <input 
                                wire:model.live="search"
                                type="text" 
                                placeholder="Cari menu kopi/makanan..."
                                class="w-full pl-10 pr-4 py-2 bg-white/5 border border-white/5 hover:border-white/10 focus:border-coffee-500 text-sm rounded-xl focus:outline-none transition-all duration-200 placeholder:text-zinc-500"
                            >
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 text-sm">🔍</span>
                        </div>
                    </div>

                    <!-- Category Tabs -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-white/5">
                        @foreach ($kategoriList as $kat)
                            <button 
                                wire:key="kat-{{ $kat->id }}"
                                wire:click="selectKategori({{ $kat->id }})"
                                class="px-4 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-wider flex items-center gap-2 whitespace-nowrap transition-all duration-200 border {{ $kategori_id == $kat->id ? 'bg-coffee-500 text-white border-coffee-500 shadow-lg shadow-coffee-500/10' : 'bg-white/5 text-zinc-400 border-transparent hover:text-white hover:bg-white/10' }}"
                            >
                                <span class="text-sm">{{ $kat->ikon }}</span>
                                <span>{{ $kat->nama_kategori }}</span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Products Grid -->
                    @if ($produks->isEmpty())
                        <div class="glass p-12 rounded-3xl text-center border border-white/5">
                            <span class="text-4xl">🔎</span>
                            <h3 class="font-heading font-semibold text-white mt-4 text-base">Menu Tidak Ditemukan</h3>
                            <p class="text-zinc-400 text-xs mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach ($produks as $produk)
                                <div 
                                    wire:key="produk-{{ $produk->id }}"
                                    class="glass-card p-5 rounded-2xl flex items-start gap-4"
                                >
                                    <!-- Product Image/Emoji -->
                                    <div class="w-20 h-20 rounded-xl bg-zinc-900 border border-white/5 flex items-center justify-center select-none flex-shrink-0 relative overflow-hidden shadow-inner">
                                        @if ($produk->gambar)
                                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                        @else
                                            @php
                                                $prodKategori = $kategoriList->firstWhere('id', $produk->kategori_id);
                                                $prodKategoriNama = $prodKategori?->nama_kategori ?? '';
                                            @endphp
                                            <img src="{{ 
                                                \Illuminate\Support\Str::contains($prodKategoriNama, 'Kopi') && !\Illuminate\Support\Str::contains($prodKategoriNama, 'Non')
                                                    ? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&auto=format&fit=crop&q=80'
                                                    : (\Illuminate\Support\Str::contains($prodKategoriNama, 'Non')
                                                        ? 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=500&auto=format&fit=crop&q=80'
                                                        : (\Illuminate\Support\Str::contains($prodKategoriNama, 'Cemilan')
                                                            ? 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500&auto=format&fit=crop&q=80'
                                                            : 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500&auto=format&fit=crop&q=80'))
                                            }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                            <div class="absolute bottom-1 right-1 w-5 h-5 rounded-full bg-[#0f0a07]/80 backdrop-blur border border-white/10 flex items-center justify-center text-[10px] shadow">
                                                {{ $prodKategori?->ikon ?? '☕' }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Info -->
                                    <div class="flex-grow flex flex-col justify-between h-full min-h-[80px]">
                                        <div>
                                            <div class="flex justify-between items-start gap-2">
                                                <h4 class="font-semibold text-sm text-white line-clamp-1 leading-snug">{{ $produk->nama_produk }}</h4>
                                                <span class="font-heading font-extrabold text-sm text-coffee-400 flex-shrink-0">
                                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <p class="text-[11px] text-zinc-400 line-clamp-2 mt-1 leading-relaxed">{{ $produk->deskripsi }}</p>
                                        </div>

                                        <div class="mt-3 flex items-center justify-end">
                                            <button 
                                                wire:click="addToCart({{ $produk->id }})"
                                                class="px-3 py-1.5 bg-coffee-500 hover:bg-coffee-600 active:scale-95 text-white font-bold text-[10px] uppercase tracking-wider rounded-lg transition-all duration-200"
                                            >
                                                + Tambah
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right Column: Cart Drawer / Sidebar -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="glass p-6 rounded-3xl border border-white/5 sticky top-28 shadow-2xl flex flex-col max-h-[80vh]">
                        <div class="flex items-center justify-between pb-4 border-b border-white/5 flex-shrink-0">
                            <h3 class="font-heading font-bold text-lg text-white flex items-center gap-2">
                                <span>🛒</span> Keranjang Anda
                            </h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-coffee-500/10 text-coffee-400 text-xs font-bold">
                                {{ collect($cart)->sum('jumlah') }} Item
                            </span>
                        </div>

                        <!-- Cart Items List -->
                        <div class="flex-grow overflow-y-auto py-4 space-y-4 my-2 divide-y divide-white/5">
                            @if (empty($cart))
                                <div class="py-12 text-center text-zinc-500">
                                    <span class="text-3xl block">🧺</span>
                                    <span class="text-xs mt-3 block">Keranjang masih kosong</span>
                                </div>
                            @else
                                @foreach ($cart as $index => $item)
                                    <div wire:key="cart-item-{{ $item['produk_id'] }}" class="pt-4 first:pt-0 flex flex-col gap-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="flex-grow">
                                                <h5 class="text-xs font-semibold text-white line-clamp-1">{{ $item['nama_produk'] }}</h5>
                                                <span class="text-[10px] text-zinc-400 block mt-0.5">
                                                    Rp {{ number_format($item['harga'], 0, ',', '.') }} / porsi
                                                </span>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-xs font-bold text-white block">
                                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quantity and Note Controls -->
                                        <div class="flex items-center justify-between gap-4 mt-1">
                                            <div class="flex items-center bg-white/5 rounded-lg border border-white/5 p-0.5">
                                                <button 
                                                    wire:click="updateQuantity({{ $item['produk_id'] }}, {{ $item['jumlah'] - 1 }})"
                                                    class="w-6 h-6 flex items-center justify-center text-xs font-bold hover:bg-white/10 rounded-md text-zinc-400 hover:text-white transition-colors"
                                                >
                                                    -
                                                </button>
                                                <span class="w-8 text-center text-xs font-bold text-white">{{ $item['jumlah'] }}</span>
                                                <button 
                                                    wire:click="updateQuantity({{ $item['produk_id'] }}, {{ $item['jumlah'] + 1 }})"
                                                    class="w-6 h-6 flex items-center justify-center text-xs font-bold hover:bg-white/10 rounded-md text-zinc-400 hover:text-white transition-colors"
                                                >
                                                    +
                                                </button>
                                            </div>

                                            <button 
                                                wire:click="removeFromCart({{ $item['produk_id'] }})"
                                                class="text-[10px] text-red-400 hover:text-red-300 font-semibold"
                                            >
                                                Hapus
                                            </button>
                                        </div>

                                        <!-- Item custom note -->
                                        <div class="relative mt-1">
                                            <input 
                                                type="text"
                                                value="{{ $item['catatan_item'] }}"
                                                placeholder="Catatan: es dikit/manis (tekan Enter)"
                                                wire:keydown.enter="updateNote({{ $item['produk_id'] }}, $event.target.value)"
                                                wire:blur="updateNote({{ $item['produk_id'] }}, $event.target.value)"
                                                class="w-full px-2.5 py-1.5 bg-zinc-900 border border-white/5 rounded-lg text-[10px] focus:outline-none focus:border-coffee-500/50 text-zinc-300 placeholder:text-zinc-600"
                                            >
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <!-- Summary and Checkout -->
                        <div class="pt-4 border-t border-white/5 space-y-4 flex-shrink-0">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-zinc-400">Total Tagihan</span>
                                <span class="font-heading font-extrabold text-lg text-coffee-400">
                                    Rp {{ number_format($this->getCartTotal(), 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <button 
                                    wire:click="setStep(1)"
                                    class="py-3 text-center border border-white/10 hover:bg-white/5 text-zinc-300 font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200"
                                >
                                    Ubah Meja
                                </button>
                                <button 
                                    wire:click="setStep(3)"
                                    {{ empty($cart) ? 'disabled' : '' }}
                                    class="py-3 text-center bg-coffee-500 hover:bg-coffee-600 disabled:bg-zinc-800 disabled:text-zinc-600 disabled:cursor-not-allowed text-white font-semibold text-xs uppercase tracking-wider rounded-xl transition-all duration-200 shadow-lg shadow-coffee-500/10 active:scale-95"
                                >
                                    Lanjut Order
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif

        <!-- STEP 3: KONFIRMASI -->
        @if ($step == 3)
            <div class="max-w-3xl mx-auto space-y-8">
                <div class="text-center">
                    <h2 class="font-heading font-bold text-2xl text-white">Konfirmasi Pemesanan</h2>
                    <p class="text-zinc-400 text-sm mt-1">Harap teliti kembali pesanan dan meja Anda sebelum checkout.</p>
                </div>

                <div class="glass p-8 rounded-3xl border border-white/5 shadow-2xl space-y-6">
                    
                    <!-- Table Detail -->
                    <div class="flex items-center justify-between py-4 px-6 bg-white/5 rounded-2xl border border-white/5">
                        <div>
                            <span class="text-xs text-zinc-400 uppercase font-bold tracking-wider">Nomor Meja Anda</span>
                            <h4 class="font-heading font-extrabold text-2xl text-coffee-400 mt-1">
                                Meja {{ \App\Models\Meja::find($meja_id)?->nomor_meja }}
                            </h4>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-zinc-400 uppercase font-bold tracking-wider">Kapasitas Kursi</span>
                            <h4 class="text-base font-semibold text-white mt-1">
                                {{ \App\Models\Meja::find($meja_id)?->kapasitas }} Orang
                            </h4>
                        </div>
                    </div>

                    <!-- Items Summary -->
                    <div>
                        <h4 class="font-heading font-bold text-white mb-4 text-sm uppercase tracking-wider">Rincian Item</h4>
                        <div class="divide-y divide-white/5 space-y-4">
                            @foreach ($cart as $item)
                                <div wire:key="summary-{{ $item['produk_id'] }}" class="pt-4 first:pt-0 flex justify-between items-start">
                                    <div class="space-y-0.5">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-semibold text-white">{{ $item['nama_produk'] }}</span>
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/5 text-zinc-400 font-bold">
                                                x{{ $item['jumlah'] }}
                                            </span>
                                        </div>
                                        @if ($item['catatan_item'])
                                            <p class="text-[10px] text-zinc-500 italic">Catatan: "{{ $item['catatan_item'] }}"</p>
                                        @endif
                                    </div>
                                    <span class="text-xs font-bold text-white">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Checkout Note -->
                    <div class="space-y-2">
                        <label for="order-catatan" class="block text-xs font-bold text-zinc-400 uppercase tracking-wider">Catatan Tambahan untuk Barista</label>
                        <textarea 
                            id="order-catatan"
                            wire:model.defer="catatan"
                            rows="3"
                            placeholder="Tulis instruksi tambahan jika ada (misal: antarkan pesanan jika mie sudah siap saja)..."
                            class="w-full px-4 py-3 bg-zinc-900 border border-white/5 rounded-2xl text-sm focus:outline-none focus:border-coffee-500 text-zinc-300 placeholder:text-zinc-600"
                        ></textarea>
                    </div>

                    <!-- Bill calculation -->
                    <div class="pt-6 border-t border-white/5 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-zinc-500">Total yang harus dibayar</span>
                            <div class="font-heading font-extrabold text-3xl text-coffee-400 mt-1">
                                Rp {{ number_format($this->getCartTotal(), 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <button 
                                wire:click="setStep(2)"
                                class="px-6 py-3.5 border border-white/10 hover:bg-white/5 text-zinc-300 font-bold text-xs uppercase tracking-wider rounded-xl transition-all duration-200"
                            >
                                Kembali
                            </button>
                            <button 
                                wire:click="checkout"
                                class="px-8 py-3.5 bg-coffee-500 hover:bg-coffee-600 active:scale-95 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-coffee-500/20 transition-all duration-200 animate-pulse hover:animate-none"
                            >
                                Kirim Pesanan Sekarang
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        @endif

    </div>
</div>
