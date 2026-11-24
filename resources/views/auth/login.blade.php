<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - FIXORA | Your Home, Our Care</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F3F6FC;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-0 sm:p-6 lg:p-10">

    <div class="w-full max-w-6xl min-h-[640px] bg-white sm:rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-slate-100">
        
        <!-- Left Side: Modern Split Hero with Branding -->
        <div class="lg:col-span-6 bg-gradient-to-br from-[#111B35] via-[#162548] to-[#111B35] text-white p-8 sm:p-12 flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative Glow Circles -->
            <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#4778D8] opacity-20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#20B8A6] opacity-25 blur-3xl pointer-events-none"></div>

            <!-- Brand Logo -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-[#4778D8] to-[#20B8A6] flex items-center justify-center text-white shadow-lg shadow-teal-500/20">
                        <i data-lucide="wrench" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="text-3xl font-black tracking-tight text-white">FIX<span class="text-[#20B8A6]">ORA</span></span>
                        <p class="text-[11px] uppercase tracking-wider font-semibold text-slate-400">Your Home, Our Care</p>
                    </div>
                </a>
            </div>

            <!-- Value Highlights -->
            <div class="my-8 relative z-10 space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#20B8A6]/20 text-[#20B8A6] text-xs font-semibold">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Platform Home Service No. 1
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Perawatan Rumah Mudah, Transparan & Terpercaya.
                </h1>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Pesan teknisi servis AC, perbaikan pipa, instalasi listrik, pengecatan dinding hingga kebersihan rumah dalam satu aplikasi.
                </p>

                <!-- 3 Highlights -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="text-[#20B8A6] font-bold text-lg">7 Kategori</div>
                        <div class="text-xs text-slate-300">Dengan 30 pilihan jasa rumah tangga</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                        <div class="text-[#4778D8] font-bold text-lg">Multi-Layanan</div>
                        <div class="text-xs text-slate-300">Pesan banyak servis dalam 1 kali booking</div>
                    </div>
                </div>
            </div>

            <!-- Demo Accounts Card for Quick Testing -->
            <div class="relative z-10 p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md">
                <div class="text-xs font-bold text-white mb-2 flex items-center justify-between">
                    <span class="flex items-center gap-1.5"><i data-lucide="key-round" class="w-4 h-4 text-[#20B8A6]"></i> Akun Demo Pengujian UAS:</span>
                    <span class="text-[10px] text-slate-300">Password: <strong class="text-white font-mono">password</strong></span>
                </div>
                
                <div class="space-y-2 text-[11px]">
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillLogin('admin@fixora.com', 'password')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-left transition-colors">
                            <span class="block font-bold text-[#20B8A6]">Admin Utama</span>
                            <span class="text-slate-300 text-[10px]">admin@fixora.com</span>
                        </button>
                        <button type="button" onclick="fillLogin('customer@fixora.com', 'password')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-left transition-colors">
                            <span class="block font-bold text-emerald-300">Customer (Rina K.)</span>
                            <span class="text-slate-300 text-[10px]">customer@fixora.com</span>
                        </button>
                    </div>

                    <div class="pt-1.5 border-t border-white/10">
                        <span class="text-[10px] text-slate-300 font-semibold block mb-1.5">Pilihan Mitra Teknisi:</span>
                        <div class="grid grid-cols-3 gap-1.5">
                            <button type="button" onclick="fillLogin('teknisi1@fixora.com', 'password')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-left transition-colors" title="Budi Santoso - Spesialis AC & Listrik">
                                <span class="block font-bold text-[#4778D8]">Budi S.</span>
                                <span class="text-slate-300 text-[9px] block truncate">AC & Listrik</span>
                            </button>
                            <button type="button" onclick="fillLogin('teknisi2@fixora.com', 'password')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-left transition-colors" title="Ahmad Rifai - Spesialis Pipa & Bangunan">
                                <span class="block font-bold text-[#4778D8]">Ahmad R.</span>
                                <span class="text-slate-300 text-[9px] block truncate">Pipa & Bangunan</span>
                            </button>
                            <button type="button" onclick="fillLogin('teknisi3@fixora.com', 'password')" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-left transition-colors" title="Dedi Pratama - Spesialis Cleaning & Taman">
                                <span class="block font-bold text-[#4778D8]">Dedi P.</span>
                                <span class="text-slate-300 text-[9px] block truncate">Cleaning & Taman</span>
                            </button>
                        </div>
                    </div>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">Klik salah satu akun di atas untuk mengisi formulir login secara otomatis.</p>
            </div>
        </div>

        <!-- Right Side: Clean Modern Form -->
        <div class="lg:col-span-6 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#111B35]">Selamat Datang Kembali</h2>
                    <p class="text-sm text-slate-500 mt-1">Silakan masuk ke akun Anda untuk melanjutkan.</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 font-medium text-sm text-emerald-600 p-3 rounded-xl bg-emerald-50">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#4778D8] hover:underline">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-[#4778D8] shadow-sm focus:ring-[#4778D8]">
                            <span class="ms-2 text-xs font-medium text-slate-600">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-4 rounded-2xl bg-[#111B35] hover:bg-slate-800 text-white font-bold text-sm shadow-lg shadow-slate-900/10 hover:shadow-xl transition-all flex items-center justify-center gap-2">
                        <span>Masuk ke Akun</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Belum memiliki akun FIXORA?
                        <a href="{{ route('register') }}" class="font-bold text-[#4778D8] hover:text-[#3560BC] ml-1">
                            Daftar Sekarang
                        </a>
                    </p>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-slate-600 mt-4">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i>
                        Kembali ke Halaman Utama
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
