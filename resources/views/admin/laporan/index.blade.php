<x-admin-layout>
    <x-slot:title>Laporan Cetak - Sistem Perpustakaan</x-slot:title>

    @php
        $labelClass = 'block text-[10px] font-bold text-gray-500 dark:text-slate-400 uppercase tracking-wider mb-1';
        $inputClass = 'w-full text-sm text-gray-700 dark:text-slate-200 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-600 rounded-xl px-2.5 py-2 outline-none transition [color-scheme:light] dark:[color-scheme:dark]';
        $btnExcelClass = 'w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer';
    @endphp

    <div class="w-full">
        <!-- Header -->
        <div class="mb-4">
            <h1 class="text-xl font-bold text-gray-900 dark:text-slate-100">Cetak Laporan</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Unduh atau cetak dokumen rekap data perpustakaan dalam format PDF maupun Excel.</p>
        </div>

        <!-- Alert Error Validasi Tanggal -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 px-4 py-2.5 rounded-xl flex items-center gap-2.5 text-sm font-medium shadow-sm">
                <i class="ph-fill ph-warning-circle text-lg shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Grid 3 Kartu Laporan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-stretch">

            <!-- 1. Laporan Sirkulasi -->
            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col hover:shadow-md transition group">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 dark:bg-purple-500/10 border border-purple-100 dark:border-purple-500/20 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/document.png') }}" alt="Ikon Sirkulasi" class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-slate-100 leading-snug">Laporan Sirkulasi</h3>
                </div>

                <p class="text-sm text-gray-500 dark:text-slate-400 mb-5 leading-relaxed">
                    Rekap riwayat peminjaman, pengembalian, dan denda berdasarkan periode transaksi.
                </p>

                <form action="{{ route('laporan.peminjaman') }}" method="GET"
                    x-data="{
                        startDate: '{{ old('start_date', now('Asia/Jakarta')->startOfMonth()->format('Y-m-d')) }}',
                        endDate: '{{ old('end_date', now('Asia/Jakarta')->format('Y-m-d')) }}'
                    }"
                    class="mt-auto space-y-3.5">

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="{{ $labelClass }}">Dari Tgl</label>
                            <input type="date" name="start_date" x-model="startDate"
                                @change="if(endDate < startDate) endDate = startDate"
                                class="{{ $inputClass }} focus:border-purple-600 focus:ring-1 focus:ring-purple-600" required>
                        </div>
                        <div>
                            <label class="{{ $labelClass }}">Sampai Tgl</label>
                            <input type="date" name="end_date" x-model="endDate" :min="startDate"
                                class="{{ $inputClass }} focus:border-purple-600 focus:ring-1 focus:ring-purple-600" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <button type="submit" formtarget="_blank" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                            <i class="ph ph-printer text-base"></i> Cetak PDF
                        </button>
                        <button type="submit" name="export" value="excel" class="{{ $btnExcelClass }}">
                            <i class="ph ph-file-xls text-base"></i> Unduh Excel
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. Laporan Stok Buku -->
            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col hover:shadow-md transition group">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/buku.png') }}" alt="Ikon Buku" class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-slate-100 leading-snug">Laporan Stok Buku</h3>
                </div>

                <p class="text-sm text-gray-500 dark:text-slate-400 mb-5 leading-relaxed">
                    Daftar penerimaan dan ketersediaan stok buku. Kosongkan tanggal untuk semua periode.
                </p>

                <form action="{{ route('laporan.buku') }}" method="GET"
                    x-data="{ startDate: '', endDate: '' }"
                    class="mt-auto space-y-3.5">

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[10px] font-bold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Dari Tgl</label>
                                <span class="text-[9px] text-gray-400 italic">Opsional</span>
                            </div>
                            <input type="date" name="start_date" x-model="startDate"
                                @change="if(endDate && endDate < startDate) endDate = startDate"
                                class="{{ $inputClass }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[10px] font-bold text-gray-500 dark:text-slate-400 uppercase tracking-wider">Sampai Tgl</label>
                                <button type="button" x-show="startDate || endDate" x-cloak @click="startDate = ''; endDate = ''" class="text-[9px] font-bold text-red-500 hover:underline cursor-pointer">
                                    Reset
                                </button>
                            </div>
                            <input type="date" name="end_date" x-model="endDate" :min="startDate"
                                class="{{ $inputClass }} focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <button type="submit" formtarget="_blank" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                            <i class="ph ph-printer text-base"></i> Cetak PDF
                        </button>
                        <button type="submit" name="export" value="excel" class="{{ $btnExcelClass }}">
                            <i class="ph ph-file-xls text-base"></i> Unduh Excel
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. Laporan Data Anggota -->
            <div class="bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col hover:shadow-md transition group">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ asset('images/anggota.png') }}" alt="Ikon Anggota" class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <h3 class="text-base font-bold text-gray-900 dark:text-slate-100 leading-snug">Laporan Data Anggota</h3>
                </div>

                <p class="text-sm text-gray-500 dark:text-slate-400 mb-5 leading-relaxed">
                    Daftar siswa yang terdaftar sebagai anggota perpustakaan berdasarkan kelas.
                </p>

                <form action="{{ route('laporan.anggota') }}" method="GET" class="mt-auto space-y-3.5">
                    <div>
                        <label class="{{ $labelClass }}">Pilih Kelas</label>
                        <div class="relative">
                            <select name="kelas" class="{{ $inputClass }} pr-8 focus:border-indigo-600 focus:ring-1 focus:ring-indigo-600 appearance-none cursor-pointer">
                                <option value="all">Semua Kelas</option>
                                @foreach(!empty($daftarKelas) && count($daftarKelas) > 0 ? $daftarKelas : \App\Models\Anggota::DAFTAR_KELAS as $kls)
                                    <option value="{{ $kls }}">Kelas {{ $kls }}</option>
                                @endforeach
                            </select>
                            <i class="ph ph-caret-down text-sm text-gray-400 dark:text-slate-500 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <button type="submit" formtarget="_blank" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5 shadow-sm cursor-pointer">
                            <i class="ph ph-printer text-base"></i> Cetak PDF
                        </button>
                        <button type="submit" name="export" value="excel" class="{{ $btnExcelClass }}">
                            <i class="ph ph-file-xls text-base"></i> Unduh Excel
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-admin-layout>
