@extends('layouts.admin')

@section('title', 'Data Kamar')
@section('page_title', 'Kelola Data Kamar')
@section('page_subtitle', 'Atur daftar kamar, tarif per malam, dan status ketersediaan unit Wisma Kita.')

@section('content')
    @php
        $daftarKamar = $kamars ?? \App\Models\Kamar::orderBy('no_kamar')->get();
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Header Tabel -->
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-bold text-slate-800 text-base">Daftar Kamar Wisma Kita</h2>
                <p class="text-xs text-slate-400 mt-0.5">Total {{ $daftarKamar->count() }} unit kamar terdaftar dalam sistem.</p>
            </div>

            <a href="{{ route('admin.kamar.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#148F96] to-cyan-600 hover:from-[#0F767C] hover:to-cyan-700 text-white text-xs font-bold shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Kamar
            </a>
        </div>

        <!-- Tabel Kamar -->
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100">
                        <th class="px-6 py-3.5 font-bold">No. Kamar</th>
                        <th class="px-6 py-3.5 font-bold">Tipe Kamar</th>
                        <th class="px-6 py-3.5 font-bold">Harga / Malam</th>
                        <th class="px-6 py-3.5 font-bold">Status</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse ($daftarKamar as $kamar)
                        @php
                            $nomor = $kamar->no_kamar ?? $kamar->nomor_kamar ?? '-';
                            $harga = $kamar->harga_per_malam ?? $kamar->harga ?? 0;
                            $isTerisi = strtolower(trim($kamar->status_kamar ?? '')) === 'terisi';
                        @endphp
                        <tr class="hover:bg-teal-50/25 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-[#0F767C] bg-teal-50 px-3 py-1 rounded-lg border border-teal-100 text-xs">
                                    {{ $nomor }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $kamar->tipe_kamar }}</td>
                            <td class="px-6 py-4 font-bold text-slate-700">Rp {{ number_format($harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if ($isTerisi)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Terisi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if ($isTerisi)
                                    <form action="{{ route('admin.kamar.kosongkan', $kamar->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#0F767C] text-xs font-bold transition">
                                            Kosongkan
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="inline-block px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 text-xs font-semibold transition">
                                    Edit
                                </a>

                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kamar {{ $nomor }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada data kamar yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
