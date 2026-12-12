<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Wisma Kita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

    @php
        $perluVerifikasi = \App\Models\Reservasi::where('status_reservasi', 'dikonfirmasi')->count();
        $komplainBaru = \App\Models\Komplain::where('status', 'menunggu')->count();
    @endphp

    <!-- Sidebar Kiri Seragam -->
    <aside
        class="w-64 bg-white border-r border-slate-200/80 hidden md:flex flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div>
            <!-- Brand Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0F767C] to-cyan-600 flex items-center justify-center text-white shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </div>
                <div>
                    <span class="font-extrabold text-slate-800 text-base tracking-tight block leading-none">Wisma
                        Kita</span>
                    <span class="text-[11px] font-semibold text-[#148F96] tracking-wide">Panel Administrator</span>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <div class="p-4 space-y-1.5">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-teal-50 to-cyan-50/70 text-[#0F767C] font-semibold border border-teal-100/80 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-[#148F96]' : 'text-slate-400' }}"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Dashboard
                    </span>
                    @if ($perluVerifikasi > 0)
                        <span class="bg-amber-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full">
                            {{ $perluVerifikasi }}
                        </span>
                    @endif
                </a>

                <!-- Data Kamar -->
                <a href="{{ route('admin.kamar.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.kamar.*') ? 'bg-gradient-to-r from-teal-50 to-cyan-50/70 text-[#0F767C] font-semibold border border-teal-100/80 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.kamar.*') ? 'text-[#148F96]' : 'text-slate-400' }}"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Data Kamar
                </a>

                <!-- Data Pelanggan -->
                <a href="{{ route('admin.pelanggan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.pelanggan.*') ? 'bg-gradient-to-r from-teal-50 to-cyan-50/70 text-[#0F767C] font-semibold border border-teal-100/80 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.pelanggan.*') ? 'text-[#148F96]' : 'text-slate-400' }}"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z">
                        </path>
                    </svg>
                    Data Pelanggan
                </a>

                <!-- Laporan Komplain -->
                <a href="{{ route('admin.komplain.index') }}"
                    class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.komplain.*') ? 'bg-gradient-to-r from-teal-50 to-cyan-50/70 text-[#0F767C] font-semibold border border-teal-100/80 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.komplain.*') ? 'text-[#148F96]' : 'text-slate-400' }}"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        Laporan Komplain
                    </span>
                    @if ($komplainBaru > 0)
                        <span class="bg-rose-500 text-white text-[11px] font-bold px-2 py-0.5 rounded-full">
                            {{ $komplainBaru }}
                        </span>
                    @endif
                </a>

                <!-- Laporan Pendapatan -->
                <a href="{{ route('admin.laporan.index') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs('admin.laporan.*') ? 'bg-gradient-to-r from-teal-50 to-cyan-50/70 text-[#0F767C] font-semibold border border-teal-100/80 shadow-2xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.laporan.*') ? 'text-[#148F96]' : 'text-slate-400' }}"
                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Laporan Pendapatan
                </a>
            </div>
        </div>

        <!-- Footer Sidebar / Keluar -->
        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl text-rose-600 bg-rose-50/70 hover:bg-rose-100 font-semibold text-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar Seragam -->
        <header
            class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-6 md:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
            <div>
                <h1 class="text-lg md:text-xl font-extrabold text-slate-800">@yield('page_title')</h1>
                <p class="text-xs text-slate-400 hidden sm:block">@yield('page_subtitle')</p>
            </div>

            <div class="flex items-center gap-3">
                <span
                    class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 text-xs font-medium">
                    <svg class="w-3.5 h-3.5 text-[#148F96]" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
                </span>

                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-[#148F96] to-cyan-600 text-white font-bold text-xs flex items-center justify-center shadow-2xs">
                        A
                    </div>
                    <span class="text-sm font-semibold text-slate-700">Halo, {{ Auth::user()->name ?? 'Admin' }}</span>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-6 md:p-8 max-w-7xl w-full mx-auto space-y-6 flex-grow">
            @if (session('success'))
                <div
                    class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-2xs flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="bg-rose-50 border-l-4 border-rose-500 text-rose-800 px-4 py-3.5 rounded-xl text-sm font-medium shadow-2xs">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>

</html>
