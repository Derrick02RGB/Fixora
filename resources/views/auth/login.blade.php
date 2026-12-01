<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - FIXORA | Your Home, Our Care</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F5F7] text-[#1D1D1F] flex items-center justify-center p-0 sm:p-6 lg:p-10 antialiased">

    <div class="w-full max-w-6xl min-h-[640px] bg-white sm:rounded-[28px] shadow-apple-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-black/[0.06]">
        
        <!-- Left Side: Apple Space-Black Editorial Panel -->
        <div class="lg:col-span-6 bg-[#1D1D1F] text-white p-8 sm:p-12 flex flex-col justify-between">
            <!-- Brand Logo -->
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white text-[#1D1D1F] flex items-center justify-center">
                        <i data-lucide="wrench" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <span class="text-2xl font-bold tracking-tight text-white">FIXORA</span>
                        <p class="text-[11px] font-medium text-[#86868B] -mt-0.5">Your Home, Our Care</p>
                    </div>
                </a>
            </div>

            <!-- Value Highlights -->
            <div class="my-8 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-white text-xs font-medium">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#30D158]"></i> Platform Home Service Terpadu
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white leading-[1.15]">
                    Perawatan rumah dirancang sederhana, rapi, dan tepercaya.
                </h1>
                <p class="text-[#A1A1A6] text-sm leading-relaxed">
                    Pesan teknisi servis AC, perbaikan pipa, instalasi listrik, pengecatan dinding hingga kebersihan rumah dalam satu platform terintegrasi.
                </p>

                <!-- 2 Minimalist Dark Spec Tiles -->
                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="p-4 rounded-2xl bg-white/[0.06] border border-white/10">
                        <div class="text-white font-bold text-base">7 Kategori</div>
                        <div class="text-xs text-[#A1A1A6] mt-0.5">30 pilihan layanan rumah</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/[0.06] border border-white/10">
                        <div class="text-white font-bold text-base">Multi-Layanan</div>
                        <div class="text-xs text-[#A1A1A6] mt-0.5">Gabung banyak jasa sekali pesan</div>
                    </div>
                </div>
            </div>

            <!-- Demo Accounts Card -->
            <div class="p-4 rounded-2xl bg-white/[0.06] border border-white/10">
                <div class="text-xs font-semibold text-white mb-2.5 flex items-center justify-between">
                    <span class="flex items-center gap-1.5"><i data-lucide="key-round" class="w-3.5 h-3.5 text-[#0A84FF]"></i> Akun Demo Pengujian</span>
                    <span class="text-[10px] text-[#A1A1A6]">Password: <strong class="text-white font-mono">password</strong></span>
                </div>
                
                <div class="space-y-2 text-[11px]">
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillLogin('admin@fixora.com', 'password')" class="p-2.5 rounded-xl bg-white/[0.08] hover:bg-white/15 text-left transition-colors border border-white/5">
                            <span class="block font-semibold text-white">Admin Utama</span>
                            <span class="text-[#A1A1A6] text-[10px]">admin@fixora.com</span>
                        </button>
                        <button type="button" onclick="fillLogin('customer@fixora.com', 'password')" class="p-2.5 rounded-xl bg-white/[0.08] hover:bg-white/15 text-left transition-colors border border-white/5">
                            <span class="block font-semibold text-white">Customer (Rina K.)</span>
                            <span class="text-[#A1A1A6] text-[10px]">customer@fixora.com</span>
                        </button>
                    </div>

                    <div class="pt-2 border-t border-white/10">
                        <span class="text-[10px] text-[#A1A1A6] font-medium block mb-1.5">Pilihan Mitra Teknisi:</span>
                        <div class="grid grid-cols-3 gap-1.5">
                            <button type="button" onclick="fillLogin('teknisi1@fixora.com', 'password')" class="p-2 rounded-xl bg-white/[0.08] hover:bg-white/15 text-left transition-colors border border-white/5" title="Budi Santoso - Spesialis AC & Listrik">
                                <span class="block font-semibold text-[#64D2FF]">Budi S.</span>
                                <span class="text-[#A1A1A6] text-[9px] block truncate">AC & Listrik</span>
                            </button>
                            <button type="button" onclick="fillLogin('teknisi2@fixora.com', 'password')" class="p-2 rounded-xl bg-white/[0.08] hover:bg-white/15 text-left transition-colors border border-white/5" title="Ahmad Rifai - Spesialis Pipa & Bangunan">
                                <span class="block font-semibold text-[#64D2FF]">Ahmad R.</span>
                                <span class="text-[#A1A1A6] text-[9px] block truncate">Pipa & Bangunan</span>
                            </button>
                            <button type="button" onclick="fillLogin('teknisi3@fixora.com', 'password')" class="p-2 rounded-xl bg-white/[0.08] hover:bg-white/15 text-left transition-colors border border-white/5" title="Dedi Pratama - Spesialis Cleaning & Taman">
                                <span class="block font-semibold text-[#64D2FF]">Dedi P.</span>
                                <span class="text-[#A1A1A6] text-[9px] block truncate">Cleaning & Taman</span>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-[10px] text-[#86868B] mt-2.5">Klik salah satu kartu di atas untuk mengisi form secara otomatis.</p>
            </div>
        </div>

        <!-- Right Side: Clean Apple Form -->
        <div class="lg:col-span-6 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-8">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1D1D1F]">Masuk ke FIXORA</h2>
                    <p class="text-sm text-[#6E6E73] mt-1">Gunakan email dan kata sandi akun Anda.</p>
                </div>

                @if (session('status'))
                    <div class="mb-4 font-medium text-xs text-[#1D8A34] p-3.5 rounded-2xl bg-[#E8F8EC]">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-[#D70015] mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-[#1D1D1F]">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-medium text-[#0071E3] hover:underline" href="{{ route('password.request') }}">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="text-xs text-[#D70015] mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center pt-1">
                        <input id="remember_me" type="checkbox" class="rounded border-[#D2D2D7] text-[#0071E3] focus:ring-[#0071E3]" name="remember">
                        <label for="remember_me" class="ml-2 text-xs text-[#6E6E73]">Ingat sesi saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-full apple-btn-primary text-sm mt-2">
                        <span>Masuk</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-black/[0.06] text-center space-y-3">
                    <p class="text-xs text-[#6E6E73]">
                        Belum memiliki akun FIXORA?
                        <a href="{{ route('register') }}" class="font-semibold text-[#0071E3] hover:underline ml-1">
                            Daftar Sekarang
                        </a>
                    </p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-[#86868B] hover:text-[#1D1D1F]">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();

        function fillLogin(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
