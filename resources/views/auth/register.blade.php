<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pelanggan - FIXORA | Your Home, Our Care</title>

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
        <div class="lg:col-span-5 bg-gradient-to-br from-[#111B35] via-[#162548] to-[#111B35] text-white p-8 sm:p-12 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-[#4778D8] opacity-20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#20B8A6] opacity-25 blur-3xl pointer-events-none"></div>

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

            <div class="my-8 relative z-10 space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#20B8A6]/20 text-[#20B8A6] text-xs font-semibold">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Gabung Bersama Ribuan Keluarga
                </span>
                <h1 class="text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Nikmati Layanan Rumah Berkualitas Tanpa Khawatir.
                </h1>

                <ul class="space-y-4 pt-2 text-sm text-slate-300">
                    <li class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-teal-500/20 text-[#20B8A6] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Pesan beberapa layanan sekaligus dalam satu jadwal</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-teal-500/20 text-[#20B8A6] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Bebas pilih bayar via Transfer Bank atau Bayar Tunai</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-teal-500/20 text-[#20B8A6] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Simpan banyak alamat rumah, kantor, atau apartemen</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-7 h-7 rounded-lg bg-teal-500/20 text-[#20B8A6] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span>Pantau progres teknisi & beri rating ulasan bintang</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 text-xs text-slate-400">
                FIXORA Home Service &copy; {{ date('Y') }}. All rights reserved.
            </div>
        </div>

        <!-- Right Side: Clean Modern Registration Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-8">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#111B35]">Buat Akun Baru</h2>
                    <p class="text-sm text-slate-500 mt-1">Daftar sekarang untuk mulai memesan layanan FIXORA.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </div>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                placeholder="Contoh: Rina Kusuma">
                        </div>
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor WhatsApp / Telepon -->
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                                class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                placeholder="08123456789">
                        </div>
                        @error('phone')
                            <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="lock" class="w-5 h-5"></i>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                    placeholder="Min. 8 karakter">
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Konfirmasi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="lock" class="w-5 h-5"></i>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full pl-11 pr-4 py-3 bg-[#F3F6FC] border border-slate-200 rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-[#4778D8] focus:border-transparent transition-all"
                                    placeholder="Ulangi password">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full mt-2 py-3.5 px-4 rounded-2xl bg-gradient-to-r from-[#4778D8] to-[#20B8A6] hover:opacity-95 text-white font-bold text-sm shadow-lg shadow-teal-500/20 hover:shadow-xl transition-all flex items-center justify-center gap-2">
                        <span>Daftar Sekarang</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun FIXORA?
                        <a href="{{ route('login') }}" class="font-bold text-[#4778D8] hover:text-[#3560BC] ml-1">
                            Masuk di Sini
                        </a>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
