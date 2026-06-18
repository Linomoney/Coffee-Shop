<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kasir Kopi - Premium Coffee Shop Experience</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN for standalone premium look) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        coffee: {
                            50: '#fdf8f5',
                            100: '#fbeee6',
                            200: '#f5d9c7',
                            300: '#eebfa5',
                            400: '#df8e67',
                            500: '#d16a3a',
                            600: '#c2532b',
                            700: '#a13f21',
                            800: '#81311c',
                            900: '#682819',
                            950: '#38120b',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f0a07; /* Dark coffee background */
            background-image: 
                radial-gradient(at 0% 0%, hsla(24,100%,10%,0.25) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(24,100%,10%,0.2) 0px, transparent 50%);
            color: #f3eae3;
        }
        .glass {
            background: rgba(22, 15, 11, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(251, 238, 230, 0.05);
        }
        .glass-card {
            background: rgba(26, 18, 13, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(251, 238, 230, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            transform: translateY(-4px);
            border: 1px solid rgba(209, 106, 58, 0.25);
            box-shadow: 0 20px 40px -15px rgba(209, 106, 58, 0.15);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-coffee-500 selection:text-white" x-data="{ activeTab: 'all', activeSection: 'beranda' }">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-40 w-full glass border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center gap-3">
                    <a href="/" class="flex items-center gap-2 group">
                        <span class="text-3xl filter drop-shadow">☕</span>
                        <div class="flex flex-col">
                            <span class="font-heading font-extrabold text-xl tracking-tight text-white group-hover:text-coffee-400 transition-colors">KASIR KOPI</span>
                            <span class="text-[10px] tracking-widest text-coffee-500 uppercase font-semibold">Premium Cafe</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <nav class="hidden md:flex items-center gap-2" x-data="{ activeSection: 'beranda' }" x-init="
                    const sections = ['beranda','menu','denah'];
                    const observer = new IntersectionObserver((entries)=>{
                        entries.forEach(entry=>{ if(entry.isIntersecting){ activeSection = entry.target.id; } });
                    }, { rootMargin: '-40% 0px -40% 0px', threshold: 0 });
                    sections.forEach(id=>{ const el=document.getElementById(id); if(el) observer.observe(el); });
                ">
                    <a href="#beranda" :class="activeSection === 'beranda' ? 'px-4 py-2 rounded-lg text-sm font-medium text-white bg-coffee-500 border-coffee-500' : 'px-4 py-2 rounded-lg text-sm font-medium text-white hover:bg-white/5'" class="transition-all">Beranda</a>
                    <a href="#menu" :class="activeSection === 'menu' ? 'px-4 py-2 rounded-lg text-sm font-medium text-white bg-coffee-500 border-coffee-500' : 'px-4 py-2 rounded-lg text-sm font-medium text-zinc-400 hover:text-white hover:bg-white/5'" class="transition-all">Menu</a>
                    <a href="#denah" :class="activeSection === 'denah' ? 'px-4 py-2 rounded-lg text-sm font-medium text-white bg-coffee-500 border-coffee-500' : 'px-4 py-2 rounded-lg text-sm font-medium text-zinc-400 hover:text-white hover:bg-white/5'" class="transition-all">Denah Cafe</a>
                    @auth
                        <a href="/pesanan-saya" class="px-4 py-2 rounded-lg text-sm font-medium text-zinc-400 hover:text-white hover:bg-white/5 transition-all">Pesanan Saya</a>
                    @endauth
                </nav>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'kasir']))
                            <a href="/admin" class="px-4 py-2 bg-zinc-800 hover:bg-zinc-700 text-zinc-200 hover:text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all border border-white/5">
                                Panel Admin
                            </a>
                        @endif

                        <div class="flex items-center gap-3 bg-white/5 pl-4 pr-2 py-1.5 rounded-full border border-white/5">
                            <span class="text-xs font-medium text-zinc-300">Hai, {{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="p-1 hover:bg-red-500/20 text-zinc-400 hover:text-red-400 rounded-full transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="/admin/login" class="text-sm font-semibold text-zinc-300 hover:text-white transition-colors">Masuk</a>
                        <a href="/admin/register" class="px-5 py-2.5 bg-coffee-500 hover:bg-coffee-600 active:scale-95 text-white text-sm font-semibold rounded-xl transition-all shadow-lg shadow-coffee-500/20">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden items-center" x-data="{ open: false }">
                    <button @click="open = !open" class="p-2 rounded-lg hover:bg-white/5 text-zinc-400 hover:text-white transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    
                    <!-- Mobile Menu Dropdown -->
                    <div x-show="open" @click.away="open = false" x-transition class="absolute top-20 right-4 left-4 glass rounded-2xl p-4 border border-white/10 shadow-2xl flex flex-col gap-2">
                        <a href="/" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Beranda</a>
                        <a href="#menu" @click="open = false" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Menu</a>
                        <a href="#denah" @click="open = false" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Denah Cafe</a>
                        @auth
                            <a href="/pesanan-saya" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Pesanan Saya</a>
                            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'kasir']))
                                <a href="/admin" class="px-4 py-3 rounded-xl bg-zinc-800 text-base font-medium text-zinc-200 hover:text-white">Panel Admin</a>
                            @endif
                            <div class="h-px bg-white/5 my-2"></div>
                            <div class="flex items-center justify-between px-4 py-2">
                                <span class="text-sm font-medium text-zinc-400">Hai, {{ auth()->user()->name }}</span>
                                <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-red-500/10 hover:bg-red-500/20 text-red-400 text-sm font-semibold rounded-xl transition-all">Keluar</button>
                                </form>
                            </div>
                        @else
                            <div class="h-px bg-white/5 my-2"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <a href="/admin/login" class="py-3 text-center text-zinc-300 hover:text-white font-semibold rounded-xl border border-white/10 hover:bg-white/5">Masuk</a>
                                <a href="/admin/register" class="py-3 text-center bg-coffee-500 hover:bg-coffee-600 text-white font-semibold rounded-xl">Daftar</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="beranda" class="relative py-20 lg:py-32 overflow-hidden flex items-center justify-center" x-intersect:enter="activeSection = 'beranda'">
        <!-- Ambient background glow -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-coffee-500/15 rounded-full filter blur-3xl -z-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-coffee-500/10 border border-coffee-500/20 text-xs font-semibold text-coffee-400 uppercase tracking-widest">
                <span>☕</span> Premium Coffee Shop Experience
            </span>

            <h1 class="font-heading font-extrabold text-5xl sm:text-6xl md:text-7xl text-white tracking-tight leading-none max-w-4xl mx-auto">
                Cita Rasa Kopi Pilihan, <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-coffee-400 via-coffee-500 to-amber-500">Dipesan Langsung</span> dari Meja.
            </h1>

            <p class="text-base sm:text-lg text-zinc-400 max-w-2xl mx-auto leading-relaxed">
                Nikmati kemudahan memesan kopi favorit, hidangan lezat, dan cemilan renyah langsung dari meja Anda. Pindai QR Code meja Anda, pilih menu, dan pantau antrian secara real-time!
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="/pesan-meja" class="w-full sm:w-auto px-8 py-4 bg-coffee-500 hover:bg-coffee-600 active:scale-95 text-white font-bold text-sm uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-coffee-500/25 flex items-center justify-center gap-2">
                    <span>⚡</span> Pesan Sekarang
                </a>
                <a href="#menu" class="w-full sm:w-auto px-8 py-4 border border-white/10 hover:bg-white/5 active:scale-95 text-zinc-300 hover:text-white font-bold text-sm uppercase tracking-wider rounded-xl transition-all flex items-center justify-center gap-2">
                    Lihat Menu Catalog
                </a>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="py-16 border-t border-b border-white/5 bg-zinc-950/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass-card p-6 rounded-2xl flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-coffee-500/10 border border-coffee-500/20 flex items-center justify-center text-xl flex-shrink-0">📲</div>
                    <div>
                        <h4 class="font-heading font-bold text-white text-base">Pindai & Pesan</h4>
                        <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">Cukup scan QR code di meja Anda untuk mulai memilih menu tanpa perlu mengantri panjang di kasir.</p>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="glass-card p-6 rounded-2xl flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-coffee-500/10 border border-coffee-500/20 flex items-center justify-center text-xl flex-shrink-0">🔄</div>
                    <div>
                        <h4 class="font-heading font-bold text-white text-base">Lacak Antrian Real-Time</h4>
                        <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">Pantau secara langsung status pembuatan pesanan Anda hingga disajikan hangat oleh barista.</p>
                    </div>
                </div>
                <!-- Feature 3 -->
                <div class="glass-card p-6 rounded-2xl flex gap-4">
                    <div class="w-12 h-12 rounded-xl bg-coffee-500/10 border border-coffee-500/20 flex items-center justify-center text-xl flex-shrink-0">🏆</div>
                    <div>
                        <h4 class="font-heading font-bold text-white text-base">Rasa Kopi Premium</h4>
                        <p class="text-xs text-zinc-400 mt-1.5 leading-relaxed">Diracik dari biji kopi arabika & robusta pilihan Nusantara oleh barista profesional berpengalaman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Menu Section -->
    <section id="menu" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10" x-intersect:enter="activeSection = 'menu'">
        <div class="text-center space-y-2">
            <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white">Eksplorasi Menu Kami</h2>
            <p class="text-zinc-400 text-sm max-w-lg mx-auto">Kami menyajikan kopi dengan standard cita rasa tinggi, disandingkan dengan kudapan lezat.</p>
            <div class="relative flex items-center justify-center gap-2 overflow-x-auto pb-4 max-w-full mx-auto border-b border-white/5">
                <div class="flex">
                    <button 
                        @click="activeTab = 'all'"
                        class="px-4 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-wider whitespace-nowrap transition-all border"
                        :class="activeTab === 'all' ? 'bg-coffee-500 text-white border-coffee-500 shadow-lg shadow-coffee-500/10' : 'bg-white/5 text-zinc-400 border-transparent hover:text-white hover:bg-white/10'"
                    >
                        🌟 Semua Menu
                    </button>
                    @foreach ($categories as $kat)
                        <button 
                            @click="activeTab = 'kat-{{ $kat->id }}'"
                            class="px-4 py-2.5 rounded-xl font-semibold text-xs uppercase tracking-wider flex items-center gap-2 whitespace-nowrap transition-all border"
                            :class="activeTab === 'kat-{{ $kat->id }}' ? 'bg-coffee-500 text-white border-coffee-500 shadow-lg shadow-coffee-500/10' : 'bg-white/5 text-zinc-400 border-transparent hover:text-white hover:bg-white/10'"
                        >
                            <span>{{ $kat->ikon }}</span>
                            <span>{{ $kat->nama_kategori }}</span>
                        </button>
                    @endforeach
                </div>
                <div class="absolute inset-y-0 right-0 w-12 bg-gradient-to-l from-gray-900 to-transparent pointer-events-none"></div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($categories as $kat)
                @foreach ($kat->produk as $produk)
                    <div 
                        x-show="activeTab === 'all' || activeTab === 'kat-{{ $kat->id }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="glass-card p-5 rounded-3xl flex flex-col justify-between gap-4 h-full relative"
                    >
                        <!-- Image placeholder with Category Icon -->
                        <div class="w-full aspect-square rounded-2xl bg-zinc-900 border border-white/5 flex items-center justify-center relative overflow-hidden shadow-inner flex-shrink-0 group">
                            @if ($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @else
                                <img src="{{ 
                                    \Illuminate\Support\Str::contains($kat->nama_kategori, 'Kopi') && !\Illuminate\Support\Str::contains($kat->nama_kategori, 'Non')
                                        ? 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500&auto=format&fit=crop&q=80'
                                        : (\Illuminate\Support\Str::contains($kat->nama_kategori, 'Non')
                                            ? 'https://images.unsplash.com/photo-1536256263959-770b48d82b0a?w=500&auto=format&fit=crop&q=80'
                                            : (\Illuminate\Support\Str::contains($kat->nama_kategori, 'Cemilan')
                                                ? 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=500&auto=format&fit=crop&q=80'
                                                : 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=500&auto=format&fit=crop&q=80'))
                                }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
                            @endif
                            <!-- Small emoji badge in corner of image -->
                            <div class="absolute bottom-2 right-2 w-8 h-8 rounded-full bg-[#0f0a07]/80 backdrop-blur border border-white/10 flex items-center justify-center text-sm shadow">
                                {{ $kat->ikon }}
                            </div>
                        </div>

                        <!-- Product details -->
                        <div class="flex-grow flex flex-col justify-between">
                            <div>
                                <h4 class="font-heading font-bold text-white text-base leading-snug line-clamp-1">{{ $produk->nama_produk }}</h4>
                                <p class="text-xs text-zinc-400 line-clamp-2 mt-1.5 leading-relaxed">{{ $produk->deskripsi }}</p>
                            </div>
                            
                            <div class="flex items-center justify-between mt-4">
                                <span class="font-heading font-extrabold text-base text-coffee-400">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </span>
                                <a href="/pesan-meja?meja_id=" class="px-3.5 py-1.5 bg-coffee-500/10 hover:bg-coffee-500 text-coffee-400 hover:text-white font-bold text-[10px] uppercase tracking-wider rounded-lg transition-all border border-coffee-500/20">
                                    Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>
    </section>

    <!-- Interactive Cafe Seating Map Preview Section -->
    <section id="denah" class="py-20 bg-zinc-950/20 border-t border-b border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-2">
                <h2 class="font-heading font-extrabold text-3xl sm:text-4xl text-white">Status Meja Cafe</h2>
                <p class="text-zinc-400 text-sm max-w-lg mx-auto">Lihat ketersediaan meja cafe secara langsung sebelum memesan.</p>
            </div>

            <!-- Mini Seating Layout -->
            <div class="glass p-8 rounded-3xl max-w-4xl mx-auto border border-white/5 shadow-2xl space-y-6">
                <div class="grid grid-cols-3 gap-4 max-w-lg mx-auto py-4">
                    @foreach ($tables as $meja)
                        <div class="glass-card p-4 rounded-xl flex flex-col items-center justify-between gap-3 relative" style="grid-column-start: {{ $meja->posisi_x }}; grid-row-start: {{ $meja->posisi_y }};">
                            <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Meja</span>
                            
                            <h3 class="font-heading font-extrabold text-2xl text-white">{{ $meja->nomor_meja }}</h3>
                            
                            @if ($meja->status_meja === 'kosong')
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold tracking-wider bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    🟢 KOSONG
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold tracking-wider bg-red-500/10 text-red-400 border border-red-500/20">
                                    🔴 TERISI
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-6 pt-4 text-xs text-zinc-400 border-t border-white/5">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block border border-emerald-500/30"></span>
                        <span>Hijau = Meja Kosong (Siap Ditempati)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-500 inline-block border border-red-500/30"></span>
                        <span>Merah = Meja Terisi (Sedang Digunakan)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="glass border-t border-white/5 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-3xl">☕</span>
                        <span class="font-heading font-extrabold text-xl tracking-tight text-white">KASIR KOPI</span>
                    </div>
                    <p class="text-sm text-zinc-400 max-w-sm mb-6 leading-relaxed">
                        Sistem informasi pemesanan & kasir cafe terintegrasi. Membawa kemudahan order langsung dari meja pelanggan.
                    </p>
                </div>
                <div>
                    <h4 class="font-heading font-semibold text-white mb-4 text-sm uppercase tracking-wider">Navigasi</h4>
                    <ul class="flex flex-col gap-2.5 text-sm text-zinc-400">
                        <li><a href="#beranda" class="hover:text-coffee-400 transition-colors">Beranda</a></li>
                        <li><a href="#menu" class="hover:text-coffee-400 transition-colors">Menu</a></li>
                        <li><a href="#denah" class="hover:text-coffee-400 transition-colors">Denah Cafe</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading font-semibold text-white mb-4 text-sm uppercase tracking-wider">Jam Operasional</h4>
                    <ul class="flex flex-col gap-2 text-sm text-zinc-400">
                        <li>Senin - Jumat: 09:00 - 22:00</li>
                        <li>Sabtu - Minggu: 08:00 - 23:00</li>
                    </ul>
                </div>
            </div>
            <div class="h-px bg-white/5 my-8"></div>
            <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-500 gap-4">
                <span>&copy; {{ date('Y') }} KASIR KOPI. Hak Cipta Dilindungi.</span>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-zinc-400 transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-zinc-400 transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Alpine.js (CDN) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
