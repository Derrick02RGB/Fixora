<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - FIXORA')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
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
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 10px 30px -5px rgba(17, 27, 53, 0.04);
        }
        .glass-stat {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 25px -4px rgba(17, 27, 53, 0.03);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F3F6FC] flex antialiased">

    <!-- Sidebar Putih Modern -->
    <aside class="w-64 bg-white border-r border-slate-200/80 flex flex-col shrink-0 min-h-screen fixed lg:static z-40 transition-transform duration-200 shadow-sm" id="adminSidebar">
        <!-- Brand -->
        <div class="h-20 flex items-center px-6 border-b border-slate-100 gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#111B35] to-[#4778D8] flex items-center justify-center text-white shadow-sm">
                <i data-lucide="wrench" class="w-5 h-5 text-[#20B8A6]"></i>
            </div>
            <div>
                <span class="text-xl font-black tracking-tight text-[#111B35]">FIX<span class="text-[#20B8A6]">ORA</span></span>
                <span class="block text-[10px] uppercase font-bold tracking-wider text-[#4778D8] -mt-1">Admin Panel</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="p-4 flex-1 flex flex-col gap-1.5 overflow-y-auto">
            <div class="px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.booking.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.booking.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <span class="flex items-center gap-3">
                    <i data-lucide="calendar-range" class="w-4 h-4"></i>
                    Kelola Booking
                </span>
                @php
                    $pendingCount = \App\Models\Booking::whereIn('status', ['pending', 'waiting_quote_approval'])->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="px-2 py-0.5 text-xs rounded-full {{ request()->routeIs('admin.booking.*') ? 'bg-white text-[#4778D8]' : 'bg-amber-100 text-amber-700 font-bold' }}">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <div class="px-3 pt-4 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Master Data Layanan</div>

            <a href="{{ route('admin.kategori.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.kategori.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="layers" class="w-4 h-4"></i>
                Kategori Layanan
            </a>

            <a href="{{ route('admin.layanan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.layanan.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="check-square" class="w-4 h-4"></i>
                Katalog Layanan
            </a>

            <a href="{{ route('admin.teknisi.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.teknisi.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="hard-hat" class="w-4 h-4"></i>
                Data Teknisi
            </a>

            <a href="{{ route('admin.pelanggan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.pelanggan.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                Data Pelanggan
            </a>

            <div class="px-3 pt-4 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Laporan & Cetak</div>

            <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.laporan.*') ? 'bg-[#4778D8] text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-50 hover:text-[#111B35]' }}">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                Laporan & Rekap
            </a>

            <div class="mt-auto pt-6 border-t border-slate-100 flex flex-col gap-2">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:bg-slate-50 hover:text-[#111B35]">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    Lihat Situs Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 text-left">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-slate-200/80 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-4">
                <button type="button" class="lg:hidden p-2 text-slate-500 hover:text-slate-800" onclick="document.getElementById('adminSidebar').classList.toggle('-translate-x-full')">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div>
                    <h2 class="text-lg font-bold text-[#111B35]">@yield('header_title', 'Dashboard Administrator')</h2>
                    <p class="text-xs text-slate-400">FIXORA Home Service Booking & Management System</p>
                </div>
            </div>

            <!-- Topbar right admin badge -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-sm font-bold text-[#111B35]">{{ auth()->user()->name }}</span>
                    <span class="text-[11px] font-semibold text-[#20B8A6] flex items-center gap-1 justify-end">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#20B8A6]"></span> Administrator
                    </span>
                </div>
                <div class="w-10 h-10 rounded-xl bg-[#111B35] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-6 sm:p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <div class="font-medium">{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                    <div class="font-medium">{{ session('error') }}</div>
                </div>
            @endif
            @if(session('warning'))
                <div class="mb-6 flex items-center gap-3 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0"></i>
                    <div class="font-medium">{{ session('warning') }}</div>
                </div>
            @endif
            @if(session('info'))
                <div class="mb-6 flex items-center gap-3 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                    <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0"></i>
                    <div class="font-medium">{{ session('info') }}</div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
