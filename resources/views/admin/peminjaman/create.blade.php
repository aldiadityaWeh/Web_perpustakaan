<x-admin-layout>
    <x-slot:title>
        Tambah Peminjaman - Sistem Perpustakaan
    </x-slot:title>

    @php
        $dataAnggota = $anggotas->map(fn($a) => [
            'id' => (string) $a->id,
            'nama' => $a->nama_lengkap,
            'kelas' => $a->kelas,
        ])->values();

        $dataBuku = $bukus->map(fn($b) => [
            'id' => (string) $b->id,
            'judul' => $b->judul,
            'kode_buku' => $b->kode_buku ?? '-',
            'pengarang' => $b->pengarang ?? '-',
            'stok' => (int) $b->stok,
            'kategori' => (string) $b->kategori,
            'ddc' => $b->ddc ?: (string) $b->kategori,
            'rak' => $b->rak ?? '-',
            'sampul' => $b->gambar_sampul ? asset('storage/' . $b->gambar_sampul) : null,
        ])->values();

        $oldBukuIds = collect(old('buku_id', []))->map(fn($id) => (string) $id)->values();
    @endphp

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Proses Peminjaman</h1>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-1 transition-colors">Isi data peminjam di kiri, lalu pilih buku langsung dari katalog di sebelah kanan</p>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-4 py-2 rounded-xl font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
            <i class="ph ph-arrow-left text-lg"></i>
            Kembali
        </a>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST"
        x-data="{
            semuaAnggota: @js($dataAnggota),
            kelasDipilih: @js(old('kelas_filter', '')),
            anggotaDipilih: @js((string) old('anggota_id', '')),
            daftarKelas: ['1A','1B','1C','2A','2B','2C','3A','3B','3C','4A','4B','4C','5A','5B','5C','6A','6B','6C'],

            maksBuku: {{ $pengaturan->maksimal_buku_pinjam ?? 3 }},
            semuaBuku: @js($dataBuku),
            kategoriDipilih: @js(old('kategori_ddc', '')),
            cariBuku: '',
            bukuDipilihIds: @js($oldBukuIds),

            kategoriList: [
                { id: '000', nama: '000 - Komputer, Informasi & Referensi' },
                { id: '100', nama: '100 - Filsafat & Psikologi' },
                { id: '200', nama: '200 - Agama' },
                { id: '300', nama: '300 - Ilmu Sosial' },
                { id: '400', nama: '400 - Bahasa' },
                { id: '500', nama: '500 - Sains & Matematika' },
                { id: '600', nama: '600 - Teknologi & Ilmu Terapan' },
                { id: '700', nama: '700 - Seni, Hiburan & Olahraga' },
                { id: '800', nama: '800 - Kesusastraan (Sastra)' },
                { id: '900', nama: '900 - Sejarah & Geografi' }
            ],

            get anggotaDiKelas() {
                return this.semuaAnggota.filter(a => a.kelas === this.kelasDipilih);
            },

            get bukuTampil() {
                const q = this.cariBuku.trim().toLowerCase();
                if (!this.kategoriDipilih && !q) return [];
                return this.semuaBuku.filter(b => {
                    const cocokKategori = !this.kategoriDipilih || this.kategoriDipilih === 'all' || b.kategori === this.kategoriDipilih;
                    const cocokCari = !q ||
                        b.judul.toLowerCase().includes(q) ||
                        b.kode_buku.toLowerCase().includes(q) ||
                        b.pengarang.toLowerCase().includes(q) ||
                        b.ddc.toLowerCase().includes(q);
                    return cocokKategori && cocokCari;
                });
            },

            get daftarBukuDipilih() {
                return this.bukuDipilihIds
                    .map(id => this.semuaBuku.find(b => b.id === String(id)))
                    .filter(Boolean);
            },

            get labelKategoriAktif() {
                if (this.kategoriDipilih === 'all') return 'Semua Kategori DDC';
                const kat = this.kategoriList.find(k => k.id === this.kategoriDipilih);
                return kat ? kat.nama : 'Belum Memilih DDC';
            },

            isTerpilih(id) {
                return this.bukuDipilihIds.includes(String(id));
            },

            toggleBuku(id) {
                const strId = String(id);
                if (this.isTerpilih(strId)) {
                    this.bukuDipilihIds = this.bukuDipilihIds.filter(item => item !== strId);
                } else if (this.bukuDipilihIds.length < this.maksBuku) {
                    this.bukuDipilihIds.push(strId);
                }
            },

            hapusBuku(id) {
                this.bukuDipilihIds = this.bukuDipilihIds.filter(item => item !== String(id));
            }
        }">
        @csrf

        <!-- Input tersembunyi untuk mengirim daftar buku_id[] ke PeminjamanController -->
        <template x-for="id in bukuDipilihIds" :key="'hidden-' + id">
            <input type="hidden" name="buku_id[]" :value="id">
        </template>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-sm transition-colors">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI: FORM DATA PEMINJAMAN & KERANJANG BUKU -->
            <div class="lg:col-span-5 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 p-6 space-y-5 transition-colors">
                <div class="border-b border-gray-100 dark:border-slate-700 pb-3">
                    <h2 class="text-base font-bold text-gray-800 dark:text-slate-100 flex items-center gap-2">
                        <i class="ph ph-clipboard-text text-purple-600 dark:text-purple-400 text-xl"></i>
                        Data Peminjaman
                    </h2>
                </div>

                <!-- 1. Kelas & Nama Peminjam (Tanpa NIS) -->
                <div class="space-y-4 p-4 border border-purple-100 dark:border-purple-500/20 bg-purple-50/30 dark:bg-purple-500/10 rounded-xl transition-colors">
                    <div>
                        <label for="kelas_filter" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1.5">1. Kelas Siswa <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="kelas_filter" name="kelas_filter" x-model="kelasDipilih" @change="anggotaDipilih = ''" class="appearance-none w-full px-3.5 py-2.5 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition text-sm text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 cursor-pointer" required>
                                <option value="" disabled>-- Pilih Kelas --</option>
                                <template x-for="kls in daftarKelas" :key="kls">
                                    <option :value="kls" :selected="kls === kelasDipilih" x-text="'Kelas ' + kls"></option>
                                </template>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="anggota_id" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1.5">2. Nama Peminjam <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="anggota_id" name="anggota_id" x-model="anggotaDipilih" :disabled="!kelasDipilih" class="appearance-none w-full px-3.5 py-2.5 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition text-sm text-gray-800 dark:text-slate-200 disabled:bg-gray-100 dark:disabled:bg-slate-800 disabled:text-gray-400 dark:disabled:text-slate-500 disabled:cursor-not-allowed bg-white dark:bg-slate-900 cursor-pointer" required>
                                <option value="" disabled>-- Pilih Nama Siswa --</option>
                                <template x-for="anggota in anggotaDiKelas" :key="anggota.id">
                                    <option :value="anggota.id" :selected="anggota.id === anggotaDipilih" x-text="anggota.nama"></option>
                                </template>
                                <template x-if="kelasDipilih && anggotaDiKelas.length === 0">
                                    <option value="" disabled>-- Tidak ada siswa aktif di kelas ini --</option>
                                </template>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Tanggal Pinjam & Kembali (Statis dari Pengaturan) -->
                @php
                    $maksHari = (int) ($pengaturan->maksimal_hari_pinjam ?? 7);
                    $tglPinjamOtomatis = \Carbon\Carbon::today();
                    $tglKembaliOtomatis = \Carbon\Carbon::today()->addDays($maksHari);
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1.5">
                            Tanggal Pinjam
                        </label>
                        <input type="text" value="{{ $tglPinjamOtomatis->translatedFormat('d M Y') }}" readonly
                            class="w-full px-3.5 py-2.5 border border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800/80 rounded-xl outline-none text-sm font-semibold text-gray-700 dark:text-slate-300 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1.5">
                            Batas Kembali ({{ $maksHari }} Hari)
                        </label>
                        <input type="text" value="{{ $tglKembaliOtomatis->translatedFormat('d M Y') }}" readonly
                            class="w-full px-3.5 py-2.5 border border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800/80 rounded-xl outline-none text-sm font-semibold text-gray-700 dark:text-slate-300 cursor-not-allowed">
                    </div>
                </div>

                <!-- 3. Pilih Kategori DDC (Memfilter Katalog di Sebelah Kanan) -->
                <div>
                    <label for="kategori_ddc" class="block text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300 mb-1.5">3. Pilih Kategori DDC Buku <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select id="kategori_ddc" name="kategori_ddc" x-model="kategoriDipilih" class="appearance-none w-full px-3.5 py-2.5 border border-gray-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition text-sm text-gray-800 dark:text-slate-200 bg-gray-50 dark:bg-slate-900 cursor-pointer">
                            <option value="">- Pilih untuk Membuka Katalog -</option>
                            <option value="all">Semua Kategori</option>
                            <template x-for="kat in kategoriList" :key="kat.id">
                                <option :value="kat.id" :selected="kat.id === kategoriDipilih" x-text="kat.nama"></option>
                            </template>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                            <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                        </div>
                    </div>
                </div>

                <!-- 4. Daftar Buku yang Sudah Dipilih -->
                <div class="pt-4 border-t border-gray-100 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-gray-600 dark:text-slate-300">Buku yang Dipilih</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                              :class="bukuDipilihIds.length >= maksBuku ? 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300' : 'bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-300'"
                              x-text="bukuDipilihIds.length + ' / ' + maksBuku + ' Buku'"></span>
                    </div>

                    <!-- Kosong -->
                    <template x-if="daftarBukuDipilih.length === 0">
                        <div class="p-4 border border-dashed border-gray-300 dark:border-slate-600 rounded-xl text-center text-xs text-gray-400 dark:text-slate-500 bg-gray-50/50 dark:bg-slate-900/40">
                            Belum ada buku yang dipilih.
                        </div>
                    </template>

                    <!-- List Buku Terpilih -->
                    <div class="space-y-2.5" x-show="daftarBukuDipilih.length > 0">
                        <template x-for="item in daftarBukuDipilih" :key="'selected-' + item.id">
                            <div class="flex items-center gap-3 p-2.5 bg-purple-50/60 dark:bg-purple-500/10 border border-purple-200 dark:border-purple-500/30 rounded-xl">
                                <template x-if="item.sampul">
                                    <img :src="item.sampul" :alt="item.judul" class="w-9 h-12 object-cover rounded-md border border-gray-200 dark:border-slate-600 shrink-0">
                                </template>
                                <template x-if="!item.sampul">
                                    <div class="w-9 h-12 rounded-md bg-white dark:bg-slate-800 text-purple-400 flex items-center justify-center border border-purple-100 dark:border-slate-700 shrink-0">
                                        <i class="ph ph-book-open text-base"></i>
                                    </div>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-bold text-gray-800 dark:text-slate-100 truncate" x-text="item.judul"></p>
                                    <p class="text-[11px] font-mono text-purple-600 dark:text-purple-400" x-text="item.kode_buku"></p>
                                </div>
                                <button type="button" @click="hapusBuku(item.id)" class="p-1.5 text-red-500 hover:bg-red-100 dark:hover:bg-red-500/20 rounded-lg transition-colors cursor-pointer" title="Hapus dari daftar">
                                    <i class="ph ph-x text-base font-bold"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="pt-4 border-t border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('peminjaman.index') }}" class="w-full sm:w-auto text-center px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                        Batal
                    </a>
                    <button type="submit" :disabled="bukuDipilihIds.length === 0" class="w-full sm:w-auto px-5 py-2.5 text-sm font-semibold text-white bg-purple-600 rounded-xl hover:bg-purple-700 disabled:bg-gray-300 dark:disabled:bg-slate-700 disabled:text-gray-500 disabled:cursor-not-allowed transition-colors shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="ph ph-handshake text-lg"></i>
                        Proses Peminjaman
                    </button>
                </div>
            </div>

            <!-- KOLOM KANAN: KATALOG BUKU VISUAL SESUAI DDC -->
            <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">
                <!-- Header Katalog & Pencarian Cepat -->
                <div class="p-5 border-b border-gray-100 dark:border-slate-700 bg-gray-50/50 dark:bg-slate-800/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 dark:text-slate-100 flex items-center gap-2">
                            <i class="ph ph-books text-purple-600 dark:text-purple-400 text-xl"></i>
                            Katalog Buku
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                            Kategori: <span class="font-semibold text-purple-600 dark:text-purple-400" x-text="labelKategoriAktif"></span>
                            <span x-show="bukuTampil.length > 0" x-text="' (' + bukuTampil.length + ' judul tersedia)'"></span>
                        </p>
                    </div>

                    <div class="relative w-full sm:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="ph ph-magnifying-glass text-gray-400 dark:text-slate-500"></i>
                        </div>
                        <input type="text" x-model="cariBuku" placeholder="Cari..." class="w-full pl-9 pr-3 py-2 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 rounded-xl text-xs text-gray-700 dark:text-slate-200 focus:ring-2 focus:ring-purple-600 outline-none transition-colors">
                    </div>
                </div>

                <!-- Isi Katalog -->
                <div class="p-5 max-h-[650px] overflow-y-auto">

                    <!-- State 1: Belum Pilih DDC & Belum Mencari -->
                    <template x-if="!kategoriDipilih && cariBuku.trim() === ''">
                        <div class="py-16 text-center flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-2xl bg-purple-50 dark:bg-purple-500/10 text-purple-500 dark:text-purple-400 flex items-center justify-center mb-3 border border-purple-100 dark:border-purple-500/20">
                                <i class="ph ph-squares-four text-3xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-slate-200 mb-1">Pilih Kategori DDC Terlebih Dahulu</h3>
                        </div>
                    </template>

                    <!-- State 2: DDC Dipilih tapi Buku Kosong -->
                    <template x-if="(kategoriDipilih || cariBuku.trim() !== '') && bukuTampil.length === 0">
                        <div class="py-16 text-center flex flex-col items-center justify-center">
                            <div class="w-16 h-16 rounded-2xl bg-gray-100 dark:bg-slate-700 text-gray-400 flex items-center justify-center mb-3">
                                <i class="ph ph-book-open text-3xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-slate-200 mb-1">Buku Tidak Ditemukan</h3>
                            <p class="text-xs text-gray-500 dark:text-slate-400">Tidak ada buku dengan stok tersedia pada kategori atau kata kunci ini.</p>
                        </div>
                    </template>

                    <!-- State 3: Grid Kartu Katalog Buku -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" x-show="bukuTampil.length > 0">
                        <template x-for="buku in bukuTampil" :key="buku.id">
                            <div @click="toggleBuku(buku.id)"
                                 class="group relative flex flex-col rounded-2xl border overflow-hidden transition-all select-none"
                                 :class="isTerpilih(buku.id)
                                     ? 'border-purple-600 ring-2 ring-purple-500/30 bg-purple-50/40 dark:bg-purple-500/10 cursor-pointer shadow-md'
                                     : (bukuDipilihIds.length >= maksBuku
                                         ? 'border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/40 opacity-55 cursor-not-allowed'
                                         : 'border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-900/60 hover:border-purple-400 hover:shadow-md cursor-pointer')">

                                <!-- Foto Sampul Buku -->
                                <div class="relative aspect-[3/4] w-full bg-gray-100 dark:bg-slate-800 overflow-hidden">
                                    <template x-if="buku.sampul">
                                        <img :src="buku.sampul" :alt="buku.judul" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </template>
                                    <template x-if="!buku.sampul">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 dark:text-slate-500 p-3 text-center">
                                            <i class="ph ph-book-open text-4xl mb-1"></i>
                                            <span class="text-[10px]">Tanpa Sampul</span>
                                        </div>
                                    </template>

                                    <!-- Badge Stok -->
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-black/70 text-white backdrop-blur-sm"
                                          x-text="'Stok: ' + buku.stok"></span>

                                    <!-- Indikator Terpilih -->
                                    <div x-show="isTerpilih(buku.id)" class="absolute top-2 right-2 w-7 h-7 rounded-full bg-purple-600 text-white flex items-center justify-center shadow-md">
                                        <i class="ph ph-check text-sm font-bold"></i>
                                    </div>
                                </div>

                                <!-- Info Buku -->
                                <div class="p-3 flex flex-col flex-1 justify-between gap-2">
                                    <div>
                                        <span class="inline-block px-1.5 py-0.5 rounded bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-300 font-mono text-[10px] font-bold mb-1"
                                              x-text="buku.kode_buku"></span>
                                        <h3 class="text-xs font-bold text-gray-800 dark:text-slate-100 line-clamp-2 leading-snug" x-text="buku.judul" :title="buku.judul"></h3>
                                        <p class="text-[11px] text-gray-500 dark:text-slate-400 truncate mt-0.5" x-text="buku.pengarang"></p>
                                    </div>

                                    <div class="pt-2 border-t border-gray-100 dark:border-slate-700/70 flex items-center justify-between text-[11px] font-bold">
                                        <span class="text-gray-400 dark:text-slate-500 truncate" x-text="buku.rak"></span>
                                        <span :class="isTerpilih(buku.id) ? 'text-purple-600 dark:text-purple-400' : 'text-gray-500 dark:text-slate-400 group-hover:text-purple-600'"
                                              x-text="isTerpilih(buku.id) ? 'Terpilih ✓' : '+ Pilih'"></span>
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
