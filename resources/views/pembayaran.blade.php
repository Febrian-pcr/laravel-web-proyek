<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gradient-to-br from-slate-50 via-teal-50/40 to-cyan-50/50 text-slate-800 antialiased min-h-screen flex flex-col items-center justify-center py-10 px-4">

    <div class="max-w-lg w-full bg-white rounded-2xl shadow-sm border border-teal-100 p-6 sm:p-8">
        <!-- Header -->
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-teal-50 text-[#148F96] text-xs font-semibold mb-2">
                Konfirmasi Pembayaran
            </span>
            <h2 class="text-2xl font-bold text-slate-800">Pembayaran Reservasi</h2>
            <p class="text-sm text-slate-500 mt-1">Kode Pesanan: <span class="font-semibold text-slate-700">#RES-{{ $reservasi->id }}</span></p>
        </div>

        <!-- Total Tagihan -->
        <div class="bg-gradient-to-r from-[#0F767C] to-[#148F96] rounded-xl p-4 mb-6 text-center text-white shadow-sm">
            <p class="text-xs uppercase tracking-wider text-teal-100 mb-1">Total yang Harus Dibayar</p>
            <p class="text-2xl sm:text-3xl font-extrabold">Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</p>
        </div>

        <!-- Metode 1: Barcode QRIS -->
        <div class="bg-slate-50/80 border border-gray-200 rounded-xl p-5 text-center mb-5">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-100 text-rose-600 text-xs font-bold tracking-wide uppercase mb-2">
                Pembayaran Instan • QRIS
            </div>
            <h3 class="text-sm font-bold text-slate-800">WISMA KITA YOGYAKARTA</h3>
            <p class="text-xs text-slate-400 mb-3">NMID: ID1026001234567</p>

            <div class="inline-block p-3 bg-white border-2 border-[#148F96] rounded-xl shadow-xs">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=00020101021126570011ID.CO.QRIS.WWW01189360000000000000000215WISMAKITAJOGJA5204701153033605802ID5910WISMA%20KITA6010YOGYAKARTA6304A1B2"
                     alt="Barcode QRIS Wisma Kita"
                     class="w-44 h-44 mx-auto">
            </div>

            <p class="text-xs text-slate-500 mt-3 leading-relaxed">
                Scan barcode di atas menggunakan <strong>GoPay, OVO, DANA, ShopeePay</strong>, atau <strong>Mobile Banking</strong> sesuai nominal tagihan.
            </p>
        </div>

        <!-- Metode 2: Transfer Bank Manual -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6 text-sm text-slate-600">
            <p class="mb-2 font-semibold text-slate-700 text-xs uppercase tracking-wider">Atau Transfer Bank Manual:</p>
            <ul class="space-y-1.5 text-sm">
                <li class="flex justify-between items-center bg-slate-50 px-3 py-2 rounded-lg">
                    <span>Bank BCA (a.n Wisma Kita)</span>
                    <strong class="text-slate-800 font-mono">1234567890</strong>
                </li>
                <li class="flex justify-between items-center bg-slate-50 px-3 py-2 rounded-lg">
                    <span>Bank Mandiri (a.n Wisma Kita)</span>
                    <strong class="text-slate-800 font-mono">0987654321</strong>
                </li>
            </ul>
        </div>

        <!-- Form Unggah Bukti Pembayaran -->
        <form action="{{ route('pembayaran.proses', $reservasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Unggah Bukti Pembayaran (QRIS / Transfer)</label>
                <input type="file" name="bukti_bayar" accept="image/*" required class="w-full bg-[#FAFAFA] border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-[#148F96] file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#148F96] file:text-white hover:file:bg-[#0F767C]">
                @error('bukti_bayar')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <a href="{{ route('pelanggan.dashboard') }}" class="w-1/3 text-center bg-gray-100 text-slate-600 py-3 rounded-lg font-semibold text-sm hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="w-2/3 bg-gradient-to-r from-[#148F96] to-cyan-600 text-white py-3 rounded-lg font-bold text-sm hover:from-[#0F767C] hover:to-cyan-700 transition shadow-md">Kirim Bukti Pembayaran</button>
            </div>
        </form>
    </div>

</body>
</html>
