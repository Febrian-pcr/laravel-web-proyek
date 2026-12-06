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
<body class="bg-[#F4F6F8] text-slate-800 antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 py-4 px-6 md:px-12 flex justify-between items-center sticky top-0 z-50">
        <a href="{{ url('/') }}" class="flex items-center gap-2 hover:opacity-90 transition">
            <svg class="w-6 h-6 text-[#148F96]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xl font-bold text-slate-800">Wisma Kita</span>
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ url('/') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Beranda</a>
            <a href="{{ url('/#daftar-kamar') }}" class="text-slate-600 hover:text-[#148F96] font-medium text-sm transition">Kamar</a>
            <a href="{{ route('pelanggan.dashboard') }}" class="text-[#148F96] font-semibold text-sm">Dashboard</a>

            <div class="h-5 w-px bg-gray-200 hidden sm:block"></div>

            <span class="text-sm font-medium text-slate-600 hidden md:inline">
                Halo, {{ Auth::user()->name ?? 'Pelanggan' }}
            </span>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl w-full mx-auto px-6 py-10 flex-grow">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Dasbor Pelanggan</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola pesanan kamar dan pembayaran Anda di sini.</p>
            </div>
            <a href="{{ url('/#daftar-kamar') }}" class="inline-flex items-center justify-center bg-[#148F96] hover:bg-[#0F767C] text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition shadow-xs">
                + Pesan Kamar Lagi
            </a>
        </div>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Ringkasan Pesanan -->
        @php
            $totalPesanan = isset($reservasi) ? $reservasi->count() : 0;
            $menungguProses = isset($reservasi) ? $reservasi->whereIn('status_reservasi', ['pending', 'dikonfirmasi'])->count() : 0;
            $selesaiLunas = isset($reservasi) ? $reservasi->where('status_reservasi', 'selesai')->count() : 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase text-slate-400">Total Pemesanan</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $totalPesanan }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase text-slate-400">Dalam Proses</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $menungguProses }}</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-xs">
                <p class="text-xs font-semibold uppercase text-slate-400">Selesai / Lunas</p>
                <p class="text-2xl font-bold text-[#148F96] mt-1">{{ $selesaiLunas }}</p>
            </div>
        </div>

        <!-- Tabel Riwayat Pemesanan -->
        <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="font-semibold text-slate-700">Riwayat Pemesanan Anda</h2>
            </div>

            <div class="overflow-x-auto w-full">
                <table class="w-full text-left whitespace-nowrap">
                    <thead>
                        <tr class="text-xs uppercase text-slate-400 border-b border-gray-100">
                            <th class="px-6 py-4 font-semibold">ID Pesanan</th>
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
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 font-semibold text-slate-700">#RES-{{ $item->id }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-bold text-slate-800">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        @if ($item->status_reservasi == 'pending')
                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu Pembayaran</span>
                                        @elseif ($item->status_reservasi == 'dikonfirmasi')
                                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu Konfirmasi</span>
                                        @elseif ($item->status_reservasi == 'selesai')
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Selesai / Lunas</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($item->status_reservasi == 'pending')
                                            <a href="{{ route('pembayaran.form', $item->id) }}" class="inline-block bg-[#148F96] hover:bg-[#0F767C] text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                                Bayar Sekarang
                                            </a>
                                        @else
                                            <span class="text-slate-400 text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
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
    <footer class="bg-[#EAEDF1] py-8 px-6 md:px-12 flex flex-col md:flex-row justify-between items-center text-xs text-slate-400 gap-4 mt-auto">
        <div class="text-center md:text-left">
            <p class="font-bold text-slate-600 text-sm mb-1">Wisma Kita</p>
            <p>Jl. Puspa No. 18, Pekanbaru - 0812 3456 7890</p>
        </div>
        <div>
            <p>© 2026 Wisma Kita. Semua hak dilindungi.</p>
        </div>
    </footer>

</body>
</html>
