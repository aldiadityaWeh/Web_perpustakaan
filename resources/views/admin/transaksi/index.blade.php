<x-admin-layout>
    <x-slot:title>Kas Denda - Sistem Perpustakaan</x-slot:title>

    <div class="flex flex-col flex-1 space-y-4">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100">Kas Denda Perpustakaan</h1>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Laporan pemasukan dari denda keterlambatan dan kerusakan buku</p>
            </div>

            <a href="{{ route('denda.index') }}"
               class="inline-flex items-center gap-2 bg-red-50 dark:bg-red-500/10 hover:bg-red-100 dark:hover:bg-red-500/20 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/30 px-4 py-2 rounded-xl text-sm font-semibold shadow-sm transition shrink-0">
                <i class="ph ph-receipt text-lg"></i> Riwayat Tagihan
            </a>
        </div>

        <!-- KARTU TOTAL KAS -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-4 sm:p-5 shadow-md text-white flex items-center gap-4 relative overflow-hidden">
            <i class="ph ph-wallet absolute -right-3 -bottom-5 text-[100px] text-white opacity-10"></i>
            <div class="bg-white/20 p-3 rounded-xl backdrop-blur-sm shrink-0 border border-white/30">
                <i class="ph ph-money text-3xl text-white"></i>
            </div>
            <div class="relative z-10">
                <p class="text-purple-100 text-xs font-bold tracking-wider uppercase mb-0.5">Total Pemasukan Kas Denda (Lunas)</p>
                <h2 class="text-2xl sm:text-3xl font-black tracking-tight">
                    Rp {{ number_format($totalKas, 0, ',', '.') }}
                </h2>
            </div>
        </div>

        <!-- TABEL RIWAYAT KAS -->
        <div id="table-container" class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden flex-1 flex flex-col">

            <!-- Toolbar Pencarian -->
            <div class="p-3.5 border-b border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row justify-between items-center gap-3 bg-gray-50/50 dark:bg-slate-800/50">
                <h2 class="text-sm font-bold text-gray-600 dark:text-slate-300 hidden sm:block">Riwayat Pemasukan Kas</h2>

                <form id="searchForm" action="{{ route('transaksi.index') }}" method="GET" class="flex w-full sm:w-auto min-w-[280px]">
                    <div class="relative flex-1">
                        <i class="ph ph-magnifying-glass text-gray-400 dark:text-slate-500 text-lg absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="searchInput" name="search" value="{{ request('search') }}" autocomplete="off" placeholder="Ketik pencarian..."
                               class="pl-10 pr-3 w-full py-2 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 border-r-0 rounded-l-lg focus:ring-2 focus:ring-purple-600 outline-none text-sm text-gray-700 dark:text-slate-200 placeholder-gray-400">
                    </div>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-r-lg font-medium text-sm border border-purple-600 shrink-0 cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Isi Tabel -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[850px]">
                    <thead class="bg-purple-50/50 dark:bg-slate-900/50 sticky top-0 z-10 border-b border-gray-200 dark:border-slate-700">
                        <tr class="text-gray-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-5 text-center w-14">No</th>
                            <th class="py-3.5 px-5">ID & Waktu Masuk</th>
                            <th class="py-3.5 px-5">Identitas Pembayar</th>
                            <th class="py-3.5 px-5">Keterangan Denda</th>
                            <th class="py-3.5 px-5 text-right">Nominal Masuk</th>
                            <th class="py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-50 dark:divide-slate-700/50 text-sm">
                        @forelse($transaksis as $trx)
                            @php
                                $nomorUrut = $transaksis->firstItem() + $loop->index;
                                $kodeTrx   = 'TRX-' . str_pad($trx->id, 4, '0', STR_PAD_LEFT);
                                $waktu = $trx->updated_at ? \Carbon\Carbon::parse($trx->updated_at)->timezone('Asia/Jakarta')->locale('id') : null;
                                $sebab     = filled($trx->catatan) ? $trx->catatan : 'Terlambat';
                            @endphp

                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                <!-- No -->
                                <td class="py-3.5 px-5 text-center font-medium text-gray-500 dark:text-slate-400">
                                    {{ $nomorUrut }}
                                </td>

                                <!-- ID & Waktu -->
                                <td class="py-3.5 px-5 text-gray-600 dark:text-slate-300">
                                    <span class="inline-block px-2 py-0.5 bg-purple-50 dark:bg-purple-500/10 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-500/20 rounded text-[10px] font-mono font-bold mb-0.5">
                                        {{ $kodeTrx }}
                                    </span>
                                    <span class="font-semibold block text-xs">{{ $waktu ? $waktu->translatedFormat('d M Y') : '-' }}</span>
                                    @if($waktu)
                                        <span class="text-[10px] text-gray-400 dark:text-slate-500">{{ $waktu->format('H:i') }} WIB</span>
                                    @endif
                                </td>

                                <!-- Siswa -->
                                <td class="py-3.5 px-5">
                                    <span class="font-bold text-gray-800 dark:text-slate-200 block">{{ $trx->anggota->nama_lengkap ?? 'Anggota Dihapus' }}</span>
                                    <span class="text-xs text-gray-500 dark:text-slate-400 font-mono">NIS: {{ $trx->anggota->nis ?? '-' }}</span>
                                </td>

                                <!-- Keterangan -->
                                <td class="py-3.5 px-5">
                                    <div class="text-xs text-gray-600 dark:text-slate-300 max-w-xs space-y-0.5">
                                        <div class="truncate" title="{{ $trx->buku->judul ?? '-' }}">
                                            <span class="font-medium text-gray-800 dark:text-slate-200">Buku:</span>
                                            {{ $trx->buku->judul ?? 'Buku Dihapus' }}
                                        </div>
                                        <div class="truncate" title="{{ $sebab }}">
                                            <span class="font-medium text-gray-800 dark:text-slate-200">Sebab:</span>
                                            <span class="text-red-500 dark:text-red-400 font-bold">{{ $sebab }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Nominal -->
                                <td class="py-3.5 px-5 text-right font-black text-emerald-600 dark:text-emerald-400 text-base whitespace-nowrap">
                                    + Rp {{ number_format($trx->denda, 0, ',', '.') }}
                                </td>

                                <!-- Aksi -->
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center p-1 bg-white dark:bg-slate-900/50 border border-gray-200 dark:border-slate-700 rounded-xl shadow-sm gap-1">
                                        <a href="{{ route('peminjaman.show', $trx->id) }}" class="p-1.5 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 rounded-lg" title="Lihat Detail Transaksi">
                                            <i class="ph ph-eye text-lg"></i>
                                        </a>

                                        @if(auth()->user()->isAdmin())
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                            <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" onsubmit="event.preventDefault(); konfirmasiHapusKas(this);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg cursor-pointer" title="Hapus Riwayat Kas (Admin)">
                                                    <i class="ph ph-trash text-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 rounded-full bg-purple-50 dark:bg-slate-700 border-4 border-white dark:border-slate-800 shadow-sm flex items-center justify-center mb-3">
                                            <i class="ph ph-receipt text-3xl text-purple-500 dark:text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-gray-800 dark:text-slate-200 mb-1">Belum Ada Transaksi</h3>
                                        <p class="text-sm text-gray-500 dark:text-slate-400">Pencarian tidak ditemukan atau kas denda masih kosong.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="area-pagination" class="p-3.5 border-t border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-900/50 mt-auto">
                {{ $transaksis->links() }}
            </div>
        </div>
    </div>

    <style>
        #area-pagination nav svg { width: 1.25rem; height: 1.25rem; display: inline-block; }
        #area-pagination nav p { margin: 0; }
        .dark #area-pagination nav span[aria-disabled="true"] span { background-color: #1e293b; border-color: #334155; color: #64748b; }
        .dark #area-pagination nav span[aria-current="page"] span { background-color: #3b82f6; border-color: #3b82f6; color: white; }
        .dark #area-pagination nav a { background-color: #1e293b; border-color: #334155; color: #cbd5e1; }
        .dark #area-pagination nav a:hover { background-color: #334155; color: white; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/search-transaksi.js') }}"></script>
    <script src="{{ asset('js/transaksi-index.js') }}"></script>
</x-admin-layout>
