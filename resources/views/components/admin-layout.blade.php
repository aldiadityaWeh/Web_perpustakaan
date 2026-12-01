<!DOCTYPE html>
@php
    $pengaturanLayout = \App\Models\Pengaturan::aktif();
    $namaSekolah      = $pengaturanLayout?->nama_sekolah ?: 'SDN 6 Ciseureuh';
    $navBase          = 'flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors';
    $navActive        = 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400 font-semibold';
    $navIdle          = 'text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700/50 hover:text-gray-900 dark:hover:text-slate-200';
@endphp
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Perpustakaan' }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' };
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { transition: background-color 0.3s ease, color 0.3s ease; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-gray-50 dark:bg-slate-900 text-gray-800 dark:text-slate-200 font-sans antialiased overflow-hidden">

    <!-- TOAST NOTIFIKASI GLOBAL -->
    <x-toast />

    <!-- WRAPPER UTAMA -->
    <div x-data="{ desktopOpen: true, mobileOpen: false }" class="flex h-screen w-full relative">

        <!-- BACKDROP OVERLAY MOBILE -->
        <div
            x-show="mobileOpen"
            x-cloak
            @click="mobileOpen = false"
            x-transition.opacity
            class="fixed inset-0 bg-black/60 z-30 lg:hidden backdrop-blur-sm"
        ></div>

        <!-- SIDEBAR -->
        <aside
            class="bg-white dark:bg-slate-800 border-r border-gray-200 dark:border-slate-700 flex flex-col transition-all duration-300 ease-in-out shrink-0 shadow-sm z-40 fixed lg:static inset-y-0 left-0"
            :class="{
                'w-64': desktopOpen,
                'w-20': !desktopOpen,
                '-translate-x-full lg:translate-x-0': !mobileOpen,
                'translate-x-0 w-64': mobileOpen
            }"
        >
            <!-- Sidebar Header -->
            <div class="p-4 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between gap-3 h-16 shrink-0">
                <div class="flex items-center gap-3 overflow-hidden min-w-0">
                    <div class="h-10 w-10 rounded-full bg-white dark:bg-slate-700 flex items-center justify-center shrink-0 overflow-hidden shadow-sm border border-gray-100 dark:border-slate-600">
                        <img src="{{ asset('images/sd.png') }}" alt="Logo Sekolah" class="w-full h-full object-contain p-0.5">
                    </div>

                    <div x-show="desktopOpen || mobileOpen" x-transition.opacity class="overflow-hidden min-w-0">
                        <p class="font-bold text-sm text-gray-800 dark:text-slate-100 leading-none truncate">Perpustakaan</p>
                        <p class="text-xs text-gray-400 dark:text-slate-400 mt-1 truncate" title="{{ $namaSekolah }}">{{ $namaSekolah }}</p>
                    </div>
                </div>
                <button type="button" @click="mobileOpen = false" class="lg:hidden text-gray-400 hover:text-gray-600 dark:hover:text-white cursor-pointer" title="Tutup Menu">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-4 px-3 flex flex-col gap-1 no-scrollbar">

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" title="Dashboard" class="{{ $navBase }} {{ request()->routeIs('dashboard') ? $navActive : $navIdle }}">
                    <i class="ph ph-squares-four text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Dashboard</span>
                </a>

                <!-- Manajemen Data -->
                <div x-show="desktopOpen || mobileOpen" class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mt-4 mb-1 px-3">Manajemen Data</div>

                <a href="{{ route('buku.index') }}" title="Data Buku" class="{{ $navBase }} {{ request()->routeIs('buku.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-book text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Data Buku</span>
                </a>
                <a href="{{ route('anggota.index') }}" title="Data Anggota" class="{{ $navBase }} {{ request()->routeIs('anggota.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-users text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Data Anggota</span>
                </a>

                <!-- Sirkulasi & Kas -->
                <div x-show="desktopOpen || mobileOpen" class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mt-4 mb-1 px-3">Sirkulasi & Kas</div>

                <a href="{{ route('peminjaman.index') }}" title="Peminjaman" class="{{ $navBase }} {{ request()->routeIs('peminjaman.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-handshake text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Peminjaman</span>
                </a>
                <a href="{{ route('pengembalian.index') }}" title="Pengembalian" class="{{ $navBase }} {{ request()->routeIs('pengembalian.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-clock-counter-clockwise text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Pengembalian</span>
                </a>
                <a href="{{ route('transaksi.index') }}" title="Kas Denda" class="{{ $navBase }} {{ request()->routeIs('transaksi.*', 'denda.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-wallet text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Kas Denda</span>
                </a>

                <!-- Laporan & Analisis -->
                <div x-show="desktopOpen || mobileOpen" class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mt-4 mb-1 px-3">Laporan & Analisis</div>

                <a href="{{ route('analisis.index') }}" title="Analisis Perpustakaan" class="{{ $navBase }} {{ request()->routeIs('analisis.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-chart-pie-slice text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Analisis Perpustakaan</span>
                </a>
                <a href="{{ route('laporan.index') }}" title="Laporan Cetak" class="{{ $navBase }} {{ request()->routeIs('laporan.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-printer text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Laporan Cetak</span>
                </a>

                <!-- Manajemen Sistem -->
                <div x-show="desktopOpen || mobileOpen" class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mt-4 mb-1 px-3">Manajemen Sistem</div>

                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('pengaturan.index') }}" title="Pengaturan" class="{{ $navBase }} {{ request()->routeIs('pengaturan.*') ? $navActive : $navIdle }}">
                        <i class="ph ph-gear text-2xl shrink-0"></i>
                        <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Pengaturan</span>
                    </a>
                @endif

                <a href="{{ route('profil.index') }}" title="Profil Saya" class="{{ $navBase }} {{ request()->routeIs('profil.*') ? $navActive : $navIdle }}">
                    <i class="ph ph-user-circle text-2xl shrink-0"></i>
                    <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap">Profil Saya</span>
                </a>
            </nav>

            <!-- TOMBOL LOGOUT STATIS DI BAWAH -->
            <div class="p-2 border-t border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800/80 shrink-0 transition-colors">
                <form method="POST" action="{{ route('logout') }}" id="form-logout" class="m-0 p-0">
                    @csrf
                    <button type="button" onclick="konfirmasiKeluar()" title="Log Out" class="group w-full flex items-center justify-center gap-2 px-2 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 hover:border-red-500 hover:bg-red-500 dark:hover:bg-red-600 hover:shadow-sm text-gray-700 dark:text-slate-200 hover:text-white font-bold transition-all duration-300 focus:outline-none cursor-pointer">
                        <i class="ph ph-sign-out text-xl text-red-500 dark:text-red-400 group-hover:text-white group-hover:translate-x-1 transition-all shrink-0"></i>
                        <span x-show="desktopOpen || mobileOpen" x-transition.opacity class="whitespace-nowrap tracking-wide text-sm">Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col overflow-hidden w-full relative">

            <!-- Topbar -->
            <header class="h-16 bg-[#7c3aed] dark:bg-slate-950 text-white flex items-center justify-between px-4 sm:px-6 shadow-md z-10 shrink-0 border-b border-transparent dark:border-slate-800 transition-colors duration-300">
                <div class="flex items-center gap-3 sm:gap-4">
                    <button type="button"
                        @click="if (window.innerWidth >= 1024) { desktopOpen = !desktopOpen; } else { mobileOpen = !mobileOpen; }"
                        class="text-white hover:bg-white/20 dark:hover:bg-slate-800 p-2 rounded-lg transition-colors focus:outline-none cursor-pointer" title="Toggle Menu">
                        <i class="ph ph-list text-2xl"></i>
                    </button>
                    <span class="font-bold text-base sm:text-lg tracking-wide flex items-center gap-2 truncate">
                        Sistem Perpustakaan
                    </span>
                </div>

                <!-- Right Header -->
                <div class="flex items-center gap-4 sm:gap-6">
                    <!-- TOMBOL DARK MODE -->
                    <button type="button" @click="darkMode = !darkMode" class="text-white/80 hover:text-white p-2 rounded-lg hover:bg-white/10 dark:hover:bg-slate-800 transition-colors focus:outline-none flex items-center justify-center transform hover:scale-110 cursor-pointer" title="Ganti Mode Tema">
                        <i class="ph text-2xl transition-all" :class="darkMode ? 'ph-sun-dim text-amber-400' : 'ph-moon-stars'"></i>
                    </button>
                </div>
            </header>

            <!-- Page Content (Slot) -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50/50 dark:bg-slate-900/50 p-4 sm:p-6 transition-colors duration-300">
                {{ $slot }}
            </main>
        </div>

    </div>

    <!-- SCRIPT SWEETALERT UNTUK LOGOUT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function konfirmasiKeluar() {
            const isDark = document.documentElement.classList.contains('dark');

            Swal.fire({
                title: 'Keluar Aplikasi?',
                text: 'Anda akan mengakhiri sesi dan harus login kembali nanti.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: isDark ? '#334155' : '#6b7280',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                background: isDark ? '#1e293b' : '#ffffff',
                color: isDark ? '#f8fafc' : '#1e293b',
                customClass: {
                    popup: 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
                    confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
                    cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm text-white'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-logout').submit();
                }
            });
        }
    </script>
</body>
</html>
