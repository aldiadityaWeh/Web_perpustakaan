<x-admin-layout>
    <x-slot:title>Dashboard - Sistem Perpustakaan</x-slot:title>

    @php
        $ringkasan = [
            [
                'route' => route('buku.index'),
                'label' => 'Stok Tersedia',
                'nilai' => number_format($totalBuku, 0, ',', '.'),
                'satuan' => 'Buku',
                'ikon' => asset('images/buku.png'),
                'bgIkon' => 'bg-blue-50 dark:bg-blue-500/10',
                'hover' => 'hover:border-purple-300 dark:hover:border-purple-500/50',
            ],
            [
                'route' => route('anggota.index'),
                'label' => 'Anggota Aktif',
                'nilai' => number_format($anggotaAktif, 0, ',', '.'),
                'satuan' => 'Siswa',
                'ikon' => asset('images/anggota.png'),
                'bgIkon' => 'bg-emerald-50 dark:bg-emerald-500/10',
                'hover' => 'hover:border-purple-300 dark:hover:border-purple-500/50',
            ],
            [
                'route' => route('pengembalian.index'),
                'label' => 'Dipinjam',
                'nilai' => number_format($sedangDipinjam, 0, ',', '.'),
                'satuan' => 'Buku',
                'ikon' => asset('images/peminjaman.png'),
                'bgIkon' => 'bg-amber-50 dark:bg-amber-500/10',
                'hover' => 'hover:border-purple-300 dark:hover:border-purple-500/50',
            ],
            [
                'route' => route('pengembalian.index'),
                'label' => 'Jatuh Tempo',
                'nilai' => number_format($jatuhTempo, 0, ',', '.'),
                'satuan' => 'Transaksi',
                'ikon' => asset('images/alert.png'),
                'bgIkon' => 'bg-red-50 dark:bg-red-500/10',
                'hover' => 'hover:border-red-300 dark:hover:border-red-500/50',
            ],
        ];
    @endphp

    <div class="w-full space-y-4">

        <!-- BARIS 1: HEADER -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100">
                    Selamat Datang, {{ Auth::user()->name ?? 'Administrator' }}
                </h1>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Ringkasan aktivitas perpustakaan Anda hari ini.</p>
            </div>
            <div class="bg-white dark:bg-slate-800 px-3.5 py-2 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 text-xs font-semibold text-gray-700 dark:text-slate-300 flex items-center gap-2 w-fit">
                <img src="{{ asset('images/kalender.png') }}" alt="Kalender" class="w-4 h-4 object-contain dark:opacity-80">
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>

        <!-- BARIS 2: 4 KARTU RINGKASAN -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($ringkasan as $item)
                <a href="{{ $item['route'] }}" class="group bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center gap-3.5 {{ $item['hover'] }} hover:shadow-md transition-all">
                    <div class="h-11 w-11 rounded-xl {{ $item['bgIkon'] }} flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ $item['ikon'] }}" alt="{{ $item['label'] }}" class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">{{ $item['label'] }}</p>
                        <h3 class="text-xl font-black text-gray-800 dark:text-slate-100 leading-tight mt-0.5">
                            {{ $item['nilai'] }}
                            <span class="text-xs font-medium text-gray-500 dark:text-slate-400">{{ $item['satuan'] }}</span>
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- BARIS 3: FITUR ALL & PERLU PERHATIAN -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-stretch">

            <!-- KIRI: AKSI CEPAT -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-5 flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm mb-3 flex items-center gap-2">
                    <i class="ph ph-lightning text-purple-600 dark:text-purple-400 text-base"></i> Fitur All
                </h3>

                <!-- Tombol Kiosk -->
                <a href="{{ route('kiosk.index') }}" target="_blank" class="group w-full mb-3 flex items-center justify-center gap-2 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-500/20 py-2.5 rounded-xl text-sm font-bold transition-all shadow-sm">
                    <img src="{{ asset('images/Monitor.png') }}" alt="Kiosk" class="w-6 h-6 object-contain group-hover:scale-110 transition-transform dark:opacity-90">
                    Buka Kiosk
                </a>

                <!-- Grid Menu Cepat -->
                <div class="grid grid-cols-2 gap-2.5 flex-1">
                    <a href="{{ route('peminjaman.create') }}" class="group flex flex-col items-center justify-center gap-1.5 p-3 bg-purple-50 dark:bg-purple-500/10 hover:bg-purple-100 dark:hover:bg-purple-500/20 text-purple-700 dark:text-purple-400 rounded-xl border border-purple-100 dark:border-purple-500/20 transition-all text-center">
                        <img src="{{ asset('images/peminjaman.png') }}" alt="Pinjam" class="w-6 h-6 object-contain group-hover:scale-110 transition-transform dark:opacity-90">
                        <span class="text-xs font-semibold">Peminjaman Baru</span>
                    </a>

                    <a href="{{ route('pengembalian.index') }}" class="group flex flex-col items-center justify-center gap-1.5 p-3 bg-indigo-50 dark:bg-indigo-500/10 hover:bg-indigo-100 dark:hover:bg-indigo-500/20 text-indigo-700 dark:text-indigo-400 rounded-xl border border-indigo-100 dark:border-indigo-500/20 transition-all text-center">
                        <img src="{{ asset('images/pengembalian.png') }}" alt="Kembali" class="w-6 h-6 object-contain group-hover:scale-110 transition-transform dark:opacity-90">
                        <span class="text-xs font-semibold">Pengembalian</span>
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('buku.create') }}" class="group flex flex-col items-center justify-center gap-1.5 p-3 bg-emerald-50 dark:bg-emerald-500/10 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 rounded-xl border border-emerald-100 dark:border-emerald-500/20 transition-all text-center">
                            <img src="{{ asset('images/buku.png') }}" alt="Buku" class="w-6 h-6 object-contain group-hover:scale-110 transition-transform dark:opacity-90">
                            <span class="text-xs font-semibold">Tambah Buku</span>
                        </a>

                        <a href="{{ route('anggota.create') }}" class="group flex flex-col items-center justify-center gap-1.5 p-3 bg-amber-50 dark:bg-amber-500/10 hover:bg-amber-100 dark:hover:bg-amber-500/20 text-amber-700 dark:text-amber-400 rounded-xl border border-amber-100 dark:border-amber-500/20 transition-all text-center">
                            <img src="{{ asset('images/anggota-plus.png') }}" alt="Anggota" class="w-6 h-6 object-contain group-hover:scale-110 transition-transform dark:opacity-90">
                            <span class="text-xs font-semibold">Tambah Anggota</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- KANAN: PERLU PERHATIAN -->
            <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col overflow-hidden">
                <div class="px-5 py-3.5 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center bg-gray-50/50 dark:bg-slate-800/50">
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm">Perlu Perhatian</h3>
                        <p class="text-xs text-gray-500 dark:text-slate-400">Buku yang jatuh tempo hari ini atau terlambat</p>
                    </div>
                    <a href="{{ route('pengembalian.index') }}" class="text-xs font-bold text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-500/10 hover:bg-purple-100 dark:hover:bg-purple-500/20 px-3 py-1.5 rounded-lg transition-colors shrink-0">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto overflow-y-auto max-h-[260px]">
                    <table class="w-full text-left border-collapse">
                        <thead class="sticky top-0 z-10 bg-white dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700">
                            <tr class="text-gray-400 dark:text-slate-500 text-[10px] font-bold uppercase tracking-wider">
                                <th class="py-2.5 px-4">Peminjam</th>
                                <th class="py-2.5 px-4">Buku</th>
                                <th class="py-2.5 px-4 whitespace-nowrap">Batas Kembali</th>
                                <th class="py-2.5 px-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs sm:text-sm divide-y divide-gray-50 dark:divide-slate-700/50">
                            @forelse($perluPerhatian as $trx)
                                @php
                                    $tglJatuhTempo = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                                    $isTerlambat = $hariIni->greaterThan($tglJatuhTempo);
                                @endphp
                                <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                    <td class="py-3 px-4 font-bold text-gray-800 dark:text-slate-200 whitespace-nowrap">
                                        {{ $trx->anggota->nama_lengkap ?? 'Anggota Dihapus' }}
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-gray-700 dark:text-slate-300">
                                        <p class="line-clamp-1" title="{{ $trx->buku->judul ?? 'Buku Dihapus' }}">
                                            {{ $trx->buku->judul ?? 'Buku Dihapus' }}
                                        </p>
                                    </td>
                                    <td class="py-3 px-4 text-gray-600 dark:text-slate-400 font-medium text-xs whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap">
                                        @if($isTerlambat)
                                            <span class="inline-block px-2.5 py-0.5 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-[10px] font-bold rounded-lg uppercase tracking-wider">Terlambat</span>
                                        @else
                                            <span class="inline-block px-2.5 py-0.5 bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400 text-[10px] font-bold rounded-lg uppercase tracking-wider">Hari Ini</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400 dark:text-slate-500">
                                            <i class="ph ph-check-circle text-3xl mb-1.5 text-emerald-400 dark:text-emerald-500/70"></i>
                                            <p class="text-xs sm:text-sm font-medium">Semua aman! Tidak ada transaksi jatuh tempo.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-admin-layout>
