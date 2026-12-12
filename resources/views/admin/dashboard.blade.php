@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Kelola reservasi kamar, verifikasi QRIS, dan pantau operasional Wisma Kita.')

@section('content')
    @php
        // Otomatisasi Check-Out jika tanggal check-out sudah melewati hari ini
        $reservasiLewat = \App\Models\Reservasi::with('kamar')
            ->where('status_reservasi', 'selesai')
            ->whereDate('tgl_checkout', '<', \Carbon\Carbon::today())
            ->get();

        foreach ($reservasiLewat as $rev) {
            $rev->status_reservasi = 'checkout';
            $rev->save();

            if ($rev->kamar) {
                $masihTerisi = \App\Models\Reservasi::where('kamar_id', $rev->kamar_id)
                    ->where('id', '!=', $rev->id)
                    ->where('status_reservasi', 'selesai')
                    ->exists();

                if (!$masihTerisi) {
                    $rev->kamar->status_kamar = 'tersedia';
                    $rev->kamar->save();
                }
            }
        }

        $listReservasi = \App\Models\Reservasi::with(['user', 'kamar'])->latest()->get();

        $totalPendapatan = $listReservasi->whereIn('status_reservasi', ['selesai', 'checkout'])->sum('total_bayar');
        $perluVerifikasi = $listReservasi->where('status_reservasi', 'dikonfirmasi')->count();
        $belumDibayar = $listReservasi->where('status_reservasi', 'pending')->count();
        $totalLunas = $listReservasi->whereIn('status_reservasi', ['selesai', 'checkout'])->count();

        $totalKamar = \App\Models\Kamar::count();
        $kamarTersedia = \App\Models\Kamar::where(function ($q) {
            $q->whereNull('status_kamar')
              ->orWhereRaw("LOWER(TRIM(status_kamar)) NOT IN ('terisi', 'penuh', 'booked', 'tidak tersedia')");
        })->count();

        $komplainBaru = \App\Models\Komplain::where('status', 'menunggu')->count();
    @endphp

    <!-- Banner Sambutan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0F767C] via-[#148F96] to-cyan-600 p-6 md:p-7 text-white shadow-sm">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-white/20 text-[11px] font-bold tracking-wide uppercase mb-2">
                    Ringkasan Hari Ini
                </span>
                <h2 class="text-xl md:text-2xl font-extrabold">Selamat Datang di Pusat Kontrol Wisma Kita</h2>
                <p class="text-xs md:text-sm text-teal-50 mt-1 max-w-2xl">
                    @if ($perluVerifikasi > 0)
                        Terdapat <strong>{{ $perluVerifikasi }} pembayaran QRIS</strong> menunggu verifikasi Anda. Segera periksa bukti bayar di bawah ini.
                    @else
                        Seluruh bukti pembayaran QRIS yang masuk sudah terverifikasi dengan baik.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.kamar.index') }}" class="px-4 py-2.5 rounded-xl bg-white text-[#0F767C] hover:bg-teal-50 text-xs font-bold transition shadow-2xs">
                    Kelola Kamar
                </a>
                <a href="{{ route('admin.komplain.index') }}" class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 text-xs font-bold transition flex items-center gap-2">
                    <span>Cek Komplain</span>
                    @if ($komplainBaru > 0)
                        <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px]">{{ $komplainBaru }}</span>
                    @endif
                </a>
            </div>
        </div>
        <div class="absolute -right-8 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
        <div class="absolute right-28 -bottom-14 w-36 h-36 rounded-full bg-cyan-300/15"></div>
    </div>

    <!-- 4 Kartu Statistik (KPI) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pendapatan Lunas</p>
                    <p class="text-xl font-extrabold text-slate-800 mt-1.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-1.5">{{ $totalLunas }} transaksi terverifikasi</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Verifikasi QRIS</p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $perluVerifikasi }}</p>
                    <p class="text-[11px] text-amber-600 font-semibold mt-1.5">Menunggu konfirmasi admin</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kamar Tersedia</p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $kamarTersedia }} <span class="text-sm font-semibold text-slate-400">/ {{ $totalKamar }}</span></p>
                    <p class="text-[11px] text-[#148F96] font-semibold mt-1.5">Siap dipesan pelanggan</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-teal-50 text-[#148F96] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.komplain.index') }}" class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-sm hover:border-rose-200 transition block">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Komplain Baru</p>
                    <p class="text-2xl font-extrabold text-slate-800 mt-1.5">{{ $komplainBaru }}</p>
                    <p class="text-[11px] text-rose-600 font-semibold mt-1.5">Klik untuk tangani laporan &rarr;</p>
                </div>
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>

    <!-- Tabel Daftar Reservasi Kamar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Daftar Reservasi Kamar</h3>
                <p class="text-xs text-slate-400 mt-0.5">Periksa bukti pembayaran QRIS dan kelola status Check-Out tamu.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                    <button type="button" onclick="filterTabel('all', this)" class="filter-btn px-3 py-1.5 rounded-lg bg-white text-slate-800 shadow-2xs transition">
                        Semua ({{ $listReservasi->count() }})
                    </button>
                    <button type="button" onclick="filterTabel('dikonfirmasi', this)" class="filter-btn px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition">
                        Perlu Verifikasi ({{ $perluVerifikasi }})
                    </button>
                    <button type="button" onclick="filterTabel('selesai', this)" class="filter-btn px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition">
                        Aktif Menginap ({{ $listReservasi->where('status_reservasi', 'selesai')->count() }})
                    </button>
                    <button type="button" onclick="filterTabel('pending', this)" class="filter-btn px-3 py-1.5 rounded-lg text-slate-500 hover:text-slate-800 transition">
                        Belum Bayar ({{ $belumDibayar }})
                    </button>
                </div>

                <input type="text" id="cariReservasi" onkeyup="cariKode()" placeholder="Cari #RES..."
                       class="bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-1.5 text-xs focus:bg-white focus:outline-none focus:border-[#148F96] w-36">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100">
                        <th class="px-5 py-3.5 font-bold">Kode Pesanan</th>
                        <th class="px-5 py-3.5 font-bold">Jadwal Menginap</th>
                        <th class="px-5 py-3.5 font-bold">Total Pembayaran</th>
                        <th class="px-5 py-3.5 font-bold">Bukti Pembayaran</th>
                        <th class="px-5 py-3.5 font-bold">Status Pembayaran</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @if ($listReservasi->count() > 0)
                        @foreach ($listReservasi as $item)
                            @php
                                $dataPembayaran = $item->pembayaran ?? \App\Models\Pembayaran::where('reservasi_id', $item->id)->latest()->first();
                                $bukti = $dataPembayaran->bukti_bayar
                                    ?? $dataPembayaran->bukti_pembayaran
                                    ?? $dataPembayaran->bukti_transfer
                                    ?? $dataPembayaran->bukti
                                    ?? $item->bukti_bayar
                                    ?? $item->bukti_pembayaran
                                    ?? null;

                                $urlBukti = $bukti
                                    ? (\Illuminate\Support\Str::startsWith($bukti, ['http://', 'https://', 'storage/', '/storage/'])
                                        ? asset(ltrim($bukti, '/'))
                                        : asset('storage/' . ltrim($bukti, '/')))
                                    : null;

                                $rawFasilitas = $item->fasilitas_tambahan ?? null;
                                if (is_string($rawFasilitas)) {
                                    $decoded = json_decode($rawFasilitas, true);
                                    $listFasilitas = is_array($decoded)
                                        ? $decoded
                                        : array_filter(array_map('trim', explode(',', $rawFasilitas)));
                                } elseif (is_array($rawFasilitas)) {
                                    $listFasilitas = array_filter($rawFasilitas);
                                } else {
                                    $listFasilitas = [];
                                }

                                $infoKamar = $item->kamar
                                    ? 'Kamar ' . $item->kamar->no_kamar . ' (' . $item->kamar->tipe_kamar . ')'
                                    : '-';
                            @endphp
                            <tr class="baris-reservasi hover:bg-teal-50/25 transition" data-status="{{ $item->status_reservasi }}">
                                <td class="px-5 py-4 align-top">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-[#0F767C] bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-100 text-xs">
                                            #RES-{{ $item->id }}
                                        </span>
                                        @if (isset($item->user->name))
                                            <span class="text-xs font-semibold text-slate-700">{{ $item->user->name }}</span>
                                        @endif
                                    </div>

                                    @if ($item->kamar)
                                        <p class="text-[11px] font-medium text-slate-500 mt-1.5">
                                            {{ $infoKamar }}
                                        </p>
                                    @endif

                                    @if (count($listFasilitas) > 0)
                                        <div class="flex flex-wrap gap-1.5 mt-2 max-w-[260px] whitespace-normal">
                                            @foreach ($listFasilitas as $fasilitas)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 leading-snug">
                                                    + {{ $fasilitas }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    <p class="text-slate-700 font-medium text-xs">
                                        {{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }}
                                        @if ($item->tgl_checkout)
                                            <span class="text-slate-400">&rarr; {{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}</span>
                                        @endif
                                    </p>
                                </td>

                                <td class="px-5 py-4 align-top font-extrabold text-slate-800">
                                    Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4 align-top">
                                    @if ($urlBukti)
                                        <button type="button"
                                                onclick="bukaModalBukti(this)"
                                                data-url="{{ $urlBukti }}"
                                                data-kode="#RES-{{ $item->id }}"
                                                data-tamu="{{ $item->user->name ?? 'Pelanggan' }}"
                                                data-kamar="{{ $infoKamar }}"
                                                data-fasilitas="{{ count($listFasilitas) > 0 ? implode(', ', $listFasilitas) : 'Tidak ada fasilitas tambahan' }}"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#0F767C] text-xs font-semibold border border-teal-100 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            Lihat Bukti
                                        </button>
                                    @else
                                        <span class="text-xs italic text-slate-400">Belum ada bukti</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top">
                                    @if ($item->status_reservasi == 'selesai')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Lunas (Aktif Menginap)
                                        </span>
                                    @elseif ($item->status_reservasi == 'checkout')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                            Lunas &bull; Selesai Menginap
                                        </span>
                                    @elseif ($item->status_reservasi == 'dikonfirmasi')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-ping"></span>
                                            Menunggu Verifikasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Belum Dibayar
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 align-top text-right">
                                    @if ($item->status_reservasi == 'dikonfirmasi')
                                        <form action="{{ route('admin.konfirmasi', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-[#148F96] to-cyan-600 hover:from-[#0F767C] hover:to-cyan-700 text-white text-xs font-bold shadow-2xs transition cursor-pointer">
                                                Verifikasi Pembayaran
                                            </button>
                                        </form>
                                    @elseif ($item->status_reservasi == 'selesai')
                                        <form action="{{ route('admin.checkout', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Proses Check-Out untuk #RES-{{ $item->id }}? Status kamar akan otomatis kembali Tersedia.')">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-2xs transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                                </svg>
                                                Check-Out
                                            </button>
                                        </form>
                                    @elseif ($item->status_reservasi == 'checkout')
                                        <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-500">
                                            <svg class="w-4 h-4 text-[#148F96]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Sudah Check-Out
                                        </span>
                                    @else
                                        <span class="text-slate-300 font-bold">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada data reservasi kamar yang masuk.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Pratinjau Bukti Pembayaran QRIS -->
    <div id="modalBukti" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="tutupModalBukti()">
        <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-xl border border-slate-100" onclick="event.stopPropagation()">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">Bukti Pembayaran QRIS</h4>
                    <p id="modalKodePesanan" class="text-xs text-[#148F96] font-semibold">#RES-</p>
                </div>
                <button type="button" onclick="tutupModalBukti()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition">
                    &times;
                </button>
            </div>

            <div class="px-5 py-3.5 bg-teal-50/50 border-b border-slate-100 text-xs space-y-1.5">
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Nama Tamu</span>
                    <span id="modalNamaTamu" class="font-bold text-slate-800 text-right">-</span>
                </div>
                <div class="flex justify-between gap-3">
                    <span class="text-slate-500">Unit Kamar</span>
                    <span id="modalInfoKamar" class="font-bold text-slate-800 text-right">-</span>
                </div>
                <div class="flex justify-between gap-3 items-start">
                    <span class="text-slate-500 shrink-0">Fasilitas Tambahan</span>
                    <span id="modalFasilitasTambahan" class="font-semibold text-amber-800 text-right">-</span>
                </div>
            </div>

            <div class="p-5 bg-slate-50 flex items-center justify-center">
                <img id="modalGambarBukti" src="" alt="Bukti Pembayaran" class="max-h-80 rounded-xl border border-slate-200 shadow-xs object-contain">
            </div>

            <div class="px-5 py-3.5 border-t border-slate-100 flex justify-between items-center">
                <a id="modalLinkTabBaru" href="#" target="_blank" class="text-xs font-semibold text-[#148F96] hover:underline">
                    Buka gambar ukuran penuh &nearr;
                </a>
                <button type="button" onclick="tutupModalBukti()" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function filterTabel(status, tombol) {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'text-slate-800', 'shadow-2xs');
                btn.classList.add('text-slate-500');
            });
            tombol.classList.add('bg-white', 'text-slate-800', 'shadow-2xs');
            tombol.classList.remove('text-slate-500');

            document.querySelectorAll('.baris-reservasi').forEach(row => {
                if (status === 'all' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function cariKode() {
            const kata = document.getElementById('cariReservasi').value.toLowerCase();
            document.querySelectorAll('.baris-reservasi').forEach(row => {
                const teks = row.textContent.toLowerCase();
                row.style.display = teks.includes(kata) ? '' : 'none';
            });
        }

        function bukaModalBukti(tombol) {
            document.getElementById('modalGambarBukti').src = tombol.dataset.url;
            document.getElementById('modalLinkTabBaru').href = tombol.dataset.url;
            document.getElementById('modalKodePesanan').textContent = tombol.dataset.kode;
            document.getElementById('modalNamaTamu').textContent = tombol.dataset.tamu;
            document.getElementById('modalInfoKamar').textContent = tombol.dataset.kamar;
            document.getElementById('modalFasilitasTambahan').textContent = tombol.dataset.fasilitas;
            document.getElementById('modalBukti').classList.remove('hidden');
        }

        function tutupModalBukti() {
            document.getElementById('modalBukti').classList.add('hidden');
        }
    </script>
@endsection
