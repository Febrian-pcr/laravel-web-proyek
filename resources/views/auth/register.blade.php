<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-teal-50/40 to-cyan-50/50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Navbar Minimalis -->
    <nav class="py-4 px-6 md:px-12 flex justify-between items-center">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 hover:opacity-90 transition">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0F767C] to-[#148F96] flex items-center justify-center text-white shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <div>
                <span class="text-lg font-extrabold text-slate-800 block leading-none">Wisma Kita</span>
                <span class="text-[11px] text-slate-400 font-medium">Pekanbaru, Riau</span>
            </div>
        </a>

        <a href="{{ route('beranda') }}" class="text-xs font-semibold text-slate-600 hover:text-[#148F96] transition">
            &larr; Kembali ke Beranda
        </a>
    </nav>

    <!-- Konten Utama -->
    <main class="w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 my-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-teal-100/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Branding Wisma Kita -->
            <div class="lg:col-span-5 bg-gradient-to-br from-[#0F767C] via-[#148F96] to-cyan-600 p-8 text-white flex flex-col justify-between relative overflow-hidden">
                <div class="relative z-10">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-[11px] font-bold tracking-wider uppercase mb-4">
                        Registrasi Tamu
                    </span>
                    <h1 class="text-2xl font-extrabold leading-snug">
                        Mulai Pengalaman Menginap yang Nyaman
                    </h1>
                    <p class="text-xs text-teal-50 mt-3 leading-relaxed">
                        Buat akun pelanggan untuk memesan kamar secara online, bayar instan lewat QRIS, serta mengakses E-Tiket dan layanan kamar kapan saja.
                    </p>
                </div>

                <div class="relative z-10 mt-8 pt-6 border-t border-white/20 space-y-2.5 text-xs text-teal-50">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-[11px] font-bold">&#10003;</span>
                        <span>Cek ketersediaan 6 tipe kamar real-time</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-[11px] font-bold">&#10003;</span>
                        <span>Pembayaran praktis satu pintu via QRIS</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-[11px] font-bold">&#10003;</span>
                        <span>E-Tiket otomatis & layanan komplain cepat</span>
                    </div>
                </div>

                <div class="absolute -right-10 -bottom-12 w-44 h-44 rounded-full bg-white/10"></div>
                <div class="absolute -left-10 top-1/2 w-32 h-32 rounded-full bg-cyan-300/15"></div>
            </div>

            <!-- Panel Kanan: Form Pendaftaran -->
            <div class="lg:col-span-7 p-7 sm:p-10">
                <div class="mb-6">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">Buat Akun Baru</h2>
                    <p class="text-xs text-slate-500 mt-1">Lengkapi data diri di bawah ini untuk mendaftar sebagai pelanggan.</p>
                </div>

                @if ($errors->any())
                    <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 px-4 py-3 rounded-xl mb-5 text-xs">
                        <p class="font-bold mb-1">Periksa kembali data pendaftaran Anda:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               placeholder="Masukkan nama lengkap Anda"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                               placeholder="contoh@email.com"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pr-11 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                            <button type="button" onclick="toggleSandi('password')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   placeholder="Ulangi kata sandi Anda"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 pr-11 text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                            <button type="button" onclick="toggleSandi('password_confirmation')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 text-xs font-semibold">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full bg-gradient-to-r from-[#0F767C] to-[#148F96] hover:from-[#0c6267] hover:to-[#0F767C] text-white py-3 rounded-xl font-bold text-sm transition shadow-sm hover:shadow-md cursor-pointer">
                            Daftar Sekarang
                        </button>
                    </div>

                    <!-- Tautan ke Login -->
                    <p class="text-center text-xs text-slate-500 pt-2">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="font-bold text-[#148F96] hover:text-[#0F767C] hover:underline">
                            Masuk di sini
                        </a>
                    </p>
                </form>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 px-6 text-center text-xs text-slate-400">
        © 2026 Wisma Kita • Jl. Puspa No. 18, Pekanbaru, Riau
    </footer>

    <script>
        function toggleSandi(idInput) {
            const input = document.getElementById(idInput);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>
