<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Pelanggan - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-teal-50/40 to-cyan-50/50 text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-teal-100 py-4 px-6 md:px-12 flex justify-between items-center sticky top-0 z-50 shadow-sm">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 hover:opacity-90 transition">
            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-[#148F96] to-cyan-600 flex items-center justify-center text-white shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <span class="text-xl font-bold text-slate-800">Wisma Kita</span>
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ url('/') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Beranda</a>
            <a href="{{ url('/#daftar-kamar') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Kamar</a>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-[#148F96] font-semibold text-sm border-b-2 border-[#148F96] pb-0.5">Dashboard</a>

            <div class="h-5 w-px bg-gray-200 hidden sm:block"></div>

            <span class="text-sm font-medium text-slate-600 hidden md:inline">
                Halo, <span class="text-[#148F96] font-semibold">{{ Auth::user()->name ?? 'Pelanggan' }}</span>
            </span>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl w-full mx-auto px-6 py-8 flex-grow">
        <!-- Banner Header Berwarna -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F767C] via-[#148F96] to-cyan-600 p-6 md:p-8 mb-8 text-white shadow-md">
            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-xs font-semibold tracking-wide mb-2">
                        Panel Pelanggan
                    </span>
                    <h1 class="text-2xl md:text-3xl font-bold">Selamat Datang, {{ Auth::user()->name ?? 'Pelanggan' }}!</h1>
                    <p class="text-sm text-teal-50 mt-1">Pantau status reservasi kamar dan selesaikan pembayaran Anda dengan mudah.</p>
                </div>
                <a href="{{ url('/#daftar-kamar') }}" class="inline-flex items-center justify-center bg-white text-[#0F767C] hover:bg-teal-50 px-5 py-3 rounded-xl text-sm font-bold transition shadow-sm shrink-0">
                    + Pesan Kamar Baru
                </a>
            </div>
            <!-- Dekorasi Lingkaran Latar -->
            <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
            <div class="absolute right-24 -bottom-12 w-32 h-32 rounded-full bg-cyan-300/15"></div>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3.5 rounded-xl mb-6 text-sm font-medium shadow-sm flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Kartu Ringkasan Berwarna -->
        @php
            $totalPesanan = isset($reservasi) ? $reservasi->count() : 0;
            $menungguProses = isset($reservasi) ? $reservasi->whereIn('status_reservasi', ['pending', 'dikonfirmasi'])->count() : 0;
            $selesaiLunas = isset($reservasi) ? $reservasi->where('status_reservasi', 'selesai')->count() : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <!-- Kartu 1: Biru Indigo -->
            <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Total Pemesanan</p>
                    <p class="text-3xl font-extrabold text-indigo-950 mt-1">{{ $totalPesanan }}</p>
                    <p class="text-xs text-indigo-500 mt-1">Semua riwayat reservasi</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-500 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
            </div>

            <!-- Kartu 2: Kuning Amber -->
            <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border border-amber-100 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-amber-600">Dalam Proses</p>
                    <p class="text-3xl font-extrabold text-amber-950 mt-1">{{ $menungguProses }}</p>
                    <p class="text-xs text-amber-600 mt-1">Menunggu bayar / verifikasi</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <!-- Kartu 3: Hijau Emerald -->
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl border border-emerald-100 p-5 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-600">Selesai / Lunas</p>
                    <p class="text-3xl font-extrabold text-emerald-950 mt-1">{{ $selesaiLunas }}</p>
                    <p class="text-xs text-emerald-600 mt-1">Pembayaran terkonfirmasi</p>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Pemesanan -->
        <div class="bg-white rounded-2xl shadow-sm border border-teal-100/80 overflow-hidden">
            <div class="px-6 py-4 border-b border-teal-100 bg-gradient-to-r from-teal-50/80 to-cyan-50/50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#148F96]"></span>
                    <h2 class="font-bold text-slate-800">Riwayat Pemesanan Anda</h2>
                </div>
                <span class="text-xs font-medium text-[#148F96] bg-white px-3 py-1 rounded-full border border-teal-100">
                    {{ $totalPesanan }} Transaksi
                </span>
            </div>

            <div class="overflow-x-auto w-full">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="text-xs uppercase text-slate-500 bg-slate-50/80 border-b border-gray-100">
                            <th class="px-6 py-4 font-semibold">Kode Pesanan</th>
                            <th class="px-6 py-4 font-semibold">Check-in</th>
                            <th class="px-6 py-4 font-semibold">Check-out</th>
                            <th class="px-6 py-4 font-semibold">Total Bayar</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100">
                        @if (isset($reservasi) && count($reservasi) > 0)
                            @foreach ($reservasi as $item)
                                <tr class="hover:bg-teal-50/30 transition">
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-[#0F767C] bg-teal-50 px-2.5 py-1 rounded-md border border-teal-100">
                                            #RES-{{ $item->id }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-bold text-slate-800">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        @if ($item->status_reservasi == 'pending')
                                            <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Menunggu Pembayaran
                                            </span>
                                        @elseif ($item->status_reservasi == 'dikonfirmasi')
                                            <span class="inline-flex items-center gap-1.5 bg-sky-100 text-sky-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                                Menunggu Verifikasi Admin
                                            </span>
                                        @elseif ($item->status_reservasi == 'selesai')
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Lunas / Terkonfirmasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($item->status_reservasi == 'pending')
                                            <a href="{{ route('pembayaran.form', $item->id) }}" class="inline-block bg-gradient-to-r from-[#148F96] to-cyan-600 hover:from-[#0F767C] hover:to-cyan-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition shadow-sm">
                                                Bayar Sekarang
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-xs font-medium">Sudah diproses</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada riwayat pemesanan. <a href="{{ url('/#daftar-kamar') }}" class="text-[#148F96] font-semibold hover:underline">Pesan kamar sekarang</a>.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-teal-100 py-8 px-6 md:px-12 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500 gap-4 mt-auto">
        <div class="text-center md:text-left">
            <p class="font-bold text-slate-700 text-sm mb-1">Wisma Kita</p>
            <p>Jl. Puspa No. 18, Yogyakarta - 0812 3456 7890</p>
        </div>
        <div>
            <p>© 2026 Wisma Kita. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>
