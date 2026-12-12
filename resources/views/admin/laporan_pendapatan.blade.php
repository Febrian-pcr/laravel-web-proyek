@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')
@section('page_title', 'Laporan Pendapatan')
@section('page_subtitle', 'Rekapitulasi transaksi lunas, filter periode menginap, dan cetak laporan keuangan Wisma Kita.')

@section('content')
    <style>
        @media print {
            aside, header, .no-print {
                display: none !important;
            }
            body, main {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            .print-header {
                display: block !important;
            }
            .shadow-2xs, .shadow-sm {
                box-shadow: none !important;
            }
        }
    </style>

    <!-- Kop Laporan Khusus Saat Dicetak / Simpan PDF -->
    <div class="print-header hidden border-b-2 border-slate-800 pb-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900 uppercase tracking-wide">Wisma Kita &mdash; Laporan Pendapatan</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Periode:
                    @if ($tanggalMulai || $tanggalSelesai)
                        {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') : 'Awal' }}
                        s/d
                        {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') : 'Sekarang' }}
                    @else
                        Semua Periode Transaksi Lunas
                    @endif
                </p>
            </div>
            <div class="text-right text-xs text-slate-500">
                <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB</p>
                <p>Administrator Wisma Kita</p>
            </div>
        </div>
    </div>

    <!-- Filter Periode & Tombol Aksi -->
    <div class="no-print bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 flex-1">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Dari Tanggal Check-In</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#148F96] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sampai Tanggal Check-In</label>
                    <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#148F96] focus:outline-none">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Status Reservasi</label>
                    <select name="status"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700 focus:bg-white focus:border-[#148F96] focus:outline-none">
                        <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Transaksi Lunas</option>
                        <option value="selesai" {{ $statusFilter === 'selesai' ? 'selected' : '' }}>Aktif Menginap (Lunas)</option>
                        <option value="checkout" {{ $statusFilter === 'checkout' ? 'selected' : '' }}>Sudah Check-Out (Lunas)</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#0F767C] to-[#148F96] hover:from-[#0c6267] hover:to-[#0F767C] text-white text-xs font-bold shadow-2xs transition cursor-pointer">
                    Terapkan Filter
                </button>

                @if ($tanggalMulai || $tanggalSelesai || $statusFilter !== 'semua')
                    <a href="{{ route('admin.laporan.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        Reset
                    </a>
                @endif

                <button type="button" onclick="unduhCSV()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Export CSV
                </button>

                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Cetak / PDF
                </button>
            </div>
        </form>
    </div>

    <!-- 4 Kartu Ringkasan Keuangan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pendapatan (Filter)</p>
            <p class="text-xl font-extrabold text-[#0F767C] mt-1.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1.5">Dari {{ $jumlahTransaksi }} reservasi terverifikasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pendapatan Bulan Ini</p>
            <p class="text-xl font-extrabold text-slate-800 mt-1.5">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</p>
            <p class="text-[11px] text-emerald-600 font-semibold mt-1.5">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jumlah Transaksi Lunas</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $jumlahTransaksi }}</p>
            <p class="text-[11px] text-slate-500 mt-1.5">Pembayaran QRIS terkonfirmasi</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Rata-Rata per Transaksi</p>
            <p class="text-xl font-extrabold text-slate-800 mt-1.5">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-1.5">Termasuk fasilitas tambahan</p>
        </div>
    </div>

    <!-- Tabel Rincian Pemasukan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Rincian Transaksi Pemasukan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Daftar seluruh reservasi yang telah berstatus Lunas.</p>
            </div>
            <span class="text-xs font-bold text-[#0F767C] bg-teal-50 px-3 py-1 rounded-full border border-teal-100">
                {{ $jumlahTransaksi }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table id="tabelLaporan" class="w-full text-left whitespace-nowrap">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100">
                        <th class="px-5 py-3.5 font-bold">No</th>
                        <th class="px-5 py-3.5 font-bold">Kode Pesanan</th>
                        <th class="px-5 py-3.5 font-bold">Nama Tamu</th>
                        <th class="px-5 py-3.5 font-bold">Kamar &amp; Tambahan</th>
                        <th class="px-5 py-3.5 font-bold">Jadwal Menginap</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold text-right">Nominal Lunas</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @if ($transaksi->count() > 0)
                        @foreach ($transaksi as $index => $item)
                            <tr class="hover:bg-teal-50/25 transition">
                                <td class="px-5 py-3.5 text-xs text-slate-500 font-semibold">{{ $index + 1 }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="font-bold text-[#0F767C] bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-100 text-xs">
                                        #RES-{{ $item->id }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs font-semibold text-slate-700">
                                    {{ $item->user->name ?? 'Tamu Wisma Kita' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="text-xs font-bold text-slate-800">
                                        @if ($item->kamar)
                                            {{ $item->kamar->nama_kamar ?? $item->kamar->tipe_kamar ?? ('Kamar #' . $item->kamar_id) }}
                                        @else
                                            Kamar #{{ $item->kamar_id }}
                                        @endif
                                    </p>
                                    @if ($item->fasilitas_tambahan)
                                        <p class="text-[11px] text-slate-400 max-w-[220px] truncate" title="{{ $item->fasilitas_tambahan }}">
                                            + {{ $item->fasilitas_tambahan }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600">
                                    {{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }}
                                    @if ($item->tgl_checkout)
                                        &rarr; {{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($item->status_reservasi == 'selesai')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-bold">
                                            Aktif Menginap
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                                            Selesai Menginap
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right font-extrabold text-slate-800">
                                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Tidak ada transaksi lunas pada rentang tanggal yang dipilih.
                            </td>
                        </tr>
                    @endif
                </tbody>
                @if ($transaksi->count() > 0)
                    <tfoot>
                        <tr class="bg-teal-50/70 border-t-2 border-teal-100">
                            <td colspan="6" class="px-5 py-4 text-right text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                Total Pendapatan Terverifikasi
                            </td>
                            <td class="px-5 py-4 text-right text-base font-extrabold text-[#0F767C]">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <script>
        function unduhCSV() {
            const tabel = document.getElementById('tabelLaporan');
            let csv = [];
            for (const row of tabel.rows) {
                let cols = [];
                for (const cell of row.cells) {
                    let teks = cell.innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/\s+/g, ' ').trim();
                    cols.push('"' + teks.replace(/"/g, '""') + '"');
                }
                csv.push(cols.join(','));
            }
            const blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = 'Laporan_Pendapatan_Wisma_Kita_{{ date("Y-m-d") }}.csv';
            link.click();
        }
    </script>
@endsection
