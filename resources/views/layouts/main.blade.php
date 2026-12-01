<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FIXORA - Your Home, Our Care')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind / Vite Assets -->
    <script>
        if (localStorage.getItem('fixora-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased bg-[#F5F5F7] text-[#1D1D1F]">

    <!-- Apple-style Frosted Top Navigation -->
    <nav class="sticky top-0 z-50 apple-bar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-xl bg-[#1D1D1F] flex items-center justify-center text-white transition-transform duration-200 group-hover:scale-105">
                        <i data-lucide="wrench" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <span class="text-lg font-bold tracking-tight text-[#1D1D1F]">FIXORA</span>
                        <p class="text-[10px] font-medium text-[#6E6E73] -mt-1">Your Home, Our Care</p>
                    </div>
                </a>

                <!-- Desktop Nav Links (iOS Liquid Glass Bubble Pill) -->
                <div id="lgNavPill" class="hidden md:flex items-center relative p-1 rounded-full lg-nav-pill text-[13px] font-medium">
                    <span id="lgNavBubble" class="lg-nav-bubble" aria-hidden="true"></span>
                    <a href="{{ route('home') }}" class="lg-nav-item {{ request()->routeIs('home') ? 'is-active' : '' }}" @if(request()->routeIs('home')) data-active="true" @endif>Beranda</a>
                    <a href="{{ route('services.index') }}" class="lg-nav-item {{ request()->routeIs('services.*') ? 'is-active' : '' }}" @if(request()->routeIs('services.*')) data-active="true" @endif>Layanan</a>
                    <a href="{{ route('home') }}#kategori" class="lg-nav-item">Kategori</a>
                    <a href="{{ route('home') }}#keunggulan" class="lg-nav-item">Keunggulan</a>
                    <a href="{{ route('home') }}#testimoni" class="lg-nav-item">Ulasan</a>
                </div>

                <!-- Right Action / User Area -->
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="toggleFixoraTheme()" title="Atur Kontras (Dark / Light)"
                        class="apple-btn-secondary px-3 py-1.5 rounded-full text-xs">
                        <i data-lucide="moon" data-theme-icon="moon" class="w-3.5 h-3.5"></i>
                        <i data-lucide="sun" data-theme-icon="sun" class="w-3.5 h-3.5 hidden text-amber-400"></i>
                        <span data-theme-label class="hidden sm:inline">Dark</span>
                    </button>
                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.booking.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#0077ED] text-white text-xs font-semibold transition-colors">
                                <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                Pesan Layanan
                            </a>
                            <div class="relative" id="userMenuWrapper">
                                <button type="button" onclick="toggleUserMenu()" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-[#E8E8ED]/80 hover:bg-[#E8E8ED] text-xs font-semibold text-[#1D1D1F] transition-colors">
                                    <div class="w-7 h-7 rounded-full bg-[#1D1D1F] text-white flex items-center justify-center font-semibold text-[11px]">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <span class="max-w-[96px] truncate hidden sm:inline">{{ auth()->user()->name }}</span>
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-[#6E6E73]"></i>
                                </button>
                                <div id="userDropdown" class="absolute right-0 mt-2 w-56 rounded-2xl bg-white/80 backdrop-blur-2xl shadow-[0_20px_50px_rgba(0,0,0,0.12)] border border-white/75 py-2 hidden z-50">
                                    <div class="px-4 py-2.5 border-b border-black/[0.06]">
                                        <p class="text-[11px] text-[#86868B]">Masuk sebagai</p>
                                        <p class="text-xs font-semibold text-[#1D1D1F] truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#6E6E73]"></i>
                                        Dashboard Saya
                                    </a>
                                    <a href="{{ route('customer.booking.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]">
                                        <i data-lucide="calendar-check" class="w-4 h-4 text-[#6E6E73]"></i>
                                        Riwayat Booking
                                    </a>
                                    <a href="{{ route('customer.address.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#1D1D1F] hover:bg-[#F5F5F7]">
                                        <i data-lucide="map-pin" class="w-4 h-4 text-[#6E6E73]"></i>
                                        Buku Alamat
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="pt-1 mt-1 border-t border-black/[0.06]">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-[#D70015] hover:bg-[#FFEBEA] text-left">
                                            <i data-lucide="log-out" class="w-4 h-4"></i>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#1D1D1F] hover:bg-[#333336] text-white text-xs font-semibold transition-colors">
                                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                                Panel Admin
                            </a>
                        @elseif(auth()->user()->isTeknisi())
                            <a href="{{ route('teknisi.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#0077ED] text-white text-xs font-semibold transition-colors">
                                <i data-lucide="briefcase" class="w-3.5 h-3.5"></i>
                                Portal Teknisi
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-semibold text-[#1D1D1F] hover:text-[#0071E3] px-3 py-2 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-[#0071E3] hover:bg-[#0077ED] text-white text-xs font-semibold transition-colors">
                            Daftar
                        </a>
                    @endauth

                    <!-- Mobile Menu Toggle -->
                    <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Nav Drawer -->
            <div id="mobileMenu" class="hidden md:hidden pb-4 pt-2 border-t border-black/[0.06] space-y-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">Beranda</a>
                <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">Katalog Layanan</a>
                <a href="{{ route('home') }}#kategori" class="block px-3 py-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">Kategori</a>
                <a href="{{ route('home') }}#keunggulan" class="block px-3 py-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">Keunggulan</a>
                <a href="{{ route('home') }}#testimoni" class="block px-3 py-2 rounded-xl text-[#1D1D1F] hover:bg-black/5">Ulasan</a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.booking.create') }}" class="block px-3 py-2 rounded-xl bg-[#0071E3] text-white text-center font-semibold mt-2">Pesan Layanan</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Alert Container -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#E8F8EC] border border-[#248A3D]/20 text-[#1D8A34] text-xs sm:text-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 shrink-0"></i>
                <div class="font-medium">{{ session('success') }}</div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#FFEBEA] border border-[#D70015]/20 text-[#D70015] text-xs sm:text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
                <div class="font-medium">{{ session('error') }}</div>
            </div>
        </div>
    @endif
    @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#E8F2FF] border border-[#0071E3]/20 text-[#0071E3] text-xs sm:text-sm">
                <i data-lucide="info" class="w-5 h-5 shrink-0"></i>
                <div class="font-medium">{{ session('info') }}</div>
            </div>
        </div>
    @endif
    @if(session('warning'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-[#FFF4E5] border border-[#C93400]/20 text-[#B26800] text-xs sm:text-sm">
                <i data-lucide="alert-triangle" class="w-5 h-5 shrink-0"></i>
                <div class="font-medium">{{ session('warning') }}</div>
            </div>
        </div>
    @endif

    <!-- Main Body Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Apple Minimalist Footer -->
    <footer class="bg-[#FFFFFF] text-[#6E6E73] pt-14 pb-10 mt-16 border-t border-black/[0.08]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-black/[0.06]">
                <!-- Brand Info -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-2.5 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-[#1D1D1F] flex items-center justify-center text-white">
                            <i data-lucide="wrench" class="w-4 h-4"></i>
                        </div>
                        <span class="text-lg font-bold tracking-tight text-[#1D1D1F]">FIXORA</span>
                    </div>
                    <p class="text-xs text-[#6E6E73] mb-5 leading-relaxed">
                        Platform pemesanan jasa perawatan dan perbaikan rumah secara online. Praktis, transparan, dan terpercaya.
                    </p>
                </div>

                <!-- 7 Kategori Quick Link -->
                <div>
                    <h4 class="text-[#1D1D1F] font-semibold text-xs uppercase tracking-wider mb-3">Kategori Layanan</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('services.index', ['kategori' => 'cleaning-service']) }}" class="hover:text-[#0071E3] transition-colors">Cleaning Service</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-ac']) }}" class="hover:text-[#0071E3] transition-colors">Servis AC</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-listrik']) }}" class="hover:text-[#0071E3] transition-colors">Servis Listrik</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-pipa-air']) }}" class="hover:text-[#0071E3] transition-colors">Servis Pipa & Air</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perbaikan-rumah']) }}" class="hover:text-[#0071E3] transition-colors">Perbaikan Rumah</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perakitan-pemasangan']) }}" class="hover:text-[#0071E3] transition-colors">Perakitan & Pemasangan</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perawatan-taman']) }}" class="hover:text-[#0071E3] transition-colors">Perawatan Taman</a></li>
                    </ul>
                </div>

                <!-- Tautan Cepat -->
                <div>
                    <h4 class="text-[#1D1D1F] font-semibold text-xs uppercase tracking-wider mb-3">Tautan Cepat</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="{{ route('home') }}" class="hover:text-[#0071E3] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#0071E3] transition-colors">Katalog Semua Jasa</a></li>
                        <li><a href="{{ route('customer.booking.create') }}" class="hover:text-[#0071E3] transition-colors">Form Pemesanan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#0071E3] transition-colors">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#0071E3] transition-colors">Daftar Pelanggan</a></li>
                    </ul>
                </div>

                <!-- Kontak & Info Project -->
                <div>
                    <h4 class="text-[#1D1D1F] font-semibold text-xs uppercase tracking-wider mb-3">Kontak Layanan</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#1D1D1F] shrink-0 mt-0.5"></i>
                            <span>Kota Batam, Kepulauan Riau, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-[#1D1D1F] shrink-0"></i>
                            <span>(0778) 456-7890 / 0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-[#1D1D1F] shrink-0"></i>
                            <span>care@fixora.com</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="clock" class="w-4 h-4 text-[#1D1D1F] shrink-0"></i>
                            <span>Senin - Minggu: 08:00 - 20:00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col md:flex-row items-center justify-between text-[11px] text-[#86868B] gap-3">
                <p>Copyright &copy; {{ date('Y') }} FIXORA &mdash; Your Home, Our Care.</p>
                <div class="flex items-center gap-4">
                    <span>Laravel 12</span>
                    <span>&bull;</span>
                    <span>MySQL</span>
                    <span>&bull;</span>
                    <span>Apple HIG Minimalist Design</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function toggleUserMenu() {
            const dd = document.getElementById('userDropdown');
            if (dd) dd.classList.toggle('hidden');
        }

        function toggleMobileMenu() {
            const mm = document.getElementById('mobileMenu');
            if (mm) mm.classList.toggle('hidden');
        }

        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('userMenuWrapper');
            const dd = document.getElementById('userDropdown');
            if (wrapper && dd && !wrapper.contains(e.target)) {
                dd.classList.add('hidden');
            }
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
