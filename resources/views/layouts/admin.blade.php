<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - FIXORA')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('fixora-theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { font-family: -apple-system, BlinkMacSystemFont, 'Inter', sans-serif; }
        body {
            background-color: #F2F2F7;
            background-image:
                radial-gradient(at 15% 10%, rgba(255, 255, 255, 0.95) 0px, transparent 52%),
                radial-gradient(at 85% 90%, rgba(220, 224, 232, 0.55) 0px, transparent 55%);
            background-attachment: fixed;
        }
        .sidebar {
            width: 240px;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border-right: 1px solid rgba(0,0,0,0.07);
            box-shadow: inset -1px 0 0 rgba(255,255,255,0.8);
        }
        .nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 14px; border-radius: 12px; font-size: 14px; font-weight: 500; color: #3A3A3C; transition: all .15s; cursor:pointer; margin-bottom:2px; }
        .nav-item:hover { background: rgba(255,255,255,0.75); color: #1D1D1F; box-shadow: inset 0 1px 0 rgba(255,255,255,0.9); }
        .nav-item.active { background: #1D1D1F; color: #fff; box-shadow: inset 0 1px 0 rgba(255,255,255,0.22), 0 4px 12px rgba(0,0,0,0.12); }
        .nav-item.active i { color: #fff !important; }
        .nav-item i { width: 17px; height: 17px; color: #8E8E93; flex-shrink: 0; }
        .nav-section { font-size: 11px; font-weight: 700; color: #8E8E93; letter-spacing: .06em; text-transform: uppercase; padding: 20px 14px 6px; }
        .topbar {
            height: 56px;
            background: rgba(255,255,255,0.68);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border-bottom: 1px solid rgba(0,0,0,0.07);
            box-shadow: inset 0 -1px 0 rgba(255,255,255,0.7);
            position: sticky; top:0; z-index:40;
        }
        .stat-card {
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.75);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.92), 0 8px 28px rgba(0,0,0,0.045), 0 1px 3px rgba(0,0,0,0.03);
            padding: 20px;
        }
        .badge { display:inline-flex; align-items:center; padding: 3px 10px; border-radius:20px; font-size:11px; font-weight:600; box-shadow: inset 0 1px 0 rgba(255,255,255,0.65); }
        .badge-green { background: rgba(236, 253, 245, 0.88); color: #15803D; }
        .badge-blue { background: rgba(239, 246, 255, 0.88); color: #1D4ED8; }
        .badge-amber { background: rgba(255, 251, 235, 0.88); color: #B45309; }
        .badge-red { background: rgba(254, 242, 242, 0.88); color: #B91C1C; }
        .badge-purple { background: rgba(245, 243, 255, 0.88); color: #6D28D9; }
        .badge-teal { background: rgba(240, 253, 250, 0.88); color: #0F766E; }
        .badge-gray { background: rgba(243, 244, 246, 0.88); color: #4B5563; }
        .apple-table th { background: rgba(250,250,252,0.72); font-size: 11px; font-weight: 700; color: #8E8E93; text-transform: uppercase; letter-spacing: .05em; padding: 10px 16px; border-bottom: 1px solid rgba(0,0,0,0.06); }
        .apple-table td { padding: 13px 16px; border-bottom: 1px solid rgba(0,0,0,0.04); font-size: 13.5px; vertical-align: middle; }
        .apple-table tr:last-child td { border-bottom: none; }
        .apple-table tr:hover td { background: rgba(255,255,255,0.55); }
        .apple-btn { position:relative; overflow:hidden; display:inline-flex; align-items:center; gap:7px; padding: 8px 18px; border-radius:999px; font-size:13px; font-weight:600; transition: transform .22s cubic-bezier(.22,1,.36,1), box-shadow .22s ease, background .22s ease; cursor:pointer; }
        .apple-btn::before { content:""; position:absolute; inset:0; pointer-events:none; opacity:0; transition:opacity .22s ease; background: radial-gradient(110px circle at var(--lg-x, 50%) var(--lg-y, 50%), rgba(255,255,255,0.45), transparent 72%); }
        .apple-btn:hover::before { opacity:1; }
        .apple-btn:hover { transform: translateY(-1px) scale(1.015); }
        .apple-btn:active { transform: scale(0.96); }
        .apple-btn-dark { background: #1D1D1F; color: #fff; box-shadow: inset 0 1px 0 rgba(255,255,255,0.22), 0 4px 12px rgba(0,0,0,0.12); }
        .apple-btn-dark:hover { background: #3A3A3C; }
        .apple-btn-secondary { background: rgba(255,255,255,0.72); backdrop-filter: blur(12px); color: #1D1D1F; border: 1px solid rgba(0,0,0,0.08); box-shadow: inset 0 1px 0 rgba(255,255,255,0.9); }
        .apple-btn-secondary:hover { background: rgba(255,255,255,0.95); }
        .apple-btn-blue { background: #0071E3; color: #fff; box-shadow: inset 0 1px 0 rgba(255,255,255,0.28), 0 4px 12px rgba(0,113,227,0.22); }
        .apple-btn-blue:hover { background: #0077ED; }
        .apple-input { width:100%; border: 1px solid rgba(0,0,0,0.1); border-radius: 11px; padding: 9px 13px; font-size: 13.5px; outline:none; background: rgba(255,255,255,0.75); color: #1D1D1F; box-shadow: inset 0 1px 0 rgba(255,255,255,0.85); transition: border-color .15s, box-shadow .15s, background .15s; }
        .apple-input:focus { background: #fff; border-color: #0071E3; box-shadow: 0 0 0 3px rgba(0,113,227,.12); }
        .apple-input::placeholder { color: #AEAEB2; }
        .apple-card {
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.75);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.92), 0 8px 28px rgba(0,0,0,0.045), 0 1px 3px rgba(0,0,0,0.03);
            overflow: hidden;
        }
        .mobile-nav-open { overflow: hidden; }
        html.dark .sidebar { background: rgba(20,20,22,0.78) !important; border-right-color: rgba(255,255,255,0.1) !important; box-shadow: inset -1px 0 0 rgba(255,255,255,0.06); }
        html.dark .topbar { background: rgba(20,20,22,0.74) !important; border-bottom-color: rgba(255,255,255,0.1) !important; }
        html.dark .stat-card, html.dark .apple-card { background: rgba(28,28,30,0.72) !important; border-color: rgba(255,255,255,0.12) !important; box-shadow: inset 0 1px 0 rgba(255,255,255,0.14), 0 10px 32px rgba(0,0,0,0.35) !important; }
        html.dark .nav-item { color: #D1D1D6; }
        html.dark .nav-item:hover { background: rgba(255,255,255,0.08); color: #fff; box-shadow: none; }
        html.dark .nav-item.active { background: #F5F5F7; color: #1D1D1F; }
        html.dark .nav-item.active i { color: #1D1D1F !important; }
        html.dark .apple-table th { background: rgba(38,38,42,0.72); color: #98989D; border-bottom-color: rgba(255,255,255,0.08); }
        html.dark .apple-table td { border-bottom-color: rgba(255,255,255,0.06); color: #F5F5F7; }
        html.dark .apple-table tr:hover td { background: rgba(255,255,255,0.04); }
    </style>
    @stack('styles')
</head>
<body class="h-full flex" x-data="{ sidebarOpen: false }">

    <!-- Mobile Overlay -->
    <div class="fixed inset-0 bg-black/40 z-30 lg:hidden" x-show="sidebarOpen" @click="sidebarOpen=false" x-transition:enter="transition-opacity duration-200" x-transition:leave="transition-opacity duration-200" style="display:none;"></div>

    <!-- Sidebar -->
    <aside class="sidebar fixed lg:static inset-y-0 left-0 z-40 flex flex-col h-screen overflow-y-auto transition-transform duration-300"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

        <!-- Logo -->
        <div class="px-5 py-5 border-b border-black/5 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-[#1D1D1F] flex items-center justify-center">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="font-black text-sm text-[#1D1D1F] tracking-tight">FIXORA</div>
                    <div class="text-[10px] text-[#8E8E93] font-medium">Admin Dashboard</div>
                </div>
            </div>
        </div>

        <!-- Nav -->
        <nav class="flex-1 px-3 py-4">
            <div class="nav-section">Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i><span>Dashboard</span>
            </a>
            <a href="{{ route('admin.booking.index') }}" class="nav-item {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
                <i data-lucide="clipboard-list"></i><span>Pesanan</span>
                @php $pendingCount = \App\Models\Booking::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto text-[10px] font-bold bg-[#FF3B30] text-white rounded-full px-1.5 py-0.5 min-w-[18px] text-center">{{ $pendingCount }}</span>
                @endif
            </a>

            <div class="nav-section">Kelola</div>
            <a href="{{ route('admin.layanan.index') }}" class="nav-item {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                <i data-lucide="wrench"></i><span>Layanan</span>
            </a>
            <a href="{{ route('admin.kategori.index') }}" class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i data-lucide="tag"></i><span>Kategori</span>
            </a>
            <a href="{{ route('admin.teknisi.index') }}" class="nav-item {{ request()->routeIs('admin.teknisi.*') ? 'active' : '' }}">
                <i data-lucide="users"></i><span>Teknisi</span>
            </a>
            <a href="{{ route('admin.pelanggan.index') }}" class="nav-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <i data-lucide="user-check"></i><span>Pelanggan</span>
            </a>

            <div class="nav-section">Laporan</div>
            <a href="{{ route('admin.laporan.index') }}" class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i data-lucide="bar-chart-2"></i><span>Laporan</span>
            </a>
        </nav>

        <!-- User -->
        <div class="border-t border-black/5 p-3 flex-shrink-0">
            <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#F5F5F7] transition group">
                <div class="w-8 h-8 rounded-full bg-[#1D1D1F] flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-xs text-[#1D1D1F] truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-[#8E8E93]">Administrator</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[#8E8E93] hover:text-[#FF3B30] transition" title="Logout">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 flex flex-col min-h-screen overflow-auto lg:ml-0">

        <!-- Topbar -->
        <header class="topbar flex items-center px-4 lg:px-6 gap-4">
            <button class="lg:hidden p-1.5 rounded-lg hover:bg-[#F5F5F7]" @click="sidebarOpen=!sidebarOpen">
                <i data-lucide="menu" class="w-5 h-5 text-[#3A3A3C]"></i>
            </button>
            <div>
                <h1 class="font-semibold text-sm text-[#1D1D1F]">@yield('header_title', 'Dashboard')</h1>
            </div>
            <div class="ml-auto flex items-center gap-2">
                <button type="button" onclick="toggleFixoraTheme()" title="Atur Kontras (Dark / Light)" class="apple-btn apple-btn-secondary text-xs py-1.5 px-3">
                    <i data-lucide="moon" data-theme-icon="moon" class="w-3.5 h-3.5"></i>
                    <i data-lucide="sun" data-theme-icon="sun" class="w-3.5 h-3.5 hidden text-amber-400"></i>
                    <span data-theme-label class="hidden sm:inline">Dark</span>
                </button>
                <a href="{{ url('/') }}" target="_blank" class="apple-btn apple-btn-secondary text-xs py-1.5 px-3">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Lihat Website
                </a>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 lg:p-6">
            @if(session('success'))
                <div class="mb-4 flex items-center gap-3 bg-[#ECFDF5] border border-[#D1FAE5] text-[#15803D] rounded-2xl px-4 py-3 text-sm font-medium">
                    <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 flex items-center gap-3 bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] rounded-2xl px-4 py-3 text-sm font-medium">
                    <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
