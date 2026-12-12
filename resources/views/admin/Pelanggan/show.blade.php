<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pelanggan - Wisma Kita Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F4F6F8] text-slate-800 antialiased flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 h-full flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-[#148F96]">Wisma Kita Admin</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium transition">Dasbor</a>
            <a href="{{ route('admin.kamar.index') }}"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium transition">Kelola
                Kamar</a>
            <a href="{{ route('admin.pelanggan.index') }}"
                class="flex items-center gap-3 px-4 py-3 bg-teal-50 text-[#148F96] rounded-lg font-medium transition">Pelanggan</a>
            @php
                $komplainBaru = \App\Models\Komplain::where('status', 'menunggu')->count();
            @endphp
            <a href="{{ route('admin.komplain.index') }}"
                class="flex items-center justify-between px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Laporan Komplain
                </span>
                @if ($komplainBaru > 0)
                    <span class="bg-rose-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $komplainBaru }}
                    </span>
                @endif
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full min-w-0">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-8 flex-shrink-0">
            <h2 class="text-xl font-bold text-slate-800">Detail Pelanggan</h2>
            <a href="{{ route('admin.pelanggan.index') }}"
                class="text-sm font-medium text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar
            </a>
        </header>

        <main class="flex-1 p-8 overflow-y-auto space-y-6">
            <!-- Kartu Profil Pelanggan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-slate-800 mb-4 pb-3 border-b border-gray-100">Informasi Akun
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div>
                        <p class="text-slate-400 mb-1">Nama Lengkap</p>
                        <p class="font-semibold text-slate-800">{{ $pelanggan->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-1">Alamat Email</p>
                        <p class="font-semibold text-slate-800">{{ $pelanggan->email }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 mb-1">Tanggal Bergabung</p>
                        <p class="font-semibold text-slate-800">
                            {{ $pelanggan->created_at ? $pelanggan->created_at->format('d F Y') : '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Riwayat Reservasi Pelanggan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-semibold text-slate-700">Riwayat Pemesanan Kamar</h3>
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
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @forelse($reservasis as $res)
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-6 py-4 font-medium text-slate-700">#RES-{{ $res->id }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $res->tgl_checkin }}</td>
                                    <td class="px-6 py-4 text-slate-600">{{ $res->tgl_checkout }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-800">Rp
                                        {{ number_format($res->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4">
                                        @if ($res->status_reservasi == 'pending')
                                            <span
                                                class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu
                                                Pembayaran</span>
                                        @elseif($res->status_reservasi == 'dikonfirmasi')
                                            <span
                                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu
                                                Konfirmasi</span>
                                        @elseif($res->status_reservasi == 'selesai')
                                            <span
                                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Selesai
                                                / Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">Pelanggan ini belum
                                        memiliki riwayat pemesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>

</html>
