<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket #RES-{{ $reservasi->id }} - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                margin: 0 auto !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen py-6 px-4 sm:px-6">

    @php
        $checkIn = \Carbon\Carbon::parse($reservasi->tgl_checkin);
        $checkOut = \Carbon\Carbon::parse($reservasi->tgl_checkout);
        $lamaMenginap = max(1, $checkIn->diffInDays($checkOut));

        $nomorKamar = $reservasi->kamar->no_kamar ?? $reservasi->kamar->nomor_kamar ?? '-';
        $tipeKamar = $reservasi->kamar->tipe_kamar ?? 'Standard';
        $hargaKamar = $reservasi->kamar->harga_per_malam ?? $reservasi->kamar->harga ?? 0;

        $subtotalKamar = $hargaKamar * $lamaMenginap;
        $biayaFasilitas = max(0, $reservasi->total_bayar - $subtotalKamar);
    @endphp

    <!-- Bar Navigasi & Tombol Cetak (Tidak ikut tercetak) -->
    <div class="no-print max-w-3xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-3.5 rounded-2xl border border-slate-200/80 shadow-xs">
        <a href="{{ route('pelanggan.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-[#148F96] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Dasbor
        </a>

        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#148F96] to-cyan-600 hover:from-[#0F767C] hover:to-cyan-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Cetak E-Tiket / Simpan PDF
        </button>
    </div>

    <!-- Kartu E-Tiket Resmi -->
    <div class="ticket-card max-w-3xl mx-auto bg-white rounded-3xl shadow-md border border-slate-200/80 overflow-hidden">

        <!-- Header E-Tiket -->
        <div class="bg-gradient-to-r from-[#0F767C] via-[#148F96] to-cyan-600 px-7 py-6 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-white/20 backdrop-blur-xs flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight leading-none">Wisma Kita</h1>
                    <p class="text-xs text-teal-100 mt-1">E-Tiket & Bukti Reservasi Kamar Resmi</p>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-[10px] uppercase tracking-widest text-teal-100 block">Kode Booking</span>
                <span class="text-xl font-black tracking-wider">#RES-{{ $reservasi->id }}</span>
            </div>
        </div>

        <!-- Bar Status & Stempel Lunas -->
        <div class="px-7 py-4 bg-teal-50/60 border-b border-teal-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-600">
                <span class="text-slate-400">Tanggal Terbit:</span>
                <span class="font-semibold text-slate-700">
                    {{ \Carbon\Carbon::parse($reservasi->updated_at ?? $reservasi->created_at)->translatedFormat('d F Y, H:i') }} WIB
                </span>
            </div>

            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-xl border-2 border-emerald-600 bg-emerald-50 text-emerald-700 font-black text-xs tracking-widest uppercase">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                </svg>
                LUNAS &bull; TERVERIFIKASI
            </div>
        </div>

        <!-- Body E-Tiket -->
        <div class="p-7 space-y-6">

            <!-- Informasi Tamu & Unit Kamar -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Informasi Tamu</p>
                    <p class="text-base font-extrabold text-slate-800">{{ $reservasi->user->name ?? 'Pelanggan Wisma Kita' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $reservasi->user->email ?? '-' }}</p>
                    <div class="mt-3 pt-2.5 border-t border-slate-200/70 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Metode Bayar</span>
                        <span class="font-bold text-[#0F767C]">QRIS Instan (Lunas)</span>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Detail Unit Kamar</p>
                    <div class="flex items-center justify-between">
                        <p class="text-base font-extrabold text-slate-800">{{ $tipeKamar }} Room</p>
                        <span class="px-2.5 py-1 rounded-lg bg-[#148F96] text-white text-xs font-bold">
                            Kamar No. {{ $nomorKamar }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">Fasilitas standar kamar lengkap & akses Wi-Fi</p>
                    <div class="mt-3 pt-2.5 border-t border-slate-200/70 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Status Reservasi</span>
                        <span class="font-bold text-emerald-600">Siap Check-In</span>
                    </div>
                </div>
            </div>

            <!-- Jadwal Check-In & Check-Out -->
            <div class="rounded-2xl border border-teal-100 bg-gradient-to-r from-teal-50/40 via-white to-cyan-50/40 p-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 items-center gap-4 text-center sm:text-left">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Check-In</span>
                        <span class="text-sm font-extrabold text-slate-800 mt-0.5 block">{{ $checkIn->translatedFormat('d M Y') }}</span>
                        <span class="text-[11px] text-[#148F96] font-medium">Mulai pukul 14.00 WIB</span>
                    </div>

                    <div class="flex flex-col items-center justify-center">
                        <span class="px-3.5 py-1 rounded-full bg-teal-100/80 text-[#0F767C] text-xs font-extrabold">
                            {{ $lamaMenginap }} Malam
                        </span>
                        <div class="w-24 h-px bg-teal-200 my-2 hidden sm:block"></div>
                    </div>

                    <div class="sm:text-right">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Check-Out</span>
                        <span class="text-sm font-extrabold text-slate-800 mt-0.5 block">{{ $checkOut->translatedFormat('d M Y') }}</span>
                        <span class="text-[11px] text-slate-500 font-medium">Maksimal pukul 12.00 WIB</span>
                    </div>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Rincian Pembayaran</p>
                <div class="rounded-2xl border border-slate-200/80 overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 border-b border-slate-200/80">
                            <tr>
                                <th class="px-4 py-2.5 font-bold">Keterangan</th>
                                <th class="px-4 py-2.5 font-bold text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr>
                                <td class="px-4 py-3 text-slate-700 font-medium">
                                    Sewa Kamar {{ $tipeKamar }} (No. {{ $nomorKamar }}) &times; {{ $lamaMenginap }} malam
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">
                                    Rp {{ number_format($subtotalKamar > 0 ? $subtotalKamar : $reservasi->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>

                            @if ($reservasi->fasilitas_tambahan)
                                <tr>
                                    <td class="px-4 py-3 text-slate-700">
                                        <span class="font-medium">Fasilitas Tambahan:</span>
                                        <span class="text-slate-500">{{ $reservasi->fasilitas_tambahan }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-[#148F96]">
                                        @if ($biayaFasilitas > 0)
                                            Rp {{ number_format($biayaFasilitas, 0, ',', '.') }}
                                        @else
                                            Termasuk
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                        <tfoot class="bg-teal-50/60 border-t border-teal-100">
                            <tr>
                                <td class="px-4 py-3.5 font-extrabold text-slate-800 text-sm">Total Dibayar (Lunas)</td>
                                <td class="px-4 py-3.5 text-right font-black text-[#0F767C] text-base">
                                    Rp {{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>

        <!-- Garis Sobekan Tiket & QR Validasi Resepsionis -->
        <div class="relative border-t-2 border-dashed border-slate-200 px-7 py-5 bg-slate-50/70 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-xl bg-white p-1.5 border border-slate-200 flex items-center justify-center shrink-0">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=WISMAKITA-RES-{{ $reservasi->id }}-LUNAS"
                         alt="QR Verifikasi #RES-{{ $reservasi->id }}"
                         class="w-full h-full object-contain">
                </div>
                <div class="text-xs text-slate-500 space-y-1">
                    <p class="font-bold text-slate-700">Petunjuk Check-In di Resepsionis:</p>
                    <p>1. Tunjukkan E-Tiket ini (cetak atau layar ponsel) saat tiba di Wisma Kita.</p>
                    <p>2. Sertakan kartu identitas asli (KTP/SIM/Paspor) sesuai nama pemesan.</p>
                </div>
            </div>

            <div class="text-center sm:text-right shrink-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Validasi Sistem</span>
                <span class="text-xs font-mono font-bold text-slate-600">WK-{{ str_pad($reservasi->id, 5, '0', STR_PAD_LEFT) }}-PAID</span>
            </div>
        </div>

    </div>

</body>
</html>
