<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FIXORA - Your Home, Our Care')</title>

    <!-- Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind / Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --fixora-navy: #111B35;
            --fixora-blue: #4778D8;
            --fixora-teal: #20B8A6;
            --fixora-bg: #F3F6FC;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F6FC;
            color: #111B35;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Poppins', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px -5px rgba(17, 27, 53, 0.05);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(71, 120, 216, 0.08);
        }

        .hero-gradient {
            background: linear-gradient(135deg, #111B35 0%, #1A2E5A 50%, #111B35 100%);
        }

        .badge-status {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased text-slate-800">

    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 glass-nav transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                        <i data-lucide="wrench" class="w-6 h-6 text-[#20B8A6]"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-black tracking-tight text-[#111B35]">FIX<span class="text-[#20B8A6]">ORA</span></span>
                        <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-400 -mt-1">Your Home, Our Care</p>
                    </div>
                </a>

                <!-- Desktop Nav Links -->
                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-[#4778D8] transition-colors {{ request()->routeIs('home') ? 'text-[#4778D8] font-semibold' : '' }}">Beranda</a>
                    <a href="{{ route('services.index') }}" class="hover:text-[#4778D8] transition-colors {{ request()->routeIs('services.*') ? 'text-[#4778D8] font-semibold' : '' }}">Layanan Kami</a>
                    <a href="{{ route('home') }}#kategori" class="hover:text-[#4778D8] transition-colors">Kategori</a>
                    <a href="{{ route('home') }}#keunggulan" class="hover:text-[#4778D8] transition-colors">Keunggulan</a>
                    <a href="{{ route('home') }}#testimoni" class="hover:text-[#4778D8] transition-colors">Ulasan</a>
                </div>

                <!-- Right Action / User Area -->
                <div class="flex items-center gap-4">
                    @auth
                        @if(auth()->user()->isCustomer())
                            <a href="{{ route('customer.booking.create') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] text-white text-sm font-semibold shadow-md shadow-teal-500/10 hover:shadow-lg hover:shadow-teal-500/20 hover:opacity-95 transition-all">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                Pesan Layanan
                            </a>
                            <div class="relative group">
                                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2.5 pl-3 pr-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-sm font-semibold text-[#111B35] transition-all">
                                    <div class="w-8 h-8 rounded-full bg-[#4778D8] text-white flex items-center justify-center font-bold text-xs">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                    <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400"></i>
                                </a>
                                <div class="absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl border border-slate-100 py-2 hidden group-hover:block transition-all">
                                    <div class="px-4 py-2 border-b border-slate-100">
                                        <p class="text-xs text-slate-400">Masuk sebagai</p>
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-slate-400"></i>
                                        Dashboard Customer
                                    </a>
                                    <a href="{{ route('customer.booking.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="calendar-check" class="w-4 h-4 text-slate-400"></i>
                                        Riwayat Booking
                                    </a>
                                    <a href="{{ route('customer.address.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50">
                                        <i data-lucide="map-pin" class="w-4 h-4 text-slate-400"></i>
                                        Buku Alamat
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}" class="pt-1 border-t border-slate-100">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 text-left">
                                            <i data-lucide="log-out" class="w-4 h-4"></i>
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#111B35] text-white text-sm font-semibold shadow-md hover:bg-slate-800 transition-all">
                                <i data-lucide="shield-check" class="w-4 h-4 text-[#20B8A6]"></i>
                                Panel Admin
                            </a>
                        @elseif(auth()->user()->isTeknisi())
                            <a href="{{ route('teknisi.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#20B8A6] text-white text-sm font-semibold shadow-md hover:bg-[#169989] transition-all">
                                <i data-lucide="briefcase" class="w-4 h-4"></i>
                                Portal Teknisi
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-[#111B35] hover:text-[#4778D8] px-3 py-2 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#111B35] text-white text-sm font-semibold shadow-md hover:bg-slate-800 transition-all">
                            Daftar Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Alert Container -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <div class="font-medium">{{ session('success') }}</div>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <div class="font-medium">{{ session('error') }}</div>
            </div>
        </div>
    @endif
    @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0"></i>
                <div class="font-medium">{{ session('info') }}</div>
            </div>
        </div>
    @endif
    @if(session('warning'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                <div class="font-medium">{{ session('warning') }}</div>
            </div>
        </div>
    @endif

    <!-- Main Body Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#111B35] text-slate-300 pt-16 pb-12 mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
                <!-- Brand Info -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-[#20B8A6] flex items-center justify-center text-white">
                            <i data-lucide="wrench" class="w-5 h-5"></i>
                        </div>
                        <span class="text-2xl font-black tracking-tight text-white">FIX<span class="text-[#20B8A6]">ORA</span></span>
                    </div>
                    <p class="text-sm text-slate-400 mb-6 leading-relaxed">
                        Platform pemesanan jasa perawatan dan perbaikan rumah secara online. Solusi terpercaya dan transparan untuk kenyamanan hunian Anda.
                    </p>
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-[#4778D8] text-white transition-colors cursor-pointer"><i data-lucide="instagram" class="w-4 h-4"></i></span>
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-[#4778D8] text-white transition-colors cursor-pointer"><i data-lucide="facebook" class="w-4 h-4"></i></span>
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-[#4778D8] text-white transition-colors cursor-pointer"><i data-lucide="twitter" class="w-4 h-4"></i></span>
                    </div>
                </div>

                <!-- 7 Kategori Quick Link -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Kategori Layanan</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('services.index', ['kategori' => 'cleaning-service']) }}" class="hover:text-white transition-colors">Cleaning Service</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-ac']) }}" class="hover:text-white transition-colors">Servis AC</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-listrik']) }}" class="hover:text-white transition-colors">Servis Listrik</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'servis-pipa-air']) }}" class="hover:text-white transition-colors">Servis Pipa & Air</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perbaikan-rumah']) }}" class="hover:text-white transition-colors">Perbaikan Rumah</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perakitan-pemasangan']) }}" class="hover:text-white transition-colors">Perakitan & Pemasangan</a></li>
                        <li><a href="{{ route('services.index', ['kategori' => 'perawatan-taman']) }}" class="hover:text-white transition-colors">Perawatan Taman</a></li>
                    </ul>
                </div>

                <!-- Tautan Cepat -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition-colors">Katalog Semua Jasa</a></li>
                        <li><a href="{{ route('customer.booking.create') }}" class="hover:text-white transition-colors">Form Pemesanan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Daftar Pelanggan</a></li>
                    </ul>
                </div>

                <!-- Kontak & Info Project -->
                <div>
                    <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-4">Kontak Layanan</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-4 h-4 text-[#20B8A6] shrink-0 mt-1"></i>
                            <span>Kota Batam, Kepulauan Riau, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="phone" class="w-4 h-4 text-[#20B8A6] shrink-0"></i>
                            <span>(0778) 456-7890 / 0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="mail" class="w-4 h-4 text-[#20B8A6] shrink-0"></i>
                            <span>care@fixora.com</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i data-lucide="clock" class="w-4 h-4 text-[#20B8A6] shrink-0"></i>
                            <span>Senin - Minggu: 08:00 - 20:00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; {{ date('Y') }} FIXORA &mdash; Your Home, Our Care. Proyek UAS Web Development.</p>
                <div class="flex items-center gap-6">
                    <span class="hover:text-slate-400">Laravel Framework 12</span>
                    <span>&bull;</span>
                    <span class="hover:text-slate-400">MySQL Database</span>
                    <span>&bull;</span>
                    <span class="hover:text-slate-400">Modern Clean UI</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
