<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Teknisi - FIXORA')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
        .topbar {
            background: rgba(255,255,255,0.68);
            backdrop-filter: blur(28px) saturate(190%);
            -webkit-backdrop-filter: blur(28px) saturate(190%);
            border-bottom: 1px solid rgba(0,0,0,0.07);
            box-shadow: inset 0 -1px 0 rgba(255,255,255,0.7);
            position: sticky; top:0; z-index:40;
        }
        .apple-card {
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.75);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.92), 0 8px 28px rgba(0,0,0,0.045), 0 1px 3px rgba(0,0,0,0.03);
            overflow: hidden;
        }
        .badge { display:inline-flex; align-items:center; padding: 3px 10px; border-radius:20px; font-size:11px; font-weight:600; box-shadow: inset 0 1px 0 rgba(255,255,255,0.65); }
        .badge-green { background: rgba(236, 253, 245, 0.88); color: #15803D; }
        .badge-blue { background: rgba(239, 246, 255, 0.88); color: #1D4ED8; }
        .badge-amber { background: rgba(255, 251, 235, 0.88); color: #B45309; }
        .badge-red { background: rgba(254, 242, 242, 0.88); color: #B91C1C; }
        .badge-purple { background: rgba(245, 243, 255, 0.88); color: #6D28D9; }
        .badge-teal { background: rgba(240, 253, 250, 0.88); color: #0F766E; }
        .badge-indigo { background: rgba(238, 242, 255, 0.88); color: #4338CA; }
        .apple-btn { position:relative; overflow:hidden; display:inline-flex; align-items:center; gap:7px; padding: 8px 18px; border-radius:999px; font-size:13px; font-weight:600; transition: transform .22s cubic-bezier(.22,1,.36,1), box-shadow .22s ease, background .22s ease; cursor:pointer; }
        .apple-btn::before { content:""; position:absolute; inset:0; pointer-events:none; opacity:0; transition:opacity .22s ease; background: radial-gradient(110px circle at var(--lg-x, 50%) var(--lg-y, 50%), rgba(255,255,255,0.45), transparent 72%); }
        .apple-btn:hover::before { opacity:1; }
        .apple-btn:hover { transform: translateY(-1px) scale(1.015); }
        .apple-btn:active { transform: scale(0.96); }
        .apple-btn-dark { background: #1D1D1F; color: #fff; box-shadow: inset 0 1px 0 rgba(255,255,255,0.22), 0 4px 12px rgba(0,0,0,0.12); }
        .apple-btn-dark:hover { background: #3A3A3C; }
        .apple-btn-secondary { background: rgba(255,255,255,0.72); backdrop-filter: blur(12px); color: #1D1D1F; border: 1px solid rgba(0,0,0,0.08); box-shadow: inset 0 1px 0 rgba(255,255,255,0.9); }
        .apple-btn-secondary:hover { background: rgba(255,255,255,0.95); }
        .apple-input { width:100%; border: 1px solid rgba(0,0,0,0.1); border-radius: 11px; padding: 9px 13px; font-size: 13.5px; outline:none; background: rgba(255,255,255,0.75); color: #1D1D1F; box-shadow: inset 0 1px 0 rgba(255,255,255,0.85); transition: border-color .15s, box-shadow .15s, background .15s; }
        .apple-input:focus { background: #fff; border-color: #0071E3; box-shadow: 0 0 0 3px rgba(0,113,227,.12); }
        html.dark .topbar { background: rgba(20,20,22,0.74) !important; border-bottom-color: rgba(255,255,255,0.1) !important; }
        html.dark .apple-card { background: rgba(28,28,30,0.72) !important; border-color: rgba(255,255,255,0.12) !important; box-shadow: inset 0 1px 0 rgba(255,255,255,0.14), 0 10px 32px rgba(0,0,0,0.35) !important; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Topbar -->
    <header class="topbar">
        <div class="max-w-4xl mx-auto px-4 h-14 flex items-center gap-4">
            <a href="{{ route('teknisi.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#1D1D1F] flex items-center justify-center">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span class="font-black text-sm text-[#1D1D1F] tracking-tight">FIXORA</span>
            </a>
            <span class="text-xs font-medium text-[#8E8E93] hidden sm:block">Portal Teknisi</span>

            <div class="ml-auto flex items-center gap-2">
                <button type="button" onclick="toggleFixoraTheme()" title="Atur Kontras (Dark / Light)" class="apple-btn apple-btn-secondary text-xs py-1.5 px-3">
                    <i data-lucide="moon" data-theme-icon="moon" class="w-3.5 h-3.5"></i>
                    <i data-lucide="sun" data-theme-icon="sun" class="w-3.5 h-3.5 hidden text-amber-400"></i>
                    <span data-theme-label class="hidden sm:inline">Dark</span>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-xs text-[#8E8E93]">
                    <div class="w-7 h-7 rounded-full bg-[#1D1D1F] text-white font-bold text-xs flex items-center justify-center">{{ substr(auth()->user()->name, 0, 1) }}</div>
                    <span class="font-medium text-[#1D1D1F]">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="apple-btn apple-btn-secondary text-xs py-1.5 px-3">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-5 flex items-center gap-3 bg-[#ECFDF5] border border-[#D1FAE5] text-[#15803D] rounded-2xl px-4 py-3 text-sm font-medium">
                <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-5 flex items-center gap-3 bg-[#FEF2F2] border border-[#FECACA] text-[#B91C1C] rounded-2xl px-4 py-3 text-sm font-medium">
                <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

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
