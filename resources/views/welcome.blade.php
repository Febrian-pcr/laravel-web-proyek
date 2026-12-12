<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F6F8] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 py-4 px-6 md:px-12 flex justify-between items-center sticky top-0 z-50">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2 hover:opacity-90 transition">
            <svg class="w-6 h-6 text-[#148F96]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xl font-bold text-slate-800">Wisma Kita</span>
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('beranda') }}" class="text-[#148F96] font-semibold text-sm border-b-2 border-[#148F96] pb-0.5">Beranda</a>
            <a href="{{ route('kamar.index') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Kamar</a>

            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="bg-[#148F96] text-white px-5 py-2.5 rounded-lg font-medium text-sm hover:bg-[#0F767C] transition">Dashboard Admin</a>
                @else
                    <a href="{{ route('pelanggan.dashboard') }}" class="bg-[#148F96] text-white px-5 py-2.5 rounded-lg font-medium text-sm hover:bg-[#0F767C] transition">Dashboard Saya</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="bg-[#148F96] text-white px-5 py-2.5 rounded-lg font-medium text-sm hover:bg-[#0F767C] transition">Login / Register</a>
            @endauth
        </div>
    </nav>

    <!-- Hero Banner -->
    <section class="relative h-[420px] w-full flex items-center justify-center bg-slate-900 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1400&q=80"
             alt="Suasana Wisma Kita"
             class="absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-[#148F96]/40 to-slate-900/70"></div>

        <div class="relative z-10 text-center px-6 max-w-3xl">
            <span class="inline-block px-3.5 py-1 mb-4 text-xs font-semibold tracking-wider uppercase bg-white/15 text-white rounded-full">
                Pekanbaru, Riau • Penginapan Nyaman & Strategis
            </span>
            <h1 class="text-3xl md:text-5xl font-bold text-white tracking-tight leading-tight">
                Selamat Datang di Wisma Kita
            </h1>
            <p class="text-sm md:text-base text-white/90 mt-3 leading-relaxed">
                Hunian penginapan modern dengan suasana tenang, pelayanan ramah 24 jam, dan akses mudah ke pusat kota Pekanbaru untuk perjalanan bisnis maupun keluarga Anda.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('kamar.index') }}" class="bg-[#148F96] hover:bg-[#0F767C] text-white px-6 py-3 rounded-xl font-semibold text-sm transition shadow-md">
                    Lihat & Pesan Kamar
                </a>
                <a href="#tentang-wisma" class="bg-white/15 hover:bg-white/25 text-white border border-white/30 px-6 py-3 rounded-xl font-semibold text-sm transition">
                    Tentang Wisma Kita
                </a>
            </div>
        </div>
    </section>

    <!-- Tentang Wisma Kita -->
    <section id="tentang-wisma" class="max-w-6xl w-full mx-auto px-6 py-16">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10 grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#148F96]">Profil Penginapan</span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mt-1 mb-4">Kenyamanan Seperti di Rumah Sendiri</h2>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    <strong>Wisma Kita</strong> hadir sebagai solusi akomodasi terpercaya di Pekanbaru yang mengutamakan kebersihan kamar, keamanan lingkungan, serta kemudahan reservasi berbasis digital.
                </p>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    Tersedia tiga pilihan tipe kamar utama (<strong>Standard, Deluxe, dan VIP</strong>) yang dapat disesuaikan dengan kebutuhan menginap Anda, lengkap dengan layanan fasilitas tambahan serta dukungan penanganan keluhan kamar yang responsif.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-2 border-t border-gray-100 text-sm">
                    <div>
                        <p class="text-xs text-slate-400">Waktu Check-in</p>
                        <p class="font-bold text-slate-800">Mulai 14.00 WIB</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Waktu Check-out</p>
                        <p class="font-bold text-slate-800">Maksimal 12.00 WIB</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80" alt="Interior Wisma Kita" class="w-full h-72 object-cover">
            </div>
        </div>
    </section>

    <!-- Fasilitas Utama Wisma Kita -->
    <section class="max-w-6xl w-full mx-auto px-6 pb-16">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-wider text-[#148F96]">Layanan & Kenyamanan</span>
            <h2 class="text-2xl font-bold text-slate-800 mt-1">Fasilitas Umum Wisma Kita</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-[#148F96] flex items-center justify-center font-bold mb-4">Wi-Fi</div>
                <h3 class="font-bold text-slate-800 text-sm mb-1">Internet Cepat 24 Jam</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Akses Wi-Fi berkecepatan tinggi gratis di seluruh kamar dan area lobi.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-[#148F96] flex items-center justify-center font-bold mb-4">AC</div>
                <h3 class="font-bold text-slate-800 text-sm mb-1">Kamar Full AC & Air Panas</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Setiap kamar dilengkapi pendingin ruangan, TV, dan kamar mandi dalam.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-[#148F96] flex items-center justify-center font-bold mb-4">24J</div>
                <h3 class="font-bold text-slate-800 text-sm mb-1">Resepsionis & Keamanan</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Staf resepsionis siap membantu kebutuhan tamu dan perbaikan kamar setiap saat.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-teal-50 text-[#148F96] flex items-center justify-center font-bold mb-4">P</div>
                <h3 class="font-bold text-slate-800 text-sm mb-1">Area Parkir Luas</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Tersedia lahan parkir kendaraan roda dua dan roda empat yang aman.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#EAEDF1] py-8 px-6 md:px-12 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 gap-4 mt-auto">
        <div class="text-center md:text-left">
            <p class="font-bold text-slate-700 text-sm mb-1">Wisma Kita</p>
            <p>Jl. Puspa No. 18, Pekanbaru, Riau • Telp/WA: 0812 3456 7890</p>
        </div>
        <div>
            <p>© 2026 Wisma Kita. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>
