<x-admin-layout>
    <x-slot:title>Data Buku - Sistem Perpustakaan</x-slot:title>

    @php
        $kategoriLabel = [
            '000' => 'Komputer & Informasi', '100' => 'Filsafat & Psikologi', '200' => 'Agama',
            '300' => 'Ilmu Sosial', '400' => 'Bahasa', '500' => 'Sains & Matematika',
            '600' => 'Teknologi Terapan', '700' => 'Seni & Olahraga', '800' => 'Kesusastraan', '900' => 'Sejarah & Geografi',
        ];
    @endphp

    <div x-data="{ modalCetak: false, modalDetail: false, modalHapus: false, detail: {}, hapusUrl: '' }"
         class="flex flex-col flex-1 space-y-4">

        <!-- HEADER & TOMBOL AKSI -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100">Data Buku</h1>
                    <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 px-2.5 py-1 rounded-lg text-xs font-bold border border-blue-200 dark:border-blue-500/20">
                        <img src="{{ asset('images/buku.png') }}" alt="Ikon Buku" class="w-3.5 h-3.5 object-contain shrink-0">
                        Stok Buku: {{ number_format(\App\Models\Buku::sum('stok'), 0, ',', '.') }} Buku
                    </span>
                </div>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Kelola inventaris koleksi buku perpustakaan</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <button @click="modalCetak = true" type="button"
                    class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-xl text-sm font-medium shadow-sm cursor-pointer">
                    <i class="ph ph-printer text-lg"></i> Cetak Label
                </button>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('buku.create') }}"
                       class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-xl text-sm font-medium shadow-sm">
                        <i class="ph ph-plus text-lg"></i> Tambah Buku
                    </a>
                @endif
            </div>
        </div>

        <!-- TABEL & PENCARIAN -->
        <div id="table-container-buku" class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden flex-1 flex flex-col">

            <!-- Toolbar Pencarian -->
            <div class="p-3.5 border-b border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row justify-between items-center gap-3 bg-gray-50/50 dark:bg-slate-800/50">
                <h2 class="text-sm font-bold text-gray-600 dark:text-slate-300 hidden sm:block">Daftar Inventaris Buku</h2>

                <form id="searchFormBuku" data-url="{{ route('buku.index') }}" action="{{ route('buku.index') }}" method="GET" class="flex w-full sm:w-auto min-w-[280px]">
                    <div class="relative flex-1">
                        <i class="ph ph-magnifying-glass text-gray-400 dark:text-slate-500 text-lg absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="searchInputBuku" name="search" value="{{ request('search') }}" autocomplete="off" placeholder="Ketik pencarian..."
                               class="pl-10 pr-3 w-full py-2 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 border-r-0 rounded-l-lg focus:ring-2 focus:ring-purple-600 outline-none text-sm text-gray-700 dark:text-slate-200 placeholder-gray-400">
                    </div>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-r-lg font-medium text-sm border border-purple-600 shrink-0 flex items-center gap-2 cursor-pointer">
                        <span id="searchLabelBuku">Cari</span>
                        <i id="loadingSpinnerBuku" class="ph ph-spinner-gap animate-spin hidden text-base"></i>
                    </button>
                </form>
            </div>

            <!-- Isi Tabel -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse min-w-[850px]">
                    <thead class="bg-purple-50 dark:bg-slate-900/50 sticky top-0 z-10 border-b border-gray-200 dark:border-slate-700">
                        <tr class="text-gray-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-5 w-14 text-center">No</th>
                            <th class="py-3.5 px-5 whitespace-nowrap">Kode Buku</th>
                            <th class="py-3.5 px-5">Judul Buku</th>
                            <th class="py-3.5 px-5">Kategori</th>
                            <th class="py-3.5 px-5">Stok</th>
                            <th class="py-3.5 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-50 dark:divide-slate-700/50 text-sm">
                        @forelse($bukus as $buku)
                            @php $sampulUrl = $buku->gambar_sampul ? asset('storage/' . $buku->gambar_sampul) : ''; @endphp

                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="py-3.5 px-5 text-gray-500 dark:text-slate-400 font-medium text-center">
                                    {{ $bukus->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 bg-purple-50 dark:bg-purple-500/10 text-purple-700 dark:text-purple-300 font-mono text-xs font-bold rounded-md border border-purple-100 dark:border-purple-500/20">
                                        {{ $buku->kode_buku ?? '-' }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-5">
                                    <button type="button"
                                        data-judul="{{ $buku->judul }}"
                                        data-pengarang="{{ $buku->pengarang }}"
                                        data-kode="{{ $buku->kode_buku ?? '-' }}"
                                        data-ddc="{{ $buku->ddc ?: $buku->kategori }}"
                                        data-isbn="{{ $buku->isbn ?? '-' }}"
                                        data-penerbit="{{ $buku->penerbit ?? '-' }}"
                                        data-tahun="{{ $buku->tahun_terbit ?? '-' }}"
                                        data-rak="{{ $buku->rak ?? '-' }}"
                                        data-stok="{{ $buku->stok }}"
                                        data-sampul="{{ $sampulUrl }}"
                                        @click="detail = { ...$el.dataset }; modalDetail = true"
                                        class="flex items-center gap-3 text-left group cursor-pointer" title="Lihat Detail Cepat">

                                        @if($sampulUrl)
                                            <img src="{{ $sampulUrl }}" alt="Sampul" onerror="this.onerror=null;this.src='https://placehold.co/40x56/f3f4f6/a1a1aa?text=X'"
                                                 class="w-10 h-14 object-cover rounded-lg shadow-sm border border-gray-200 dark:border-slate-600 shrink-0 group-hover:opacity-80">
                                        @else
                                            <div class="w-10 h-14 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-500 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-500/20 shrink-0 group-hover:opacity-80">
                                                <i class="ph ph-image text-xl"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <span class="font-bold text-gray-800 dark:text-slate-200 group-hover:text-purple-600 dark:group-hover:text-purple-400 block">{{ $buku->judul }}</span>
                                            <span class="text-xs text-gray-400 dark:text-slate-500">Pengarang: {{ $buku->pengarang }}</span>
                                        </div>
                                    </button>
                                </td>

                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 text-[11px] font-bold rounded-md whitespace-nowrap border border-gray-200 dark:border-slate-600">
                                        {{ $kategoriLabel[$buku->kategori] ?? ucfirst($buku->kategori) }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-5 font-bold text-gray-800 dark:text-slate-200 whitespace-nowrap">
                                    {{ $buku->stok }} <span class="text-xs font-normal text-gray-400 dark:text-slate-500">Pcs</span>
                                </td>

                                <td class="py-3.5 px-5 text-center">
                                    <div class="inline-flex items-center p-1 bg-white dark:bg-slate-900/50 border border-gray-200 dark:border-slate-700 rounded-xl shadow-sm gap-1">
                                        <a href="{{ route('buku.show', $buku->id) }}" class="p-1.5 text-teal-600 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-500/10 rounded-lg" title="Lihat Detail">
                                            <i class="ph ph-eye text-lg"></i>
                                        </a>

                                        @if(auth()->user()->role === 'admin')
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                            <a href="{{ route('buku.edit', $buku->id) }}" class="p-1.5 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 rounded-lg" title="Edit">
                                                <i class="ph ph-pencil-simple text-lg"></i>
                                            </a>
                                            <div class="w-px h-4 bg-gray-200 dark:bg-slate-700"></div>
                                            <button type="button" data-url="{{ route('buku.destroy', $buku->id) }}"
                                                @click="hapusUrl = $el.dataset.url; modalHapus = true"
                                                class="p-1.5 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg cursor-pointer" title="Hapus">
                                                <i class="ph ph-trash text-lg"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <i class="ph ph-book text-4xl text-blue-400 dark:text-slate-500 mb-2 block"></i>
                                    <h3 class="text-base font-bold text-gray-800 dark:text-slate-200">Data Buku Tidak Ditemukan</h3>
                                    <p class="text-sm text-gray-500 dark:text-slate-400">Pencarian tidak cocok dengan buku manapun.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="area-pagination" class="p-3.5 border-t border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-900/50 mt-auto">
                {{ $bukus->onEachSide(1)->links() }}
            </div>
        </div>

        <!-- MODAL 1: CETAK LABEL PER KATEGORI -->
        <div x-show="modalCetak" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div @click.away="modalCetak = false" class="bg-white dark:bg-slate-800 rounded-2xl p-6 w-full max-w-sm shadow-xl border dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-slate-100 text-base mb-1">Cetak Label Buku</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mb-4">Pilih kategori DDC yang akan dicetak massal.</p>

                <form action="{{ route('buku.cetakMassal') }}" method="GET" target="_blank" @submit="modalCetak = false">
                    <select name="kategori" required class="w-full text-sm text-gray-700 dark:text-slate-200 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-600 rounded-lg px-3 py-2.5 mb-5 outline-none focus:border-purple-600 cursor-pointer">
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @forelse($kategoriTersedia ?? [] as $kategori)
                            <option value="{{ $kategori }}">{{ isset($kategoriLabel[$kategori]) ? $kategori . ' - ' . $kategoriLabel[$kategori] : 'Kategori ' . $kategori }}</option>
                        @empty
                            <option value="" disabled>Belum ada buku di database</option>
                        @endforelse
                    </select>
                    <div class="flex justify-end gap-2.5">
                        <button @click="modalCetak = false" type="button" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-xl cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-xl flex items-center gap-2 cursor-pointer">
                            <i class="ph ph-printer"></i> Cetak Label
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: QUICK VIEW DETAIL BUKU -->
        <div x-show="modalDetail" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
            <div @click.away="modalDetail = false" class="relative bg-white dark:bg-slate-800 rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden border dark:border-slate-700 max-h-[90vh] flex flex-col">
                <div class="px-5 py-3.5 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center bg-gray-50/50 dark:bg-slate-800/50">
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 flex items-center gap-2 text-sm">
                        <i class="ph ph-info text-purple-600 dark:text-purple-400 text-lg"></i> Detail Cepat
                    </h3>
                    <button @click="modalDetail = false" type="button" class="text-gray-400 hover:text-red-500 p-1 rounded-lg cursor-pointer">
                        <i class="ph ph-x text-lg"></i>
                    </button>
                </div>

                <div class="p-5 overflow-y-auto flex flex-col sm:flex-row gap-5">
                    <div class="w-full sm:w-44 flex flex-col items-center shrink-0">
                        <template x-if="detail.sampul">
                            <img :src="detail.sampul" :alt="detail.judul" class="w-full aspect-[2/3] object-cover rounded-xl shadow-md border border-gray-200 dark:border-slate-600">
                        </template>
                        <template x-if="!detail.sampul">
                            <div class="w-full aspect-[2/3] bg-gray-50 dark:bg-slate-700 rounded-xl flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-200 dark:border-slate-600">
                                <i class="ph ph-book-open text-4xl mb-1"></i>
                                <span class="text-xs">Tanpa Sampul</span>
                            </div>
                        </template>

                        <div class="mt-3 w-full bg-gray-50 dark:bg-slate-700/50 border border-gray-100 dark:border-slate-600 rounded-xl p-2.5 text-center">
                            <p class="text-[10px] font-bold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Stok Saat Ini</p>
                            <p class="text-xl font-black" :class="Number(detail.stok) > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400'">
                                <span x-text="detail.stok"></span> <span class="text-xs font-normal">Pcs</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex-1 space-y-4">
                        <div>
                            <div class="flex flex-wrap gap-1.5 mb-2">
                                <span class="px-2.5 py-0.5 bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400 text-[10px] font-bold rounded-md uppercase border border-purple-200 dark:border-purple-500/30" x-text="'DDC: ' + detail.ddc"></span>
                                <span class="px-2.5 py-0.5 bg-blue-50 dark:bg-blue-500/15 text-blue-700 dark:text-blue-300 text-[10px] font-bold font-mono rounded-md border border-blue-200 dark:border-blue-500/30" x-text="'Kode: ' + detail.kode"></span>
                            </div>
                            <h2 class="text-xl font-extrabold text-gray-900 dark:text-slate-100 leading-tight" x-text="detail.judul"></h2>
                            <p class="text-sm text-gray-600 dark:text-slate-400 mt-1 flex items-center gap-1.5">
                                <i class="ph ph-pen-nib"></i> <span x-text="detail.pengarang"></span>
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3.5 pt-3.5 border-t border-gray-100 dark:border-slate-700 text-sm">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">ISBN</p>
                                <p class="font-bold text-gray-800 dark:text-slate-200 font-mono" x-text="detail.isbn"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Penerbit</p>
                                <p class="font-bold text-gray-800 dark:text-slate-200" x-text="detail.penerbit"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Tahun</p>
                                <p class="font-bold text-gray-800 dark:text-slate-200" x-text="detail.tahun"></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Rak</p>
                                <p class="font-bold text-gray-800 dark:text-slate-200 flex items-center gap-1">
                                    <i class="ph ph-books text-purple-500"></i> <span x-text="detail.rak"></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL 3: KONFIRMASI HAPUS BUKU -->
        <div x-show="modalHapus" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div @click.away="modalHapus = false" class="bg-white dark:bg-slate-800 rounded-2xl p-6 w-full max-w-sm shadow-xl border dark:border-slate-700">
                <h3 class="font-bold text-gray-900 dark:text-slate-100 text-base mb-1">Hapus Buku?</h3>
                <p class="text-xs text-gray-500 dark:text-slate-400 mb-5">Data buku ini akan dihapus permanen.</p>

                <div class="flex justify-end gap-2.5">
                    <button @click="modalHapus = false" type="button" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-xl cursor-pointer">Batal</button>
                    <form :action="hapusUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 rounded-xl cursor-pointer">Ya, Hapus</button>
                    </form>
                </div>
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

    <script src="{{ asset('js/search-buku.js') }}"></script>
</x-admin-layout>
