<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F4F6F8] text-slate-800 antialiased min-h-screen flex items-center justify-center p-4 md:p-6">

    <div class="max-w-4xl w-full bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Bagian Kiri: Branding & Visual Wisma Kita -->
        <div class="bg-gradient-to-br from-[#148F96] to-[#0B5E63] text-white p-8 md:p-10 flex flex-col justify-between relative overflow-hidden">
            <!-- Dekorasi Lingkaran Latar -->
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full blur-xl"></div>
            <div class="absolute -bottom-20 -left-16 w-56 h-56 bg-white/10 rounded-full blur-xl"></div>

            <div class="relative z-10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-white hover:opacity-90 transition">
                    <div class="w-9 h-9 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Wisma Kita</span>
                </a>
            </div>

            <div class="my-10 md:my-0 relative z-10">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-medium mb-4">
                    Sistem Reservasi Penginapan
                </span>
                <h1 class="text-2xl md:text-3xl font-bold leading-snug mb-3">
                    Kenyamanan Menginap Dimulai dari Sini.
                </h1>
                <p class="text-sm text-teal-100 leading-relaxed">
                    Kelola reservasi kamar, pantau status pembayaran, dan nikmati kemudahan layanan penginapan dalam satu platform terpadu.
                </p>
            </div>

            <div class="relative z-10 text-xs text-teal-100/80 flex items-center justify-between border-t border-white/15 pt-4">
                <span>&copy; {{ date('Y') }} Wisma Kita</span>
                <a href="{{ url('/') }}" class="hover:text-white underline">Kembali ke Beranda</a>
            </div>
        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-slate-800">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan email dan kata sandi Anda.</p>
            </div>

            <!-- Status Session (misal: setelah reset password) -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 bg-[#FAFAFA] border border-gray-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-[#148F96]/20 transition">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password dengan Tombol Show/Hide -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-[#148F96] hover:text-[#0F767C] hover:underline">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-10 py-2.5 bg-[#FAFAFA] border border-gray-200 rounded-lg text-sm text-slate-800 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-[#148F96]/20 transition">

                        <!-- Tombol Mata (Toggle Password) -->
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="w-4 h-4 rounded border-gray-300 text-[#148F96] focus:ring-[#148F96]">
                    <label for="remember_me" class="ml-2 text-xs text-slate-600 select-none">
                        Ingat sesi masuk saya
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full bg-[#148F96] hover:bg-[#0F767C] text-white font-semibold text-sm py-3 rounded-lg shadow-sm hover:shadow transition duration-150">
                    Masuk ke Akun
                </button>
            </form>

            <!-- Tautan Register -->
            @if (Route::has('register'))
                <p class="text-center text-xs text-slate-500 mt-6">
                    Belum punya akun pelanggan?
                    <a href="{{ route('register') }}" class="font-semibold text-[#148F96] hover:text-[#0F767C] hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            @endif
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>
