<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Wisma Kita Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F4F6F8] text-slate-800 antialiased flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex-shrink-0 h-full flex flex-col z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-[#148F96]">Wisma Kita Admin</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium transition">Dasbor</a>
            <a href="{{ route('admin.kamar.index') }}"
                class="flex items-center gap-3 px-4 py-3 bg-teal-50 text-[#148F96] rounded-lg font-medium transition">Kelola
                Kamar</a>
            <a href="{{ route('admin.pelanggan.index') }}"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium transition">Pelanggan</a>
            @php
                $komplainBaru = \App\Models\Komplain::where('status', 'menunggu')->count();
            @endphp
            <a href="{{ route('admin.komplain.index') }}"
                class="flex items-center justify-between px-4 py-3 text-slate-600 hover:bg-gray-50 rounded-lg font-medium">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    Laporan Komplain
                </span>
                @if ($komplainBaru > 0)
                    <span class="bg-rose-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                        {{ $komplainBaru }}
                    </span>
                @endif
            </a>
        </nav>
        <div class="p-4 border-t border-gray-100 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full min-w-0">
        <header class="h-16 bg-white border-b border-gray-100 flex items-center px-8 flex-shrink-0">
            <h2 class="text-xl font-bold text-slate-800">Edit Data Kamar</h2>
        </header>

        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden p-8">
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kamar</label>
                        <input type="text" name="no_kamar" value="{{ old('no_kamar', $kamar->no_kamar) }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#148F96] focus:border-[#148F96] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tipe Kamar</label>
                        <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#148F96] focus:border-[#148F96] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Harga per Malam (Rp)</label>
                        <input type="number" name="harga_per_malam"
                            value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}" required min="0"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#148F96] focus:border-[#148F96] outline-none transition">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Status Kamar</label>
                        <select name="status_kamar" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-[#148F96] focus:border-[#148F96] outline-none transition bg-white">
                            <option value="tersedia"
                                {{ old('status_kamar', $kamar->status_kamar) == 'tersedia' ? 'selected' : '' }}>
                                Tersedia</option>
                            <option value="terisi"
                                {{ old('status_kamar', $kamar->status_kamar) == 'terisi' ? 'selected' : '' }}>Terisi
                            </option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.kamar.index') }}"
                            class="px-5 py-2 text-slate-600 font-medium hover:bg-gray-100 rounded-lg transition">Batal</a>
                        <button type="submit"
                            class="bg-[#148F96] text-white px-5 py-2 rounded-lg font-semibold hover:bg-[#0F767C] transition shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>

</html>
