@extends('layouts.admin')

@section('title', 'Laporan Komplain')
@section('page_title', 'Laporan Kerusakan & Komplain')
@section('page_subtitle', 'Pantau dan perbarui status penanganan keluhan fasilitas kamar dari pelanggan.')

@section('content')
    @php
        $daftarKomplain = $komplains ?? \App\Models\Komplain::with('user')->latest()->get();
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Header Tabel -->
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800 text-base">Daftar Laporan Masuk</h2>
                <p class="text-xs text-slate-400 mt-0.5">Ubah status laporan menjadi Diproses atau Selesai setelah ditangani.</p>
            </div>
        </div>

        <!-- Tabel Komplain -->
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100 whitespace-nowrap">
                        <th class="px-6 py-3.5 font-bold">Pelanggan</th>
                        <th class="px-6 py-3.5 font-bold">Kamar</th>
                        <th class="px-6 py-3.5 font-bold">Kategori</th>
                        <th class="px-6 py-3.5 font-bold">Deskripsi Kerusakan</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse ($daftarKomplain as $item)
                        <tr class="hover:bg-teal-50/25 transition">
                            <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                {{ $item->user->name ?? 'Pelanggan' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-bold text-[#0F767C] bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-100 text-xs">
                                    {{ $item->nomor_kamar }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700 whitespace-nowrap">{{ $item->kategori }}</td>
                            <td class="px-6 py-4 text-slate-600 text-xs max-w-xs">{{ $item->deskripsi }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($item->status == 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Selesai
                                    </span>
                                @elseif ($item->status == 'diproses')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-100 text-sky-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                        Diproses
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <form action="{{ route('admin.komplain.status', $item->id) }}" method="POST" class="inline-flex items-center gap-2">
                                    @csrf
                                    <select name="status" class="bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-none focus:border-[#148F96]">
                                        <option value="menunggu" {{ $item->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="diproses" {{ $item->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#148F96] hover:bg-[#0F767C] text-white text-xs font-bold transition shadow-2xs">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada laporan komplain dari pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
