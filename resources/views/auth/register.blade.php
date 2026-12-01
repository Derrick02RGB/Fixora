<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun - FIXORA | Your Home, Our Care</title>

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
        <div class="lg:col-span-5 bg-[#1D1D1F] text-white p-8 sm:p-12 flex flex-col justify-between">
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

            <div class="my-8 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-white text-xs font-medium">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#30D158]"></i> Akun Pelanggan Baru
                </span>
                <h1 class="text-3xl font-bold tracking-tight text-white leading-[1.15]">
                    Layanan perawatan rumah berkualitas dalam genggaman.
                </h1>

                <ul class="space-y-3.5 pt-2 text-xs sm:text-sm text-[#A1A1A6]">
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/10 text-[#30D158] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </div>
                        <span>Pesan beberapa layanan sekaligus dalam satu jadwal</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/10 text-[#30D158] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </div>
                        <span>Bebas pilih bayar via Transfer Bank atau Tunai</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/10 text-[#30D158] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </div>
                        <span>Simpan banyak alamat rumah, kantor, atau apartemen</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/10 text-[#30D158] flex items-center justify-center shrink-0">
                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        </div>
                        <span>Pantau progres teknisi & beri ulasan kepuasan</span>
                    </li>
                </ul>
            </div>

            <div class="text-xs text-[#86868B]">
                FIXORA Home Service &copy; {{ date('Y') }}.
            </div>
        </div>

        <!-- Right Side: Clean Registration Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full">
                <div class="mb-7">
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1D1D1F]">Buat Akun FIXORA</h2>
                    <p class="text-sm text-[#6E6E73] mt-1">Daftar cepat untuk mulai menjadwalkan kunjungan teknisi.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                placeholder="Contoh: Rina Kusuma">
                        </div>
                        @error('name')
                            <p class="text-xs text-[#D70015] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="text-xs text-[#D70015] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Nomor Telepon / WhatsApp</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                                class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                placeholder="08123456789">
                        </div>
                        @error('phone')
                            <p class="text-xs text-[#D70015] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                    placeholder="Min. 8 karakter">
                            </div>
                            @error('password')
                                <p class="text-xs text-[#D70015] mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-[#1D1D1F] mb-1.5">Konfirmasi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#86868B]">
                                    <i data-lucide="lock" class="w-4 h-4"></i>
                                </div>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full pl-10 pr-4 py-3 apple-input text-sm"
                                    placeholder="Ulangi kata sandi">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-2 py-3.5 px-4 rounded-full apple-btn-primary text-sm">
                        <span>Daftar Sekarang</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-black/[0.06] text-center">
                    <p class="text-xs text-[#6E6E73]">
                        Sudah punya akun FIXORA?
                        <a href="{{ route('login') }}" class="font-semibold text-[#0071E3] hover:underline ml-1">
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
