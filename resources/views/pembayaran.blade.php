<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F6F8] text-slate-800 antialiased min-h-screen flex items-center justify-center py-10 px-4">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <!-- Header -->
        <div class="text-center mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-teal-50 text-[#148F96] text-xs font-semibold mb-2">
                Konfirmasi Pembayaran
            </span>
            <h1 class="text-2xl font-bold text-slate-800">Pembayaran Reservasi</h1>
            <p class="text-xs text-slate-500 mt-1">Kode Pesanan: <span class="font-semibold text-slate-700">#RES-{{ $reservasi->id }}</span></p>
        </div>

        <!-- Nominal Tagihan -->
        <div class="bg-[#148F96] text-white rounded-xl p-5 text-center mb-6 shadow-sm">
            <p class="text-[11px] uppercase tracking-wider text-teal-100 font-semibold">Total yang Harus Dibayar</p>
            <p class="text-3xl font-extrabold mt-1">Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Kartu QRIS Tunggal -->
        <div class="border border-gray-200 rounded-xl p-5 text-center mb-6 bg-slate-50/50">
            <span class="inline-block px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[11px] font-bold tracking-wide uppercase mb-3">
                Pembayaran Instan • QRIS
            </span>
            <h2 class="font-bold text-slate-800 text-sm">WISMA KITA PEKANBARU</h2>
            <p class="text-[11px] text-slate-400 mb-4">NMID: ID1026001234567</p>

            <div class="bg-white p-3 rounded-xl border border-gray-100 inline-block shadow-xs mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=WISMA-KITA-RES-{{ $reservasi->id }}-RP-{{ $reservasi->total_bayar }}"
                     alt="QRIS Wisma Kita"
                     class="w-44 h-44 object-contain mx-auto">
            </div>

            <p class="text-xs text-slate-500 leading-relaxed">
                Scan kode QRIS di atas menggunakan <strong>GoPay, OVO, DANA, ShopeePay</strong>, atau <strong>Mobile Banking</strong> sesuai nominal tagihan.
            </p>
        </div>

        <!-- Form Unggah Bukti Pembayaran -->
        <form action="{{ route('pembayaran.proses', $reservasi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label class="block text-xs font-semibold text-slate-700 mb-2">Unggah Bukti Pembayaran QRIS</label>
                <input type="file" name="bukti_bayar" accept="image/jpeg,image/png,image/jpg" required
                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#148F96] hover:file:bg-teal-100 border border-gray-200 rounded-lg p-1.5 bg-[#FAFAFA]">
                <p class="text-[11px] text-slate-400 mt-1.5">Format gambar: JPG, PNG, atau JPEG (maks. 2MB).</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('pelanggan.dashboard') }}" class="w-1/3 text-center bg-gray-100 text-slate-600 py-3 rounded-lg font-semibold text-xs hover:bg-gray-200 transition">
                    Kembali
                </a>
                <button type="submit" class="w-2/3 bg-[#148F96] text-white py-3 rounded-lg font-bold text-xs hover:bg-[#0F767C] transition shadow-sm">
                    Kirim Bukti Pembayaran
                </button>
            </div>
        </form>
    </div>

</body>
</html>
