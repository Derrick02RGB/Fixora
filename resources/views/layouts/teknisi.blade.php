<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Teknisi - FIXORA')</title>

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
        .glass-header {
            background: rgba(17, 27, 53, 0.96);
            backdrop-filter: blur(12px);
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F3F6FC] flex flex-col antialiased">

    <!-- Top Header Teknisi -->
    <header class="glass-header text-white sticky top-0 z-40 border-b border-slate-700/50 shadow-md">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between">
            <a href="{{ route('teknisi.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#4778D8] to-[#20B8A6] flex items-center justify-center text-white shadow-sm">
                    <i data-lucide="hard-hat" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-white">FIX<span class="text-[#20B8A6]">ORA</span></span>
                    <span class="block text-[10px] uppercase font-bold tracking-wider text-[#20B8A6] -mt-1">Mitra Teknisi</span>
                </div>
            </a>

            <!-- Right Profile & Availability -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-sm font-bold text-white">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-slate-300">{{ auth()->user()->petugas?->status_ketersediaan === 'tersedia' ? '🟢 Siap Menerima Tugas' : '🟡 Sedang Sibuk' }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-all" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 flex-1 w-full">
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

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        FIXORA Mitra Teknisi &mdash; Your Home, Our Care.
    </footer>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
