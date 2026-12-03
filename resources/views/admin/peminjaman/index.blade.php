<x-admin-layout>
    <x-slot:title>Data Peminjaman - Sistem Perpustakaan</x-slot:title>

    <div class="flex flex-col flex-1 space-y-5">

        {{-- HEADER & TOMBOL AKSI --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-slate-100">Data Peminjaman</h1>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Kelola transaksi sirkulasi peminjaman buku</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('kiosk.index') }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 dark:bg-blue-500/10 hover:bg-blue-100 dark:hover:bg-blue-500/20 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="ph ph-desktop text-lg"></i> Kiosk Peminjaman
                </a>

                <a href="{{ route('denda.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 dark:bg-red-500/10 hover:bg-red-100 dark:hover:bg-red-500/20 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/30 rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="ph ph-receipt text-lg"></i> Denda
                </a>

                <a href="{{ route('peminjaman.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                    <i class="ph ph-plus-circle text-lg"></i> Pinjam
                </a>
            </div>
        </div>

        {{-- KARTU TABEL PEMINJAMAN --}}
        <div id="table-container" class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden flex-1 flex flex-col">

            {{-- Toolbar Filter & Pencarian --}}
            <div class="p-4 border-b border-gray-100 dark:border-slate-700 flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-3 bg-gray-50/50 dark:bg-slate-800/50">

                {{-- 4 Tab Filter Status (Ditulis Langsung Tanpa Array) --}}
                <div class="flex flex-wrap items-center gap-1 bg-gray-200/70 dark:bg-slate-900 p-1 rounded-xl w-fit">
                    <a href="{{ route('peminjaman.index', ['filter' => 'semua', 'search' => request('search')]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('filter', 'semua') === 'semua' ? 'bg-white dark:bg-slate-800 shadow-sm text-purple-600 dark:text-purple-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200' }}">
                        Semua
                    </a>

                    <a href="{{ route('peminjaman.index', ['filter' => 'dipinjam', 'search' => request('search')]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('filter', 'semua') === 'dipinjam' ? 'bg-white dark:bg-slate-800 shadow-sm text-amber-600 dark:text-amber-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200' }}">
                        Dipinjam
                    </a>

                    <a href="{{ route('peminjaman.index', ['filter' => 'terlambat', 'search' => request('search')]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('filter', 'semua') === 'terlambat' ? 'bg-white dark:bg-slate-800 shadow-sm text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200' }}">
                        Terlambat
                    </a>

                    <a href="{{ route('peminjaman.index', ['filter' => 'dikembalikan', 'search' => request('search')]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request('filter', 'semua') === 'dikembalikan' ? 'bg-white dark:bg-slate-800 shadow-sm text-emerald-600 dark:text-emerald-400' : 'text-gray-600 dark:text-slate-400 hover:text-gray-900 dark:hover:text-slate-200' }}">
                        Dikembalikan
                    </a>
                </div>

                {{-- Form Pencarian --}}
                <form action="{{ route('peminjaman.index') }}" method="GET" class="flex w-full lg:w-auto min-w-[280px]">
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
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

            {{-- Tabel Data --}}
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead class="bg-purple-50/50 dark:bg-slate-900/50 sticky top-0 z-10 border-b border-gray-200 dark:border-slate-700">
                        <tr class="text-gray-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-5 text-center w-14">No</th>
                            <th class="py-3.5 px-5">Peminjam</th>
                            <th class="py-3.5 px-5">Judul Buku</th>
                            <th class="py-3.5 px-5 text-center">Tgl Pinjam</th>
                            <th class="py-3.5 px-5 text-center">Batas Kembali</th>
                            <th class="py-3.5 px-5 text-center">Status</th>
                            <th class="py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-50 dark:divide-slate-700/50 text-sm">
                        @forelse($peminjamans as $pinjam)
                            @php
                                // 2 variabel singkat untuk mengecek kondisi baris ini
                                $statusAkurat  = strtolower(trim($pinjam->status_aktual));
                                $isRusakHilang = str_contains($pinjam->catatan ?? '', 'Kondisi: Rusak / Hilang');
                            @endphp

                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                {{-- No --}}
                                <td class="py-3.5 px-5 text-center font-medium text-gray-500 dark:text-slate-400">
                                    {{ $peminjamans->firstItem() + $loop->index }}
                                </td>

                                {{-- Peminjam --}}
                                <td class="py-3.5 px-5">
                                    <span class="font-bold text-gray-800 dark:text-slate-200 block">
                                        {{ $pinjam->anggota->nama_lengkap ?? 'Anggota Dihapus' }}
                                    </span>
                                    <span class="text-xs text-gray-400 dark:text-slate-500 font-mono">
                                        NIS: {{ $pinjam->anggota->nis ?? '-' }}
                                    </span>
                                </td>

                                {{-- Buku --}}
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        @if($pinjam->buku?->gambar_sampul)
                                            <img src="{{ asset('storage/' . $pinjam->buku->gambar_sampul) }}"
                                                 alt="Sampul {{ $pinjam->buku->judul }}"
                                                 onerror="this.onerror=null;this.src='https://placehold.co/40x56/f3f4f6/a1a1aa?text=X'"
                                                 class="w-10 h-14 object-cover rounded-lg shadow-sm border border-gray-200 dark:border-slate-600 shrink-0">
                                        @else
                                            <div class="w-10 h-14 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-500 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-500/20 shrink-0">
                                                <i class="ph ph-image text-xl"></i>
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <span class="font-bold text-gray-800 dark:text-slate-200 block line-clamp-1" title="{{ $pinjam->buku->judul ?? 'Buku Dihapus' }}">
                                                {{ $pinjam->buku->judul ?? 'Buku Dihapus' }}
                                            </span>
                                            <span class="text-[11px] text-gray-400 dark:text-slate-500 font-mono">
                                                ISBN: {{ $pinjam->buku->isbn ?? '-' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Tgl Pinjam --}}
                                <td class="py-3.5 px-5 text-center text-gray-600 dark:text-slate-300 font-medium">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }}
                                </td>

                                {{-- Batas Kembali --}}
                                <td class="py-3.5 px-5 text-center text-gray-600 dark:text-slate-300 font-medium">
                                    {{ \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->format('d/m/Y') }}
                                    @if($statusAkurat === 'terlambat')
                                        <span class="block text-red-600 dark:text-red-400 text-[10px] mt-0.5 font-bold">
                                            Telat {{ $pinjam->hari_terlambat }} Hari
                                        </span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="py-3.5 px-5 text-center">
                                    <div class="flex flex-col items-center justify-center gap-1">
                                        @if($statusAkurat === 'dipinjam')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Dipinjam
                                            </span>

                                        @elseif($statusAkurat === 'terlambat')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/20">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Terlambat
                                            </span>
                                            <span class="text-[10px] font-bold text-red-600 dark:text-red-400">
                                                Denda: Rp {{ number_format($pinjam->denda_berjalan, 0, ',', '.') }}
                                            </span>

                                        @elseif($statusAkurat === 'dikembalikan')
                                            @if($pinjam->status_denda === 'Belum Lunas')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/20" title="Denda belum dibayar">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Belum Lunas
                                                </span>
                                            @endif

                                            @if($isRusakHilang)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-500/20" title="Menunggu fisik buku pengganti">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Tunggu Buku Ganti
                                                </span>
                                            @endif

                                            @if($pinjam->status_denda !== 'Belum Lunas' && !$isRusakHilang)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai
                                                </span>
                                            @endif

                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] font-bold rounded-lg uppercase tracking-wider whitespace-nowrap bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 border-gray-200 dark:border-slate-600">
                                                {{ $pinjam->status_aktual }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- Aksi --}}
                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center p-1 bg-white dark:bg-slate-900/50 border border-gray-200 dark:border-slate-700 rounded-xl shadow-sm gap-1">

                                        {{-- Tombol Terima Buku Pengganti (muncul jika rusak/hilang) --}}
                                        @if($isRusakHilang)
                                            <form action="{{ route('peminjaman.terimaGanti', $pinjam->id) }}" method="POST" onsubmit="event.preventDefault(); konfirmasiTerimaGanti(this);">
                                                @csrf
                                                <button type="submit" class="p-1.5 text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/10 rounded-lg cursor-pointer" title="Terima Buku Fisik Pengganti">
                                                    <i class="ph ph-arrows-clockwise text-lg animate-spin-slow"></i>
                                                </button>
                                            </form>
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                        @endif

                                        {{-- Tombol Validasi Pengembalian (muncul jika masih dipinjam/terlambat) --}}
                                        @if($statusAkurat === 'dipinjam' || $statusAkurat === 'terlambat')
                                            <a href="{{ route('peminjaman.validasi', $pinjam->id) }}" class="p-1.5 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 rounded-lg" title="Validasi Pengembalian">
                                                <i class="ph ph-check-square-offset text-lg"></i>
                                            </a>
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                        @endif

                                        {{-- Tombol Lihat Detail --}}
                                        <a href="{{ route('peminjaman.show', $pinjam->id) }}" class="p-1.5 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 rounded-lg" title="Lihat Detail">
                                            <i class="ph ph-eye text-lg"></i>
                                        </a>

                                        {{-- Tombol Hapus (Khusus Admin) --}}
                                        @if(auth()->user()->isAdmin())
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                            <form action="{{ route('peminjaman.destroy', $pinjam->id) }}" method="POST" onsubmit="event.preventDefault(); konfirmasiHapusPeminjaman(this);">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg cursor-pointer" title="Hapus Transaksi (Admin)">
                                                    <i class="ph ph-trash text-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-14 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-20 h-20 rounded-full bg-purple-50 dark:bg-slate-700 border-4 border-white dark:border-slate-800 shadow-sm flex items-center justify-center mb-3">
                                            <i class="ph ph-handshake text-3xl text-purple-500 dark:text-slate-400"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-gray-800 dark:text-slate-200 mb-1">Belum Ada Transaksi</h3>
                                        <p class="text-sm text-gray-500 dark:text-slate-400">Pencarian tidak ditemukan atau data masih kosong.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div id="area-pagination" class="p-4 border-t border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-900/50 mt-auto">
                {{ $peminjamans->links() }}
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
    <script src="{{ asset('js/search-peminjaman.js') }}"></script>
    <script src="{{ asset('js/peminjaman-index.js') }}"></script>
</x-admin-layout>
