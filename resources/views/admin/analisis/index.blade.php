<x-admin-layout>
    <x-slot:title>Analisis Perpustakaan - Sistem Perpustakaan</x-slot:title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @php
        $periodeTeks = \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d M') . ' - ' . \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y');

        // Data 4 kartu ringkasan agar HTML lebih rapi & mudah dibaca
        $ringkasan = [
            [
                'judul' => 'Total Transaksi',
                'nilai' => $totalTransaksi,
                'satuan' => '',
                'ket' => $periodeTeks,
                'ikon' => 'ph-arrows-left-right',
                'warnaIkon' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400',
                'warnaKet' => 'text-blue-500 dark:text-blue-400',
            ],
            [
                'judul' => 'Rata-rata / Hari',
                'nilai' => $rataPinjam,
                'satuan' => 'Buku',
                'ket' => 'Sesuai rentang tanggal',
                'ikon' => 'ph-chart-bar',
                'warnaIkon' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
                'warnaKet' => 'text-emerald-500 dark:text-emerald-400',
            ],
            [
                'judul' => 'Buku Terlambat',
                'nilai' => $bukuTerlambat,
                'satuan' => '',
                'ket' => $bukuTerlambat > 0 ? 'Perlu ditindaklanjuti!' : 'Tidak ada tunggakan',
                'ikon' => 'ph-bell-ringing',
                'warnaIkon' => 'bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400',
                'warnaKet' => $bukuTerlambat > 0 ? 'text-red-500 dark:text-red-400' : 'text-gray-400 dark:text-slate-500',
            ],
            [
                'judul' => 'Anggota Aktif',
                'nilai' => $persenAnggota . '%',
                'satuan' => '',
                'ket' => 'Siswa pernah meminjam',
                'ikon' => 'ph-users',
                'warnaIkon' => 'bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400',
                'warnaKet' => 'text-gray-400 dark:text-slate-500',
            ],
        ];

        // Mapping warna badge status transaksi
        $warnaStatus = [
            'dipinjam'     => 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400',
            'dikembalikan' => 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400',
            'terlambat'    => 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400',
        ];

        // Mapping warna peringkat piala (Top 1 - 3)
        $warnaPiala = [
            0 => 'bg-gradient-to-br from-amber-200 to-amber-400 dark:from-amber-500 dark:to-amber-600 text-amber-900 dark:text-white',
            1 => 'bg-gradient-to-br from-gray-200 to-gray-300 dark:from-slate-600 dark:to-slate-500 text-gray-700 dark:text-slate-100',
            2 => 'bg-gradient-to-br from-orange-200 to-orange-300 dark:from-orange-700 dark:to-orange-600 text-orange-900 dark:text-orange-50',
        ];
    @endphp

    <div class="w-full space-y-3">
        <!-- BARIS 1: HEADER & FILTER TANGGAL -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-2.5">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100">Analisis Perpustakaan</h1>
                <p class="text-xs text-gray-500 dark:text-slate-400">Statistik, tren peminjaman, dan performa perpustakaan secara real-time</p>
            </div>

            <form action="{{ route('analisis.index') }}" method="GET"
                x-data="{ startDate: '{{ $startDate }}', endDate: '{{ $endDate }}' }"
                class="bg-white dark:bg-slate-800 px-2.5 py-1.5 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-wrap items-center gap-2 w-fit">
                <div class="flex items-center gap-1.5 px-1">
                    <i class="ph ph-calendar-blank text-gray-400 dark:text-slate-500"></i>
                    <input type="date" name="start_date" x-model="startDate"
                        @change="if(endDate < startDate) endDate = startDate"
                        class="text-xs font-medium text-gray-700 dark:text-slate-200 bg-transparent outline-none cursor-pointer [color-scheme:light] dark:[color-scheme:dark]" required>
                </div>
                <span class="text-gray-300 dark:text-slate-600 font-bold">-</span>
                <div class="flex items-center px-1">
                    <input type="date" name="end_date" x-model="endDate" :min="startDate"
                        class="text-xs font-medium text-gray-700 dark:text-slate-200 bg-transparent outline-none cursor-pointer [color-scheme:light] dark:[color-scheme:dark]" required>
                </div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="ph ph-funnel"></i> Filter
                </button>
            </form>
        </div>

        <!-- BARIS 2: 4 KARTU RINGKASAN -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($ringkasan as $item)
                <div class="bg-white dark:bg-slate-800 rounded-2xl px-4 py-3 shadow-sm border border-gray-100 dark:border-slate-700 hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <p class="text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider truncate">{{ $item['judul'] }}</p>
                        <div class="h-7 w-7 rounded-lg {{ $item['warnaIkon'] }} flex items-center justify-center text-base shrink-0">
                            <i class="ph {{ $item['ikon'] }}"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-gray-800 dark:text-slate-100 leading-tight">
                        {{ $item['nilai'] }}
                        @if($item['satuan'])
                            <span class="text-xs font-normal text-gray-400 dark:text-slate-500">{{ $item['satuan'] }}</span>
                        @endif
                    </h3>
                    <p class="text-[11px] {{ $item['warnaKet'] }} mt-0.5 font-medium truncate">{{ $item['ket'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- BARIS 3: GRAFIK PEMINJAMAN & KATEGORI -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
            <!-- Line Chart -->
            <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm">Grafik Peminjaman</h3>
                    <span class="text-[11px] text-gray-400 dark:text-slate-500">{{ $periodeTeks }}</span>
                </div>
                <div class="relative w-full h-[165px]">
                    <canvas id="lineChartPeminjaman"></canvas>
                </div>
            </div>

            <!-- Donut Chart -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm mb-2">Koleksi per Kategori</h3>
                <div class="relative w-full h-[165px] flex items-center justify-center">
                    @if(count($dataKategori) > 0)
                        <canvas id="donutChartKategori"></canvas>
                    @else
                        <p class="text-xs text-gray-400 dark:text-slate-500">Belum ada data buku.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- BARIS 4: PEMINJAMAN TERBARU & BUKU POPULER -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
            <!-- Peminjaman Terbaru -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm mb-2.5">Peminjaman Terbaru</h3>

                <div class="space-y-2 max-h-[145px] overflow-y-auto pr-1 flex-1">
                    @forelse($peminjamanTerbaru as $trx)
                        @php
                            $statusTampil = $trx->status_aktual ?? $trx->status;
                            $status = strtolower(trim($statusTampil));
                        @endphp
                        <div class="flex items-center justify-between gap-3 px-3 py-2 bg-gray-50/80 dark:bg-slate-900/50 rounded-xl border border-gray-100/60 dark:border-slate-700/50">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-800 dark:text-slate-200 truncate">{{ $trx->buku->judul ?? 'Buku Dihapus' }}</p>
                                <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate">{{ $trx->anggota->nama_lengkap ?? 'Anggota Dihapus' }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-lg uppercase tracking-wider shrink-0 {{ $warnaStatus[$status] ?? 'bg-gray-100 dark:bg-slate-700 text-gray-600 dark:text-slate-300' }}">
                                {{ $statusTampil }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 dark:text-slate-500 text-center py-6">Belum ada transaksi peminjaman.</p>
                    @endforelse
                </div>

                @if($peminjamanTerbaru->hasPages())
                    <div class="analisis-pagination mt-2.5 pt-2 border-t border-gray-100 dark:border-slate-700">
                        {{ $peminjamanTerbaru->links() }}
                    </div>
                @endif
            </div>

            <!-- Buku Populer -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                <div class="flex items-center gap-1.5 mb-2.5">
                    <i class="ph-fill ph-trophy text-amber-500 text-base"></i>
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-sm">Buku Paling Populer</h3>
                </div>

                <div class="space-y-2 max-h-[185px] overflow-y-auto pr-1">
                    @forelse($bukuPopuler as $index => $populer)
                        @php
                            $classPiala = $warnaPiala[$index] ?? 'bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 border border-purple-100 dark:border-purple-500/20';
                        @endphp
                        <div class="flex items-center justify-between gap-3 px-3 py-2 bg-gray-50/80 dark:bg-slate-900/50 rounded-xl border border-gray-100/60 dark:border-slate-700/50">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shadow-sm shrink-0 {{ $classPiala }}" title="Peringkat #{{ $index + 1 }}">
                                    <i class="{{ $index < 3 ? 'ph-fill' : 'ph' }} ph-trophy text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-gray-800 dark:text-slate-200 truncate">{{ $populer->buku->judul ?? 'Buku Dihapus' }}</p>
                                    <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate">
                                        <span class="font-semibold text-purple-600 dark:text-purple-400">Top {{ $index + 1 }}</span> &bull;
                                        {{ $populer->buku?->nama_kategori ? $populer->buku->kategori . ' - ' . $populer->buku->nama_kategori : ucfirst($populer->buku?->kategori ?? '-') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-xs font-black text-gray-800 dark:text-slate-200">{{ $populer->total_pinjam }}x</p>
                                <p class="text-[9px] text-gray-400 dark:text-slate-500 uppercase">pinjam</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 dark:text-slate-500 text-center py-6">Belum ada statistik buku.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <style>
        .analisis-pagination nav svg { width: 1rem; height: 1rem; }
        .analisis-pagination nav p { margin: 0; font-size: 0.7rem; }
        .dark .analisis-pagination nav span[aria-disabled="true"] span { background-color: #1e293b; border-color: #334155; color: #64748b; }
        .dark .analisis-pagination nav span[aria-current="page"] span { background-color: #3b82f6; border-color: #3b82f6; color: white; }
        .dark .analisis-pagination nav a { background-color: #1e293b; border-color: #334155; color: #cbd5e1; }
        .dark .analisis-pagination nav a:hover { background-color: #334155; color: white; }
    </style>

    <script>
        window.analisisData = {
            chartDates: @js($chartDates),
            chartData: @js($chartData),
            labelKategori: @js($labelKategori),
            dataKategori: @js($dataKategori)
        };
    </script>
    <script src="{{ asset('js/chart-analisis.js') }}"></script>
</x-admin-layout>
