<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Kasir Kopi - Coffee Shop Order System' }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Vite / Compiled app.css + CDN for fallback) -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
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
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0f0a07; /* Dark coffee bean background */
            background-image: 
                radial-gradient(at 0% 0%, hsla(24,100%,10%,0.2) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(24,100%,10%,0.15) 0px, transparent 50%);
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
            border: 1px solid rgba(209, 106, 58, 0.2);
            box-shadow: 0 10px 30px -10px rgba(209, 106, 58, 0.1);
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f0a07;
        }
        ::-webkit-scrollbar-thumb {
            background: #2b1f18;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #d16a3a;
        }
    </style>

    @livewireStyles
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-coffee-500 selection:text-white">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-40 w-full glass border-b border-white/5 transition-all duration-300">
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

                <!-- Navigation Desktop -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="/" class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->is('/') ? 'text-white bg-white/5' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">Beranda</a>
                    <a href="/pesan-meja" class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->is('pesan-meja') ? 'text-white bg-white/5' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">Pesan Menu</a>
                    @auth
                        <a href="/pesanan-saya" class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 {{ request()->is('pesanan-saya') ? 'text-white bg-white/5' : 'text-zinc-400 hover:text-white hover:bg-white/5' }}">Pesanan Saya</a>
                    @endauth
                </nav>

                <!-- Action Buttons / Auth -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <!-- Role-based Admin Dashboard link -->
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'kasir']))
                            <a href="/admin" class="px-4 py-2 bg-zinc-800 text-zinc-200 hover:text-white hover:bg-zinc-700 rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200 border border-white/5">
                                Panel Admin
                            </a>
                        @endif

                        <div class="flex items-center gap-3 bg-white/5 pl-3 pr-1 py-1 rounded-full border border-white/5">
                            <span class="text-xs font-medium text-zinc-300">Hai, {{ explode(' ', auth()->user()->name)[0] }}</span>
                            <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="p-1.5 hover:bg-red-500/20 text-zinc-400 hover:text-red-400 rounded-full transition-all duration-200" title="Keluar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="/admin/login" class="text-sm font-semibold text-zinc-300 hover:text-white transition-colors">Masuk</a>
                        <a href="/admin/register" class="px-5 py-2.5 bg-coffee-500 hover:bg-coffee-600 active:scale-95 text-white text-sm font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-coffee-500/20">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden items-center" x-data="{ open: false }">
                    <button @click="open = !open" class="p-2 rounded-lg hover:bg-white/5 text-zinc-400 hover:text-white focus:outline-none transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    
                    <!-- Mobile Dropdown -->
                    <div x-show="open" @click.away="open = false" x-transition class="absolute top-20 right-4 left-4 glass rounded-2xl p-4 border border-white/10 shadow-2xl flex flex-col gap-2">
                        <a href="/" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Beranda</a>
                        <a href="/pesan-meja" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Pesan Menu</a>
                        @auth
                            <a href="/pesanan-saya" class="px-4 py-3 rounded-xl hover:bg-white/5 text-base font-medium text-zinc-300 hover:text-white transition-colors">Pesanan Saya</a>
                            
                            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'kasir']))
                                <a href="/admin" class="px-4 py-3 rounded-xl bg-zinc-800 text-base font-medium text-zinc-200 hover:text-white transition-colors">Panel Admin</a>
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
                                <a href="/admin/login" class="py-3 text-center text-zinc-300 hover:text-white font-semibold rounded-xl border border-white/10 hover:bg-white/5 transition-all">Masuk</a>
                                <a href="/admin/register" class="py-3 text-center bg-coffee-500 hover:bg-coffee-600 text-white font-semibold rounded-xl transition-all">Daftar</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="glass border-t border-white/5 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-3xl">☕</span>
                        <span class="font-heading font-extrabold text-xl tracking-tight text-white">KASIR KOPI</span>
                    </div>
                    <p class="text-sm text-zinc-400 max-w-sm mb-6 leading-relaxed">
                        Nikmati pengalaman memesan kopi premium langsung dari meja Anda dengan sistem antrian digital real-time kami.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-coffee-500 hover:text-white flex items-center justify-center text-zinc-400 transition-all duration-300"><span class="text-sm font-semibold">f</span></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-coffee-500 hover:text-white flex items-center justify-center text-zinc-400 transition-all duration-300"><span class="text-sm font-semibold">ig</span></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 hover:bg-coffee-500 hover:text-white flex items-center justify-center text-zinc-400 transition-all duration-300"><span class="text-sm font-semibold">in</span></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-heading font-semibold text-white mb-4 text-sm uppercase tracking-wider">Navigasi</h4>
                    <ul class="flex flex-col gap-2.5 text-sm text-zinc-400">
                        <li><a href="/" class="hover:text-coffee-400 transition-colors">Beranda</a></li>
                        <li><a href="/pesan-meja" class="hover:text-coffee-400 transition-colors">Pesan Menu</a></li>
                        @auth
                            <li><a href="/pesanan-saya" class="hover:text-coffee-400 transition-colors">Pesanan Saya</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading font-semibold text-white mb-4 text-sm uppercase tracking-wider">Jam Buka</h4>
                    <ul class="flex flex-col gap-2 text-sm text-zinc-400">
                        <li>Senin - Jumat: 09:00 - 22:00</li>
                        <li>Sabtu - Minggu: 08:00 - 23:00</li>
                        <li class="text-coffee-400 mt-2 font-medium">✨ Selalu Melayani Sepenuh Hati</li>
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

    <!-- Toast Notifications Toast System -->
    <div 
        x-data="{ 
            toasts: [],
            add(e) {
                let id = Date.now();
                this.toasts.push({
                    id: id,
                    type: e.detail[0]?.type || 'success',
                    message: e.detail[0]?.message || ''
                });
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 4000);
            }
        }"
        @notify.window="add"
        class="fixed bottom-5 right-5 z-50 flex flex-col gap-3 max-w-sm w-full"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="glass p-4 rounded-xl shadow-2xl flex items-start gap-3 border"
                :class="{
                    'border-green-500/20': toast.type === 'success',
                    'border-red-500/20': toast.type === 'error',
                    'border-blue-500/20': toast.type === 'info',
                    'border-yellow-500/20': toast.type === 'warning'
                }"
            >
                <div class="text-lg">
                    <template x-if="toast.type === 'success'"><span>✅</span></template>
                    <template x-if="toast.type === 'error'"><span>❌</span></template>
                    <template x-if="toast.type === 'info'"><span>ℹ️</span></template>
                    <template x-if="toast.type === 'warning'"><span>⚠️</span></template>
                </div>
                <div class="flex-grow">
                    <p class="text-xs font-semibold text-white capitalize" x-text="toast.type"></p>
                    <p class="text-xs text-zinc-300 mt-0.5" x-text="toast.message"></p>
                </div>
                <button @click="toasts = toasts.filter(t => t.id !== toast.id)" class="text-zinc-500 hover:text-white">
                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        </template>
    </div>

    @livewireScripts
    
    <!-- Alpine.js Init support if vite is not used -->
    @if (!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot')))
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif
</body>
</html>
