<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kamar - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            <a href="{{ route('beranda') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Beranda</a>
            <a href="{{ route('kamar.index') }}" class="text-[#148F96] font-semibold text-sm border-b-2 border-[#148F96] pb-0.5">Kamar</a>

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

    <!-- Header & Form Pilih Tanggal & Tipe Kamar -->
    <div class="bg-gradient-to-r from-[#0F767C] to-[#148F96] text-white py-10 px-6">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-2xl md:text-3xl font-bold">Pilihan Kamar & Cek Jadwal</h1>
            <p class="text-sm text-teal-50 mt-1">Pilih tanggal check-in, check-out, dan tipe kamar yang Anda inginkan.</p>

            <form action="{{ route('kamar.index') }}" method="GET" class="mt-6 bg-white text-slate-800 rounded-xl shadow-lg p-5 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Tanggal Check-in</label>
                    <input type="date" name="check_in" value="{{ request('check_in', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                           class="w-full bg-[#FAFAFA] border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#148F96]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Tanggal Check-out</label>
                    <input type="date" name="check_out" value="{{ request('check_out', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full bg-[#FAFAFA] border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#148F96]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2">Tipe Kamar</label>
                    <select name="tipe" class="w-full bg-[#FAFAFA] border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#148F96]">
                        <option value="semua" {{ request('tipe') == 'semua' ? 'selected' : '' }}>Semua Tipe Kamar</option>
                        <option value="Deluxe" {{ request('tipe') == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                        <option value="Standard" {{ request('tipe') == 'Standard' ? 'selected' : '' }}>Standard</option>
                        <option value="VIP" {{ request('tipe') == 'VIP' ? 'selected' : '' }}>VIP</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-[#148F96] text-white py-2.5 rounded-lg font-semibold text-sm hover:bg-[#0F767C] transition">
                        Terapkan Pilihan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kartu Kamar -->
    @php
        $tipeDipilih = request('tipe', 'semua');
        $queryTanggal = [
            'check_in' => request('check_in', date('Y-m-d')),
            'check_out' => request('check_out', date('Y-m-d', strtotime('+1 day'))),
        ];
    @endphp

    <main class="max-w-6xl w-full mx-auto px-6 py-12 flex-grow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @if ($tipeDipilih == 'semua' || $tipeDipilih == 'Deluxe')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=600&q=80" alt="Deluxe" class="w-full h-48 object-cover">
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="text-xs font-semibold text-[#148F96] mb-1">Tipe Kamar</span>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">Deluxe</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4 flex-grow">Kamar luas dengan tempat tidur king, meja kerja, AC, TV LED, dan kamar mandi air panas.</p>
                        <div class="mt-auto">
                            <div class="mb-4">
                                <span class="text-[#148F96] font-bold text-base">Rp 350.000</span>
                                <span class="text-xs text-slate-400">/ malam</span>
                            </div>
                            <a href="{{ route('booking.form', array_merge(['tipe_kamar' => 'deluxe'], $queryTanggal)) }}"
                               class="block text-center bg-[#148F96] text-white py-2.5 rounded-lg text-xs font-semibold hover:bg-[#0F767C] transition">
                                Pesan Kamar Deluxe
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if ($tipeDipilih == 'semua' || $tipeDipilih == 'Standard')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=600&q=80" alt="Standard" class="w-full h-48 object-cover">
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="text-xs font-semibold text-[#148F96] mb-1">Tipe Kamar</span>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">Standard</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4 flex-grow">Pilihan nyaman dan terjangkau untuk perjalanan singkat Anda dengan fasilitas AC dan Wi-Fi.</p>
                        <div class="mt-auto">
                            <div class="mb-4">
                                <span class="text-[#148F96] font-bold text-base">Rp 249.000</span>
                                <span class="text-xs text-slate-400">/ malam</span>
                            </div>
                            <a href="{{ route('booking.form', array_merge(['tipe_kamar' => 'standard'], $queryTanggal)) }}"
                               class="block text-center bg-[#148F96] text-white py-2.5 rounded-lg text-xs font-semibold hover:bg-[#0F767C] transition">
                                Pesan Kamar Standard
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if ($tipeDipilih == 'semua' || $tipeDipilih == 'VIP')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                    <img src="https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=600&q=80" alt="VIP" class="w-full h-48 object-cover">
                    <div class="p-5 flex flex-col flex-grow">
                        <span class="text-xs font-semibold text-[#148F96] mb-1">Tipe Kamar</span>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">VIP</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-4 flex-grow">Kamar premium dengan ruang tamu mini, tempat tidur king, sofa santai, dan fasilitas lengkap.</p>
                        <div class="mt-auto">
                            <div class="mb-4">
                                <span class="text-[#148F96] font-bold text-base">Rp 500.000</span>
                                <span class="text-xs text-slate-400">/ malam</span>
                            </div>
                            <a href="{{ route('booking.form', array_merge(['tipe_kamar' => 'vip'], $queryTanggal)) }}"
                               class="block text-center bg-[#148F96] text-white py-2.5 rounded-lg text-xs font-semibold hover:bg-[#0F767C] transition">
                                Pesan Kamar VIP
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#EAEDF1] py-8 px-6 md:px-12 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 gap-4 mt-auto">
        <div>
            <p class="font-bold text-slate-700 text-sm mb-1">Wisma Kita</p>
            <p>Jl. Puspa No. 18, Pekanbaru, Riau - 0812 3456 7890</p>
        </div>
        <div>
            <p>© 2026 Wisma Kita. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>
