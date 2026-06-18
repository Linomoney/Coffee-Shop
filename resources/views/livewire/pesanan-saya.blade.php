<div>
    <!-- Hero Banner for Tracking -->
    <div class="relative py-12 overflow-hidden bg-gradient-to-b from-coffee-950/40 to-transparent border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="font-heading font-extrabold text-4xl sm:text-5xl text-white tracking-tight">
                Riwayat & <span class="text-coffee-400">Status Pesanan</span>
            </h1>
            <p class="mt-3 text-lg text-zinc-400 max-w-xl mx-auto">
                Pantau antrian pesanan Anda secara real-time. Pesanan Anda akan disajikan hangat oleh barista kami.
            </p>
        </div>
    </div>

    <!-- Main Container -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-20 space-y-12" wire:poll.5s>
        
        @if (session()->has('success'))
            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center gap-3">
                <span>✅</span>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('warning'))
            <div class="p-4 bg-yellow-500/10 border border-yellow-500/20 text-yellow-400 rounded-2xl flex items-center gap-3">
                <span>⚠️</span>
                <span class="text-sm font-medium">{{ session('warning') }}</span>
            </div>
        @endif

        <!-- 1. PESANAN AKTIF (PENDING & DIPROSES) -->
        <section class="space-y-6">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🔥</span>
                <h2 class="font-heading font-bold text-xl text-white">Pesanan Aktif</h2>
                <span class="px-2 py-0.5 rounded bg-coffee-500/10 text-coffee-400 text-xs font-semibold">Real-time Polling 5s</span>
            </div>

            @if ($activeOrders->isEmpty())
                <div class="glass p-12 rounded-3xl text-center border border-white/5 shadow-xl">
                    <span class="text-4xl">☕</span>
                    <h3 class="font-heading font-semibold text-white mt-4 text-base">Tidak Ada Pesanan Aktif</h3>
                    <p class="text-zinc-400 text-xs mt-1">Anda tidak memiliki pesanan yang sedang diproses saat ini.</p>
                    <a href="/pesan-meja" class="inline-block mt-5 px-6 py-2.5 bg-coffee-500 hover:bg-coffee-600 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-coffee-500/10">
                        Pesan Sekarang
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($activeOrders as $order)
                        <div 
                            wire:key="active-order-{{ $order->id }}"
                            class="glass p-6 sm:p-8 rounded-3xl border border-white/5 shadow-2xl relative overflow-hidden space-y-6"
                        >
                            <!-- Ambient light behind active order -->
                            <div class="absolute -top-12 -left-12 w-24 h-24 rounded-full filter blur-2xl {{ $order->status_transaksi === 'pending' ? 'bg-amber-500/5' : 'bg-blue-500/5' }}"></div>

                            <!-- Order Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-white/5 pb-6">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2.5">
                                        <span class="text-xs font-bold text-zinc-400 uppercase tracking-wider">{{ $order->nomor_transaksi }}</span>
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-bold uppercase border bg-white/5 border-white/10 text-white">
                                            Meja {{ $order->meja->nomor_meja }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-zinc-500">Dipesan pada {{ $order->created_at->format('H:i') }} WIB</p>
                                </div>

                                <div class="flex items-center gap-6">
                                    <!-- Queue Display -->
                                    <div class="text-left sm:text-right">
                                        <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">No. Antrian</span>
                                        <span class="font-heading font-extrabold text-3xl text-coffee-400">
                                            #{{ $order->nomor_antrian }}
                                        </span>
                                    </div>

                                    <!-- Status Badge -->
                                    <div>
                                        @if ($order->status_transaksi === 'pending')
                                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center gap-1.5 animate-pulse">
                                                ⏳ Menunggu Barista
                                            </span>
                                        @else
                                            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-500/10 text-blue-400 border border-blue-500/20 flex items-center gap-1.5">
                                                🔄 Sedang Dibuat
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items List -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-2">
                                <div class="space-y-4">
                                    <h4 class="font-heading font-bold text-white text-xs uppercase tracking-wider">Item Pesanan</h4>
                                    <div class="space-y-3">
                                        @foreach ($order->detailTransaksi as $detail)
                                            <div class="flex justify-between text-sm">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-zinc-300 font-semibold text-xs">{{ $detail->produk->nama_produk }}</span>
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/5 text-zinc-400 font-bold">
                                                        x{{ $detail->jumlah }}
                                                    </span>
                                                </div>
                                                <span class="text-zinc-400 font-medium">
                                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            @if ($detail->catatan_item)
                                                <p class="text-[10px] text-zinc-500 italic ml-2">Catatan: "{{ $detail->catatan_item }}"</p>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Progress Visualizer -->
                                <div class="space-y-4">
                                    <h4 class="font-heading font-bold text-white text-xs uppercase tracking-wider">Progress Pembuatan</h4>
                                    <div class="relative py-4">
                                        <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-zinc-800"></div>
                                        
                                        <!-- Step 1: Pending -->
                                        <div class="relative flex items-start gap-4 pl-8 pb-6">
                                            <div class="absolute left-2.5 -translate-x-1/2 w-3.5 h-3.5 rounded-full border-2 bg-zinc-950 {{ $order->status_transaksi === 'pending' ? 'border-amber-400 scale-125' : 'border-green-500 bg-green-500' }}"></div>
                                            <div>
                                                <h5 class="text-xs font-bold {{ $order->status_transaksi === 'pending' ? 'text-amber-400' : 'text-zinc-400' }}">Pesanan Diterima</h5>
                                                <p class="text-[10px] text-zinc-500 mt-0.5">Pesanan Anda telah masuk antrian barista.</p>
                                            </div>
                                        </div>

                                        <!-- Step 2: Diproses -->
                                        <div class="relative flex items-start gap-4 pl-8 pb-2">
                                            <div class="absolute left-2.5 -translate-x-1/2 w-3.5 h-3.5 rounded-full border-2 bg-zinc-950 {{ $order->status_transaksi === 'diproses' ? 'border-blue-400 scale-125 animate-ping' : ($order->status_transaksi === 'pending' ? 'border-zinc-800' : 'border-green-500 bg-green-500') }}"></div>
                                            <!-- Fallback static dot to keep design nice during animation ping -->
                                            <div class="absolute left-2.5 -translate-x-1/2 w-3.5 h-3.5 rounded-full border-2 bg-zinc-950 {{ $order->status_transaksi === 'diproses' ? 'border-blue-400 scale-125' : ($order->status_transaksi === 'pending' ? 'border-zinc-800' : 'border-green-500 bg-green-500') }}"></div>
                                            <div>
                                                <h5 class="text-xs font-bold {{ $order->status_transaksi === 'diproses' ? 'text-blue-400' : 'text-zinc-500' }}">Sedang Diracik</h5>
                                                <p class="text-[10px] text-zinc-500 mt-0.5">Kopi sedang diracik dengan sepenuh hati oleh barista.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- General Catatan & Cancel Action -->
                            <div class="pt-6 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                @if ($order->catatan)
                                    <div class="text-xs text-zinc-500 max-w-md">
                                        <span class="font-bold text-zinc-400">Catatan Pesanan:</span> "{{ $order->catatan }}"
                                    </div>
                                @else
                                    <div></div>
                                @endif

                                <div class="flex items-center gap-4 sm:ml-auto">
                                    <div class="text-right">
                                        <span class="text-[10px] text-zinc-500 block">Total Tagihan</span>
                                        <span class="text-base font-extrabold text-white">
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <!-- Cancel Order button only if pending -->
                                    @if ($order->status_transaksi === 'pending')
                                        @if ($confirmingCancelId === $order->id)
                                            <div class="flex items-center gap-2">
                                                <button 
                                                    wire:click="cancelOrder({{ $order->id }})"
                                                    class="px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all"
                                                >
                                                    Ya, Batalkan
                                                </button>
                                                <button 
                                                    wire:click="$set('confirmingCancelId', null)"
                                                    class="px-4 py-2.5 bg-zinc-800 hover:bg-zinc-700 text-zinc-300 font-bold text-xs uppercase tracking-wider rounded-xl transition-all"
                                                >
                                                    Batal
                                                </button>
                                            </div>
                                        @else
                                            <button 
                                                wire:click="confirmCancel({{ $order->id }})"
                                                class="px-4 py-2.5 bg-red-500/10 hover:bg-red-500/20 text-red-400 font-bold text-xs uppercase tracking-wider rounded-xl transition-all border border-red-500/20"
                                            >
                                                Batalkan Pesanan
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- 2. RIWAYAT PESANAN (SELESAI & DIBATALKAN) -->
        <section class="space-y-6">
            <div class="flex items-center gap-3">
                <span class="text-2xl">📋</span>
                <h2 class="font-heading font-bold text-xl text-white">Riwayat Pemesanan Lampau</h2>
            </div>

            @if ($pastOrders->isEmpty())
                <div class="glass p-8 rounded-3xl text-center border border-white/5 text-zinc-500">
                    <span class="text-xs">Anda belum memiliki riwayat transaksi selesai atau dibatalkan.</span>
                </div>
            @else
                <div class="glass rounded-3xl border border-white/5 shadow-xl overflow-hidden divide-y divide-white/5">
                    @foreach ($pastOrders as $order)
                        <div wire:key="past-order-{{ $order->id }}" class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-6 hover:bg-white/[0.01] transition-colors">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-white">{{ $order->nomor_transaksi }}</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-white/5 text-zinc-400 font-semibold border border-white/5">
                                        Meja {{ $order->meja->nomor_meja }}
                                    </span>
                                    
                                    <!-- Status indicator -->
                                    @if ($order->status_transaksi === 'selesai')
                                        <span class="text-[10px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full border border-emerald-500/20">
                                            🟢 SELESAI
                                        </span>
                                    @else
                                        <span class="text-[10px] font-bold text-red-400 bg-red-500/10 px-2 py-0.5 rounded-full border border-red-500/20">
                                            🔴 DIBATALKAN
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-zinc-500">
                                    Tanggal {{ $order->created_at->format('d M Y, H:i') }} WIB • {{ $order->detailTransaksi->count() }} item
                                </p>
                                <div class="text-xs text-zinc-400 line-clamp-1 pt-1">
                                    {{ $order->detailTransaksi->map(fn($d) => "{$d->produk->nama_produk} (x{$d->jumlah})")->implode(', ') }}
                                </div>
                            </div>

                            <div class="text-left sm:text-right flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2 flex-shrink-0">
                                <span class="text-xs text-zinc-500 sm:block hidden">Total Belanja</span>
                                <span class="text-sm font-extrabold text-white">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

    </div>
</div>
