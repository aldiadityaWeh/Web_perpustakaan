<x-admin-layout>
    <x-slot:title>
        Edit Data Buku - Sistem Perpustakaan
    </x-slot:title>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Edit Data Buku</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5 transition-colors">Perbarui informasi buku "{{ $buku->judul }}"</p>
        </div>
        <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-4 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
            <i class="ph ph-arrow-left text-base"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden w-full transition-colors">
        <div class="p-5 sm:p-6">
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" id="formEditBuku" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Wajib ada untuk proses Edit di Laravel -->

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-sm transition-colors">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-5 gap-y-3.5 mb-5">
                    <!-- Baris 1: Kode Buku & Judul Buku -->
                    <div class="md:col-span-1">
                        <label for="kode_buku" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">
                            Kode Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku) }}" maxlength="50" placeholder="Contoh: 900.01.013" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500 font-mono" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="judul" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Judul Buku <span class="text-red-500">*</span></label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" placeholder="Contoh: Laskar Pelangi" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                    </div>

                    <!-- Baris 2: ISBN, Pengarang, Penerbit -->
                    <div>
                        <label for="isbn" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">ISBN <span class="text-red-500">*</span></label>
                        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn ?? '') }}" minlength="5" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Ketik 5-15 angka ISBN" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500 font-mono" required>
                    </div>

                    <div>
                        <label for="pengarang" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Pengarang <span class="text-red-500">*</span></label>
                        <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang) }}" placeholder="Nama Penulis" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                    </div>

                    <div>
                        <label for="penerbit" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Penerbit <span class="text-red-500">*</span></label>
                        <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" placeholder="Nama Penerbit" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                    </div>

                    <!-- Baris 3: Kategori Utama, DDC Spesifik, Tahun Terbit -->
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Kategori Utama <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="kategori" name="kategori" class="appearance-none w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 cursor-pointer" required>
                                <option value="" disabled class="bg-gray-200 dark:bg-slate-700 text-gray-500">Pilih Klasifikasi Buku</option>
                                @php
                                    $kategoris = [
                                        '000' => '000 - Komputer, Informasi & Referensi',
                                        '100' => '100 - Filsafat & Psikologi',
                                        '200' => '200 - Agama',
                                        '300' => '300 - Ilmu Sosial',
                                        '400' => '400 - Bahasa',
                                        '500' => '500 - Sains & Matematika',
                                        '600' => '600 - Teknologi & Ilmu Terapan',
                                        '700' => '700 - Kesenian, Hiburan & Olahraga',
                                        '800' => '800 - Kesusastraan (Sastra)',
                                        '900' => '900 - Sejarah & Geografi',
                                    ];
                                @endphp
                                @foreach($kategoris as $value => $label)
                                    <option value="{{ $value }}" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200" {{ old('kategori', $buku->kategori) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="ddc" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">No. DDC Spesifik (Opsional)</label>
                        <input type="text" id="ddc" name="ddc" value="{{ old('ddc', $buku->ddc) }}" placeholder="Contoh: 030.959" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500">
                    </div>

                    <div>
                        <label for="tahun_terbit" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Tahun Terbit <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="tahun_terbit" name="tahun_terbit" class="appearance-none w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 cursor-pointer" required>
                                @php $currentYear = date('Y'); @endphp
                                @for($i = $currentYear; $i >= 1980; $i--)
                                    <option value="{{ $i }}" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200" {{ old('tahun_terbit', $buku->tahun_terbit) == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 4: Preview & Upload Sampul (2 kolom), Stok & Lokasi Rak (1 kolom dibagi 2) -->
                    <div class="md:col-span-2">
                        <label for="gambar_sampul" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">
                            Ganti Foto Sampul <span class="text-xs font-normal text-gray-400">(Opsional · JPG/PNG, maks 2MB · Biarkan kosong jika tidak diganti)</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <!-- Preview Foto Lama -->
                            <div class="shrink-0">
                                @if($buku->gambar_sampul)
                                    <img src="{{ asset('storage/' . $buku->gambar_sampul) }}" alt="Sampul Lama" class="w-10 h-12 object-cover rounded-lg shadow-sm border border-gray-200 dark:border-slate-700">
                                @else
                                    <div class="w-10 h-12 rounded-lg bg-blue-50 dark:bg-slate-900 text-blue-400 dark:text-slate-500 flex items-center justify-center border border-blue-100 dark:border-slate-700" title="Belum ada sampul">
                                        <i class="ph ph-image text-lg"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Input File Baru -->
                            <input type="file" id="gambar_sampul" name="gambar_sampul" accept="image/*" class="flex-1 min-w-0 px-3 py-1.5 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-xs text-gray-800 dark:text-slate-200 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 dark:file:bg-purple-500/20 file:text-purple-700 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-500/30 cursor-pointer">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="stok" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Stok <span class="text-red-500">*</span></label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" placeholder="0" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                        </div>

                        <div>
                            <label for="rak" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Lokasi Rak <span class="text-red-500">*</span></label>
                            <input type="text" id="rak" name="rak" value="{{ old('rak', $buku->rak) }}" placeholder="Rak A1" class="w-full px-3.5 py-2 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('buku.index') }}" class="w-full sm:w-auto text-center px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 text-sm font-semibold text-white bg-purple-600 border border-transparent rounded-xl hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors shadow-sm flex items-center justify-center gap-2">
                        <i class="ph ph-floppy-disk text-lg"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
