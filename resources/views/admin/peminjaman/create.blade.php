<x-admin-layout>
    <x-slot:title>Tambah Peminjaman - Sistem Perpustakaan</x-slot:title>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100">Proses Peminjaman</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Isi data peminjam di kiri, lalu pilih buku langsung dari katalog di sebelah kanan</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-3.5 py-1.5 rounded-xl text-sm font-medium shadow-sm">
            <i class="ph ph-arrow-left text-base"></i> Kembali
        </a>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST"
        x-data="window.formPeminjaman({
            semuaAnggota: @js($dataAnggota),
            kelasDipilih: @js(old('kelas_filter', '')),
            anggotaDipilih: @js((string) old('anggota_id', '')),
            maksBuku: {{ $maksBuku }},
            semuaBuku: @js($dataBuku),
            kategoriDipilih: @js(old('kategori_ddc', '')),
            bukuDipilihIds: @js($oldBukuIds),
        })"
        @submit="submitting = true">
        @csrf

        <template x-for="id in bukuDipilihIds" :key="'hidden-' + id">
            <input type="hidden" name="buku_id[]" :value="id">
        </template>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-xs">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- KOLOM KIRI -->
            <div class="lg:col-span-5 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-4 sm:p-5 space-y-3.5">
                <h2 class="text-sm font-bold text-gray-800 dark:text-slate-100 flex items-center gap-2 border-b border-gray-100 dark:border-slate-700 pb-2">
                    <i class="ph ph-clipboard-text text-purple-600 dark:text-purple-400 text-lg"></i> Data Peminjaman
                </h2>

                <div class="space-y-2.5 p-3 border border-purple-100 dark:border-purple-500/20 bg-purple-50/30 dark:bg-purple-500/10 rounded-xl">
                    <div>
                        <label for="kelas_filter" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1">1. Kelas Siswa <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="kelas_filter" name="kelas_filter" x-model="kelasDipilih" @change="anggotaDipilih = ''" class="appearance-none w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none text-sm text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 cursor-pointer" required>
                                <option value="" disabled>-- Pilih Kelas --</option>
                                <template x-for="kls in daftarKelas" :key="kls">
                                    <option :value="kls" :selected="kls === kelasDipilih" x-text="'Kelas ' + kls"></option>
                                </template>
                            </select>
                            <i class="ph ph-caret-down text-gray-500 dark:text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div>
                        <label for="anggota_id" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1">2. Nama Peminjam <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="anggota_id" name="anggota_id" x-model="anggotaDipilih" :disabled="!kelasDipilih" class="appearance-none w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none text-sm text-gray-800 dark:text-slate-200 disabled:bg-gray-100 dark:disabled:bg-slate-800 disabled:text-gray-400 disabled:cursor-not-allowed bg-white dark:bg-slate-900 cursor-pointer" required>
                                <option value="" disabled>-- Pilih Nama Siswa --</option>
                                <template x-for="anggota in anggotaDiKelas" :key="anggota.id">
                                    <option :value="anggota.id" :selected="anggota.id === anggotaDipilih" x-text="anggota.nama"></option>
                                </template>
                                <template x-if="kelasDipilih && anggotaDiKelas.length === 0">
                                    <option value="" disabled>-- Tidak ada siswa aktif di kelas ini --</option>
                                </template>
                            </select>
                            <i class="ph ph-caret-down text-gray-500 dark:text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1">Tanggal Pinjam</label>
                        <input type="text" value="{{ $tglPinjam }}" readonly class="w-full px-3.5 py-2 border border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800/80 rounded-xl text-sm font-semibold text-gray-700 dark:text-slate-300 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1">Batas Kembali ({{ $maksHari }} Hari)</label>
                        <input type="text" value="{{ $tglKembali }}" readonly class="w-full px-3.5 py-2 border border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800/80 rounded-xl text-sm font-semibold text-gray-700 dark:text-slate-300 cursor-not-allowed">
                    </div>
                </div>

                <div>
                    <label for="kategori_ddc" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1">3. Pilih Kategori DDC Buku <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="kategori_ddc" name="kategori_ddc" x-model="kategoriDipilih" class="appearance-none w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none text-sm text-gray-800 dark:text-slate-200 bg-gray-50 dark:bg-slate-900 cursor-pointer">
                            <option value="">- Pilih untuk Membuka Katalog -</option>
                            <option value="all">Semua Kategori</option>
                            <template x-for="kat in kategoriList" :key="kat.id">
                                <option :value="kat.id" :selected="kat.id === kategoriDipilih" x-text="kat.nama"></option>
                            </template>
                        </select>
                        <i class="ph ph-caret-down text-gray-500 dark:text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Buku Dipilih -->
                <div class="pt-3 border-t border-gray-100 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300">Buku yang Dipilih</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                            :class="bukuDipilihIds.length >= maksBuku ? 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300' : 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-300'"
                            x-text="bukuDipilihIds.length + ' / ' + maksBuku + ' Buku'"></span>
                    </div>

                    <div x-show="daftarBukuDipilih.length === 0" class="p-3 border border-dashed border-gray-300 dark:border-slate-600 rounded-xl text-center text-xs text-gray-400 dark:text-slate-500 bg-gray-50/50 dark:bg-slate-900/40">
                        Belum ada buku yang dipilih.
                    </div>

                    <div class="space-y-2 max-h-40 overflow-y-auto pr-0.5" x-show="daftarBukuDipilih.length > 0" x-cloak>
                        <template x-for="item in daftarBukuDipilih" :key="'selected-' + item.id">
                            <div class="flex items-center gap-2.5 p-2 bg-purple-50/60 dark:bg-purple-500/10 border border-purple-200 dark:border-purple-500/30 rounded-xl">
                                <template x-if="item.sampul">
                                    <img :src="item.sampul" :alt="item.judul" class="w-8 h-10 object-cover rounded-md border border-gray-200 dark:border-slate-600 shrink-0">
                                </template>
                                <template x-if="!item.sampul">
                                    <div class="w-8 h-10 rounded-md bg-white dark:bg-slate-800 text-purple-400 flex items-center justify-center border border-purple-100 dark:border-slate-700 shrink-0">
                                        <i class="ph ph-book-open text-sm"></i>
                                    </div>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-gray-800 dark:text-slate-100 truncate" x-text="item.judul"></p>
                                    <p class="text-[11px] font-mono text-purple-600 dark:text-purple-400" x-text="item.kode_buku"></p>
                                </div>
                                <button type="button" @click="hapusBuku(item.id)" class="p-1 text-red-500 hover:bg-red-100 dark:hover:bg-red-500/20 rounded-lg cursor-pointer" title="Hapus dari daftar">
                                    <i class="ph ph-x text-sm font-bold"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="pt-3 border-t border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-end gap-2.5">
                    <a href="{{ route('peminjaman.index') }}" class="w-full sm:w-auto text-center px-4 py-2 text-sm font-semibold text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700">Batal</a>
                    <button type="submit" :disabled="bukuDipilihIds.length === 0 || submitting" class="w-full sm:w-auto px-4 py-2 text-sm font-semibold text-white bg-purple-600 rounded-xl hover:bg-purple-700 disabled:bg-gray-300 dark:disabled:bg-slate-700 disabled:text-gray-500 disabled:cursor-not-allowed shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="ph ph-handshake text-base"></i>
                        <span x-text="submitting ? 'Memproses...' : 'Proses Peminjaman'">Proses Peminjaman</span>
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: KATALOG BUKU -->
            <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div class="p-4 border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-800/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-gray-800 dark:text-slate-100 flex items-center gap-2">
                            <i class="ph ph-books text-purple-600 dark:text-purple-400 text-lg"></i> Katalog Buku
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                            Kategori: <span class="font-semibold text-purple-600 dark:text-purple-400" x-text="labelKategoriAktif"></span>
                            <span x-show="bukuTampil.length > 0" x-text="' (' + bukuTampil.length + ' judul tersedia)'"></span>
                        </p>
                    </div>
                    <div class="relative w-full sm:w-60">
                        <i class="ph ph-magnifying-glass text-gray-400 dark:text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" x-model="cariBuku" placeholder="Cari..." class="w-full pl-9 pr-3 py-1.5 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 rounded-xl text-xs text-gray-700 dark:text-slate-200 focus:ring-2 focus:ring-purple-600 outline-none">
                    </div>
                </div>

                <div class="p-4 max-h-[460px] overflow-y-auto">
                    <div x-show="!kategoriDipilih && cariBuku.trim() === ''" class="py-14 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-purple-50 dark:bg-purple-500/10 text-purple-500 dark:text-purple-400 flex items-center justify-center mb-2.5 border border-purple-100 dark:border-purple-500/20">
                            <i class="ph ph-squares-four text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-slate-200">Pilih Kategori DDC Terlebih Dahulu</h3>
                    </div>

                    <div x-show="(kategoriDipilih || cariBuku.trim() !== '') && bukuTampil.length === 0" x-cloak class="py-14 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-100 dark:bg-slate-700 text-gray-400 flex items-center justify-center mb-2.5">
                            <i class="ph ph-book-open text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-slate-200 mb-1">Buku Tidak Ditemukan</h3>
                        <p class="text-xs text-gray-500 dark:text-slate-400">Tidak ada buku dengan stok tersedia pada kategori atau kata kunci ini.</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5" x-show="bukuTampil.length > 0" x-cloak>
                        <template x-for="buku in bukuTampil" :key="buku.id">
                            <div @click="toggleBuku(buku.id)"
                                class="group relative flex flex-col rounded-2xl border overflow-hidden transition-all select-none"
                                :class="isTerpilih(buku.id)
                                    ? 'border-purple-600 ring-2 ring-purple-500/30 bg-purple-50/40 dark:bg-purple-500/10 cursor-pointer shadow-md'
                                    : (bukuDipilihIds.length >= maksBuku
                                        ? 'border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/40 opacity-55 cursor-not-allowed'
                                        : 'border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 hover:border-purple-400 hover:shadow-md cursor-pointer')">

                                <div class="relative aspect-[3/4] w-full bg-gray-100 dark:bg-slate-800 overflow-hidden">
                                    <template x-if="buku.sampul">
                                        <img :src="buku.sampul" :alt="buku.judul" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </template>
                                    <template x-if="!buku.sampul">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 dark:text-slate-500 p-3 text-center">
                                            <i class="ph ph-book-open text-3xl mb-1"></i>
                                            <span class="text-[10px]">Tanpa Sampul</span>
                                        </div>
                                    </template>
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-black/70 text-white backdrop-blur-sm" x-text="'Stok: ' + buku.stok"></span>
                                    <div x-show="isTerpilih(buku.id)" class="absolute top-2 right-2 w-6 h-6 rounded-full bg-purple-600 text-white flex items-center justify-center shadow-md">
                                        <i class="ph ph-check text-xs font-bold"></i>
                                    </div>
                                </div>

                                <div class="p-2.5 flex flex-col flex-1 justify-between gap-1.5">
                                    <div>
                                        <span class="inline-block px-1.5 py-0.5 rounded bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-300 font-mono text-[10px] font-bold mb-1" x-text="buku.kode_buku"></span>
                                        <h3 class="text-xs font-bold text-gray-800 dark:text-slate-100 line-clamp-2 leading-snug" x-text="buku.judul" :title="buku.judul"></h3>
                                        <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate mt-0.5" x-text="buku.pengarang"></p>
                                    </div>
                                    <div class="pt-1.5 border-t border-gray-100 dark:border-slate-700/70 flex items-center justify-between text-[11px] font-bold">
                                        <span class="text-gray-400 dark:text-slate-500 truncate" x-text="buku.rak"></span>
                                        <span :class="isTerpilih(buku.id) ? 'text-purple-600 dark:text-purple-400' : 'text-gray-500 dark:text-slate-400 group-hover:text-purple-600'" x-text="isTerpilih(buku.id) ? 'Terpilih ✓' : '+ Pilih'"></span>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="{{ asset('js/peminjaman-create.js') }}"></script>
</x-admin-layout>
