@extends('layouts.admin')

@section('title', 'Edit Kamar')
@section('page_title', 'Edit Data Kamar')
@section('page_subtitle', 'Perbarui nomor kamar, tipe, tarif per malam, atau status ketersediaan unit.')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 p-6 md:p-8 shadow-2xs">
        @if ($errors->any())
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 px-4 py-3.5 rounded-xl mb-6 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Kamar</label>
                <input type="text" name="no_kamar" value="{{ old('no_kamar', $kamar->no_kamar) }}" required
                    placeholder="Contoh: 101 atau A-01"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-[#148F96]/20 focus:border-[#148F96] outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Tipe Kamar</label>
                <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" required
                    placeholder="Contoh: Deluxe / Standar / VIP"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-[#148F96]/20 focus:border-[#148F96] outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga per Malam (Rp)</label>
                <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}" required
                    min="0" placeholder="Contoh: 250000"
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-[#148F96]/20 focus:border-[#148F96] outline-none transition">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Status Kamar</label>
                <select name="status_kamar" required
                    class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-[#148F96]/20 focus:border-[#148F96] outline-none transition">
                    <option value="tersedia" {{ old('status_kamar', $kamar->status_kamar) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ old('status_kamar', $kamar->status_kamar) == 'terisi' ? 'selected' : '' }}>Terisi</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-5 border-t border-slate-100">
                <a href="{{ route('admin.kamar.index') }}"
                    class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold transition">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0F767C] to-[#148F96] hover:from-[#0c6267] hover:to-[#0F767C] text-white text-sm font-bold shadow-2xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
