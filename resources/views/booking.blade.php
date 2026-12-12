<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Kamar - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-teal-50/40 to-cyan-50/50 text-slate-800 antialiased min-h-screen flex flex-col">

    @php
        $rawTipe = $tipe_kamar ?? request('tipe_kamar') ?? ($kamar->tipe_kamar ?? 'Deluxe');
        $keyTipe = strtolower(trim($rawTipe));

        $dataKamar = $kamar
            ?? \App\Models\Kamar::whereRaw('LOWER(TRIM(tipe_kamar)) = ?', [$keyTipe])
                ->orderByRaw("CASE WHEN LOWER(TRIM(status_kamar)) = 'tersedia' THEN 0 ELSE 1 END")
                ->first()
            ?? \App\Models\Kamar::where('tipe_kamar', 'LIKE', '%' . trim($rawTipe) . '%')
                ->orderByRaw("CASE WHEN LOWER(TRIM(status_kamar)) = 'tersedia' THEN 0 ELSE 1 END")
                ->first();

        $namaTipe = $dataKamar->tipe_kamar ?? ucwords($keyTipe);

        $hargaDefault = match ($keyTipe) {
            'standard', 'standar' => 249000,
            'superior' => 299000,
            'executive' => 425000,
            'vip' => 500000,
            'family suite' => 650000,
            default => 350000,
        };

        $hargaPerMalam = $dataKamar->harga_per_malam ?? $dataKamar->harga ?? $hargaDefault;
        $nomorKamar = $dataKamar->no_kamar ?? $dataKamar->nomor_kamar ?? '-';
        $statusKamar = strtolower(trim($dataKamar->status_kamar ?? 'tersedia'));

        $fotoMap = [
            'deluxe' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
            'standard' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
            'standar' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
            'vip' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=800&q=80',
            'superior' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            'executive' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80',
            'family suite' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
        ];

        $fotoUpload = $dataKamar->gambar ?? $dataKamar->foto ?? null;
        $urlFotoHeader = $fotoUpload
            ? asset('storage/' . ltrim($fotoUpload, '/'))
            : ($fotoMap[strtolower(trim($namaTipe))] ?? 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80');

        $defaultCheckin = old('check_in', request('check_in', date('Y-m-d', strtotime('+1 day'))));
        $defaultCheckout = old('check_out', request('check_out', date('Y-m-d', strtotime('+2 days'))));
    @endphp

    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-teal-100 py-4 px-6 md:px-12 flex justify-between items-center sticky top-0 z-50 shadow-xs">
        <a href="{{ route('kamar.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#148F96] hover:text-[#0F767C] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Katalog
        </a>

        <!-- Indikator Langkah -->
        <div class="hidden md:flex items-center gap-3 text-xs font-semibold">
            <span class="text-slate-400">1. Pilih Kamar</span>
            <span class="text-slate-300">/</span>
            <span class="px-3.5 py-1 rounded-full bg-teal-50 text-[#148F96] border border-teal-100">2. Detail Pemesanan</span>
            <span class="text-slate-300">/</span>
            <span class="text-slate-400">3. Bayar QRIS</span>
        </div>

        <a href="{{ route('beranda') }}" class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-[#148F96] to-cyan-600 flex items-center justify-center text-white shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
            </div>
            <span class="text-lg font-bold text-slate-800">Wisma Kita</span>
        </a>
    </nav>

    <!-- Main Content -->
    <main class="max-w-5xl w-full mx-auto px-4 sm:px-6 py-8 md:py-10 flex-grow">
        <div class="mb-7">
            <span class="inline-block px-3 py-1 rounded-full bg-teal-100/70 text-[#0F767C] text-xs font-bold tracking-wide uppercase mb-2">
                Formulir Reservasi
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800">Selesaikan Pemesanan Anda</h1>
            <p class="text-sm text-slate-500 mt-1">
                Lengkapi jadwal menginap untuk kamar <span class="font-semibold text-[#148F96]">{{ $namaTipe }}</span> dan lanjutkan ke pembayaran instan QRIS.
            </p>
        </div>

        <!-- Notifikasi Error Ketersediaan Kamar -->
        @if (session('error'))
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 px-4 py-3.5 rounded-xl mb-6 text-xs shadow-xs flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
                <a href="{{ route('kamar.index') }}" class="underline font-bold text-rose-700 shrink-0">Pilih Kamar Lain</a>
            </div>
        @endif

        <!-- Notifikasi Validasi Input -->
        @if ($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 px-4 py-3.5 rounded-xl mb-6 text-xs shadow-xs">
                <p class="font-bold mb-1">Periksa kembali data pemesanan Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST" id="formBooking">
            @csrf
            <input type="hidden" name="tipe_kamar" value="{{ $namaTipe }}">
            <input type="hidden" name="metode_pembayaran" value="QRIS">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

                <!-- KOLOM KIRI: Jadwal, Fasilitas & Pembayaran QRIS -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- Card 1: Jadwal Menginap -->
                    <div class="bg-white rounded-2xl border border-teal-100/80 p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-teal-50 text-[#148F96] font-bold text-xs flex items-center justify-center">1</span>
                                <h2 class="font-bold text-slate-800 text-base">Jadwal Menginap</h2>
                            </div>
                            <span id="badgeDurasi" class="px-3 py-1 rounded-full bg-teal-50 text-[#0F767C] text-xs font-bold border border-teal-100">
                                1 Malam
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="check_in" class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Check-in</label>
                                <input type="date" id="check_in" name="check_in"
                                       value="{{ $defaultCheckin }}"
                                       min="{{ date('Y-m-d') }}" required
                                       class="w-full bg-slate-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                            </div>

                            <div>
                                <label for="check_out" class="block text-xs font-semibold text-slate-600 mb-1.5">Tanggal Check-out</label>
                                <input type="date" id="check_out" name="check_out"
                                       value="{{ $defaultCheckout }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                                       class="w-full bg-slate-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:bg-white focus:outline-none focus:border-[#148F96] focus:ring-2 focus:ring-teal-500/15 transition">
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Fasilitas Tambahan (Opsional) -->
                    <div class="bg-white rounded-2xl border border-teal-100/80 p-6 shadow-xs">
                        <div class="flex items-center gap-2.5 mb-1">
                            <span class="w-7 h-7 rounded-lg bg-teal-50 text-[#148F96] font-bold text-xs flex items-center justify-center">2</span>
                            <h2 class="font-bold text-slate-800 text-base">Fasilitas Tambahan <span class="text-xs font-normal text-slate-400">(Opsional)</span></h2>
                        </div>
                        <p class="text-xs text-slate-500 mb-4 ml-9">Pilih layanan ekstra untuk kenyamanan menginap Anda.</p>

                        <div class="space-y-2.5">
                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-gray-200 hover:border-[#148F96] hover:bg-teal-50/30 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="fasilitas_tambahan[]" value="Kasur Ekstra (Extra Bed)" data-harga="75000"
                                           class="checkbox-fasilitas w-4 h-4 text-[#148F96] rounded border-gray-300 focus:ring-[#148F96]">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">Kasur Ekstra (Extra Bed)</p>
                                        <p class="text-[11px] text-slate-400">Termasuk bantal dan selimut tambahan</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#0F767C]">+Rp 75.000<span class="font-normal text-slate-400">/mlm</span></span>
                            </label>

                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-gray-200 hover:border-[#148F96] hover:bg-teal-50/30 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="fasilitas_tambahan[]" value="Paket Sarapan (2 Orang)" data-harga="50000"
                                           class="checkbox-fasilitas w-4 h-4 text-[#148F96] rounded border-gray-300 focus:ring-[#148F96]">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">Paket Sarapan (2 Orang)</p>
                                        <p class="text-[11px] text-slate-400">Menu sarapan hangat untuk 2 orang</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#0F767C]">+Rp 50.000<span class="font-normal text-slate-400">/mlm</span></span>
                            </label>

                            <label class="flex items-center justify-between p-3.5 rounded-xl border border-gray-200 hover:border-[#148F96] hover:bg-teal-50/30 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" name="fasilitas_tambahan[]" value="Handuk & Bantal Ekstra" data-harga="25000"
                                           class="checkbox-fasilitas w-4 h-4 text-[#148F96] rounded border-gray-300 focus:ring-[#148F96]">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-700">Handuk & Bantal Ekstra</p>
                                        <p class="text-[11px] text-slate-400">2 handuk mandi bersih & 2 bantal</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-[#0F767C]">+Rp 25.000<span class="font-normal text-slate-400">/mlm</span></span>
                            </label>
                        </div>
                    </div>

                    <!-- Card 3: Metode Pembayaran (Hanya QRIS Semua Bank & E-Wallet) -->
                    <div class="bg-white rounded-2xl border border-teal-100/80 p-6 shadow-xs">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-7 h-7 rounded-lg bg-teal-50 text-[#148F96] font-bold text-xs flex items-center justify-center">3</span>
                            <h2 class="font-bold text-slate-800 text-base">Metode Pembayaran</h2>
                        </div>

                        <div class="relative rounded-xl border-2 border-[#148F96] bg-gradient-to-br from-teal-50/70 via-white to-cyan-50/50 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl bg-[#148F96] text-white flex items-center justify-center shrink-0 shadow-xs">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-extrabold text-slate-800 text-sm">QRIS Instan</span>
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold uppercase">Satu Pintu</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5">Mendukung pembayaran dari seluruh Mobile Banking & E-Wallet di Indonesia.</p>
                                    </div>
                                </div>

                                <div class="w-5 h-5 rounded-full bg-[#148F96] text-white flex items-center justify-center shrink-0 mt-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Badge Dukungan Semua Bank & E-Wallet -->
                            <div class="mt-3.5 pt-3 border-t border-teal-100/80 flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-semibold text-slate-500 mr-1">Bisa bayar lewat:</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">GoPay</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">OVO</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">DANA</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">ShopeePay</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">LinkAja</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">BCA</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">Mandiri</span>
                                <span class="px-2 py-0.5 bg-white border border-gray-200 rounded-md text-[10px] font-bold text-slate-700">BRI / BNI / BSI</span>
                                <span class="px-2 py-0.5 bg-teal-50 border border-teal-200 rounded-md text-[10px] font-bold text-[#0F767C]">& Semua Bank</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Ringkasan Pesanan & Rincian Biaya -->
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl border border-teal-100 shadow-sm overflow-hidden">
                        <!-- Header Kartu Kamar -->
                        <div class="relative h-36 bg-gradient-to-r from-[#0F767C] via-[#148F96] to-cyan-600 p-5 flex flex-col justify-between text-white">
                            <img src="{{ $urlFotoHeader }}" alt="{{ $namaTipe }}" class="absolute inset-0 w-full h-full object-cover opacity-30">
                            <div class="relative z-10 flex justify-between items-start">
                                <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-xs text-xs font-bold">
                                    Kamar No. {{ $nomorKamar }}
                                </span>
                                @if ($statusKamar === 'tersedia')
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-400/25 text-emerald-50 text-[11px] font-semibold">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-lg bg-rose-500/80 text-white text-[11px] font-semibold">
                                        Penuh
                                    </span>
                                @endif
                            </div>
                            <div class="relative z-10">
                                <p class="text-xs text-teal-100">Tipe Pilihan</p>
                                <h3 class="text-xl font-extrabold tracking-tight">{{ $namaTipe }} Room</h3>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <!-- Informasi Pemesan -->
                            <div class="bg-slate-50 rounded-xl p-4 border border-gray-100 space-y-2.5 text-xs">
                                <p class="font-bold text-slate-700 uppercase tracking-wider text-[11px] mb-1">Informasi Pemesan</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Nama Lengkap</span>
                                    <span class="font-semibold text-slate-800">{{ Auth::user()->name ?? 'Pelanggan' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Email Akses</span>
                                    <span class="font-semibold text-slate-800">{{ Auth::user()->email ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Metode Bayar</span>
                                    <span class="font-bold text-[#148F96]">QRIS (Semua Bank & E-Wallet)</span>
                                </div>
                            </div>

                            <!-- Rincian Biaya -->
                            <div class="space-y-2.5 text-sm border-t border-gray-100 pt-4">
                                <div class="flex justify-between text-slate-600">
                                    <span>Rp {{ number_format($hargaPerMalam, 0, ',', '.') }} &times; <span id="teksMalam">1</span> malam</span>
                                    <span id="subtotalKamar" class="font-semibold text-slate-800">Rp {{ number_format($hargaPerMalam, 0, ',', '.') }}</span>
                                </div>

                                <div id="barisFasilitas" class="hidden flex justify-between text-slate-600">
                                    <span>Fasilitas tambahan</span>
                                    <span id="subtotalFasilitas" class="font-semibold text-[#148F96]">+Rp 0</span>
                                </div>

                                <div class="flex justify-between items-center pt-3 border-t border-dashed border-gray-200">
                                    <span class="font-bold text-slate-800">Total Pembayaran</span>
                                    <span id="totalBayar" class="text-xl font-extrabold text-[#148F96]">Rp {{ number_format($hargaPerMalam, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Tombol Submit -->
                            <button type="submit" class="w-full bg-gradient-to-r from-[#148F96] to-cyan-600 hover:from-[#0F767C] hover:to-cyan-700 text-white py-3.5 rounded-xl font-bold text-sm transition shadow-md hover:shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                                <span>Konfirmasi & Lanjut Bayar QRIS</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>

                            <p class="text-[11px] text-center text-slate-400">
                                Kode QRIS akan langsung dibuat setelah Anda menekan tombol konfirmasi.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-teal-100 py-6 px-6 md:px-12 text-center text-xs text-slate-400 mt-auto">
        © 2026 Wisma Kita. Pembayaran aman & terverifikasi melalui QRIS Nasional.
    </footer>

    <!-- Script Perhitungan Durasi & Total Biaya Otomatis -->
    <script>
        const hargaPerMalam = {{ (int) $hargaPerMalam }};
        const inputCheckin = document.getElementById('check_in');
        const inputCheckout = document.getElementById('check_out');
        const checkboxes = document.querySelectorAll('.checkbox-fasilitas');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function hitungTotal() {
            const tglIn = new Date(inputCheckin.value);
            let tglOut = new Date(inputCheckout.value);

            if (!isNaN(tglIn.getTime())) {
                const minOut = new Date(tglIn);
                minOut.setDate(minOut.getDate() + 1);
                const minOutStr = minOut.toISOString().split('T')[0];
                inputCheckout.min = minOutStr;

                if (isNaN(tglOut.getTime()) || tglOut <= tglIn) {
                    inputCheckout.value = minOutStr;
                    tglOut = minOut;
                }
            }

            let jumlahMalam = 1;
            if (!isNaN(tglIn.getTime()) && !isNaN(tglOut.getTime())) {
                const selisihMs = tglOut - tglIn;
                jumlahMalam = Math.max(1, Math.round(selisihMs / (1000 * 60 * 60 * 24)));
            }

            let biayaFasilitasPerMalam = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    biayaFasilitasPerMalam += parseInt(cb.dataset.harga || 0, 10);
                }
            });

            const totalKamar = hargaPerMalam * jumlahMalam;
            const totalFasilitas = biayaFasilitasPerMalam * jumlahMalam;
            const grandTotal = totalKamar + totalFasilitas;

            document.getElementById('badgeDurasi').textContent = jumlahMalam + ' Malam';
            document.getElementById('teksMalam').textContent = jumlahMalam;
            document.getElementById('subtotalKamar').textContent = formatRupiah(totalKamar);

            const barisFasilitas = document.getElementById('barisFasilitas');
            if (totalFasilitas > 0) {
                barisFasilitas.classList.remove('hidden');
                document.getElementById('subtotalFasilitas').textContent = '+' + formatRupiah(totalFasilitas);
            } else {
                barisFasilitas.classList.add('hidden');
            }

            document.getElementById('totalBayar').textContent = formatRupiah(grandTotal);
        }

        inputCheckin.addEventListener('change', hitungTotal);
        inputCheckout.addEventListener('change', hitungTotal);
        checkboxes.forEach(cb => cb.addEventListener('change', hitungTotal));

        hitungTotal();
    </script>

</body>
</html>
