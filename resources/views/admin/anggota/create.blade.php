<x-admin-layout>
    <x-slot:title>
        Tambah Anggota Baru - Sistem Perpustakaan
    </x-slot:title>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Tambah Anggota Baru</h1>
            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5 transition-colors">Daftarkan siswa baru sebagai anggota perpustakaan</p>
        </div>
        <a href="{{ route('anggota.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-4 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
            <i class="ph ph-arrow-left text-lg"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden w-full transition-colors">
        <div class="p-5 sm:p-6">
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                <!-- Pesan Error Validasi -->
                @if ($errors->any())
                    <div class="mb-4 p-3.5 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-sm transition-colors">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-5 gap-y-4 mb-6">
                    <!-- Baris 1: NIS, Nama Lengkap, Jenis Kelamin -->
                    <div>
                        <label for="nis" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">
                            NISN / NIS <span class="text-xs font-normal text-gray-400 dark:text-slate-500">(Otomatis)</span>
                        </label>
                        <input type="text" id="nis" value="Otomatis" disabled readonly class="w-full px-4 py-2.5 border border-gray-200 dark:border-slate-700 bg-gray-100 dark:bg-slate-800 rounded-xl text-sm text-gray-500 dark:text-slate-500 cursor-not-allowed italic">
                    </div>

                    <div>
                        <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama lengkap" class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="jenis_kelamin" name="jenis_kelamin" class="appearance-none w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 cursor-pointer" required>
                                <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }} class="bg-gray-200 dark:bg-slate-700 text-gray-500 font-semibold">Pilih Jenis Kelamin</option>
                                <option value="L" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200 text-sm" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                <option value="P" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200 text-sm" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2: Tempat Lahir, Tanggal Lahir, Kelas -->
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Tempat lahir" class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500" required>
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 cursor-pointer" required>
                    </div>

                    <div>
                        <label for="kelas" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Kelas <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="kelas" name="kelas" class="appearance-none w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 cursor-pointer" required>
                                <option value="" disabled {{ old('kelas') ? '' : 'selected' }} class="bg-gray-200 dark:bg-slate-700 text-gray-500 font-semibold">Pilih Kelas</option>
                                @php $abjadKategori = ['A', 'B', 'C']; @endphp
                                @for($i = 1; $i <= 6; $i++)
                                    @foreach($abjadKategori as $huruf)
                                        @php $nilaiKelas = $i . $huruf; @endphp
                                        <option value="{{ $nilaiKelas }}" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200 text-sm" {{ old('kelas') == $nilaiKelas ? 'selected' : '' }}>Kelas {{ $nilaiKelas }}</option>
                                    @endforeach
                                @endfor
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 3: Alamat & Status -->
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Alamat Lengkap (Opsional)</label>
                        <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat tempat tinggal siswa..." class="w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-white dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500 resize-none">{{ old('alamat') }}</textarea>
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-1.5">Status Anggota <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="status" name="status" class="appearance-none w-full px-4 py-2.5 border border-gray-300 dark:border-slate-600 bg-gray-50 dark:bg-slate-900 rounded-xl focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors text-sm text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 cursor-pointer" required>
                                <option value="Aktif" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200 text-sm" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Tidak Aktif" class="bg-gray-50 dark:bg-slate-800 text-gray-700 dark:text-slate-200 text-sm" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-500 dark:text-slate-400"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 dark:border-slate-700 flex flex-col sm:flex-row items-center justify-end gap-3 transition-colors">
                    <a href="{{ route('anggota.index') }}" class="w-full sm:w-auto text-center px-5 py-2.5 text-sm font-semibold text-gray-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 text-sm font-semibold text-white bg-purple-600 border border-transparent rounded-xl hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 transition-colors shadow-sm flex items-center justify-center gap-2">
                        <i class="ph ph-floppy-disk text-lg"></i>
                        Simpan Data Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
