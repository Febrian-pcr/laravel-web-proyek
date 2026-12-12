@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Daftar akun tamu terdaftar beserta riwayat jumlah reservasi di Wisma Kita.')

@section('content')
    @php
        $daftarPelanggan = $pelanggans ?? $users ?? \App\Models\User::where('role', 'pelanggan')->latest()->get();
    @endphp

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <!-- Header Tabel -->
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-800 text-base">Daftar Akun Pelanggan Terdaftar</h2>
                <p class="text-xs text-slate-400 mt-0.5">Total {{ $daftarPelanggan->count() }} pelanggan aktif.</p>
            </div>
        </div>

        <!-- Tabel Pelanggan -->
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead>
                    <tr class="text-[11px] uppercase tracking-wider text-slate-400 bg-slate-50/80 border-b border-slate-100">
                        <th class="px-6 py-3.5 font-bold">ID</th>
                        <th class="px-6 py-3.5 font-bold">Nama Pelanggan</th>
                        <th class="px-6 py-3.5 font-bold">Email</th>
                        <th class="px-6 py-3.5 font-bold">Bergabung</th>
                        <th class="px-6 py-3.5 font-bold">Total Pesanan</th>
                        <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse ($daftarPelanggan as $item)
                        @php
                            $jumlahPesanan = $item->reservasis_count ?? \App\Models\Reservasi::where('user_id', $item->id)->count();
                        @endphp
                        <tr class="hover:bg-teal-50/25 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg text-xs">
                                    #USR-{{ $item->id }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $item->name ?? $item->nama ?? 'Pelanggan' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->email }}</td>
                            <td class="px-6 py-4 text-slate-500 text-xs">
                                {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 text-[#0F767C] border border-teal-100 text-xs font-bold">
                                    {{ $jumlahPesanan }} Pesanan
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.pelanggan.show', $item->id) }}" class="inline-block px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#0F767C] text-xs font-semibold transition">
                                    Detail
                                </a>

                                <form action="{{ route('admin.pelanggan.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pelanggan ini?')">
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
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada pelanggan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
