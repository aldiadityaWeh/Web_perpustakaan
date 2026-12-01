<x-admin-layout>
    <x-slot:title>
        Validasi Pengembalian - Sistem Perpustakaan
    </x-slot:title>

    <div class="w-full">
        <!-- Header -->
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('peminjaman.index') }}" class="w-9 h-9 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-full flex items-center justify-center text-gray-600 dark:text-slate-400 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors shadow-sm focus:outline-none">
                    <i class="ph ph-arrow-left text-lg"></i>
                </a>
                <div>
                    <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100 leading-tight transition-colors">Validasi Pengembalian</h1>
                    <p class="text-xs text-gray-500 dark:text-slate-400 transition-colors">Periksa kondisi buku dan pastikan aturan dipatuhi.</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">

            <!-- Info Peminjaman (Siswa, Buku, & Status Keterlambatan sejajar 3 kolom) -->
            <div class="px-5 py-3 bg-gray-50/50 dark:bg-slate-800/50 border-b border-gray-100 dark:border-slate-700 grid grid-cols-1 md:grid-cols-3 gap-4 items-center transition-colors">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Data Siswa</p>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 flex items-center justify-center font-bold shrink-0">
                            <i class="ph ph-user"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 dark:text-slate-100 truncate">{{ $peminjaman->anggota->nama_lengkap ?? 'Anggota Dihapus' }}</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 font-mono">NIS: {{ $peminjaman->anggota->nis ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Data Buku</p>
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold shrink-0">
                            <i class="ph ph-book-open"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-900 dark:text-slate-100 line-clamp-1" title="{{ $peminjaman->buku->judul ?? 'Buku Dihapus' }}">{{ $peminjaman->buku->judul ?? 'Buku Dihapus' }}</p>
                            <p class="text-xs text-gray-500 dark:text-slate-400 font-mono">Kode/ISBN: {{ $peminjaman->buku->isbn ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Alert Status Keterlambatan -->
                @if($peminjaman->hari_terlambat > 0)
                    <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 px-3.5 py-2.5 rounded-xl flex items-center gap-2.5">
                        <i class="ph ph-warning-circle text-red-600 dark:text-red-400 text-2xl shrink-0"></i>
                        <div class="min-w-0">
                            <h4 class="font-bold text-red-800 dark:text-red-400 text-xs">Terlambat {{ $peminjaman->hari_terlambat }} Hari!</h4>
                            <p class="text-[11px] text-red-700 dark:text-red-300 leading-snug">Melewati batas waktu. Denda dihitung otomatis.</p>
                        </div>
                    </div>
                @else
                    <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 px-3.5 py-2.5 rounded-xl flex items-center gap-2.5">
                        <i class="ph ph-check-circle text-emerald-600 dark:text-emerald-400 text-2xl shrink-0"></i>
                        <div class="min-w-0">
                            <h4 class="font-bold text-emerald-800 dark:text-emerald-400 text-xs">Tepat Waktu</h4>
                            <p class="text-[11px] text-emerald-700 dark:text-emerald-300 leading-snug">Dikembalikan sesuai jadwal. Tanpa denda.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Form Validasi -->
            <form action="{{ route('peminjaman.prosesValidasi', $peminjaman->id) }}" method="POST" class="p-4 sm:px-5 sm:py-4 space-y-3.5" x-data="{ kondisi: '{{ old('kondisi_buku', 'Normal') }}', submitting: false }" @submit="submitting = true">
                @csrf

                @if ($errors->any())
                    <div class="p-3 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-xs">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Input Total Denda -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-slate-300 mb-1">
                            Total Tagihan (Rp)
                            <span class="text-[11px] font-normal text-gray-400 dark:text-slate-400 ml-1">(*Denda telat / khusus)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <span class="text-gray-500 dark:text-slate-400 font-bold text-sm">Rp</span>
                            </div>
                            <input type="number" name="denda" value="{{ old('denda', $peminjaman->denda_berjalan ?? 0) }}" required min="0"
                                class="pl-11 w-full px-3.5 py-2 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-600 rounded-xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-purple-600 focus:border-purple-600 outline-none transition-colors font-bold text-gray-900 dark:text-slate-100 text-base">
                        </div>
                    </div>

                    <!-- Kondisi Buku -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-slate-300 mb-1">Kondisi Saat Dikembalikan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-exam text-gray-400 dark:text-slate-500 text-lg"></i>
                            </div>
                            <select name="kondisi_buku" x-model="kondisi" required
                                class="pl-10 w-full px-3.5 py-2 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-600 rounded-xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-purple-600 outline-none transition-colors appearance-none cursor-pointer font-bold text-sm text-gray-700 dark:text-slate-200">
                                <option value="Normal" class="dark:bg-slate-800">Normal / Bagus</option>
                                <option value="Rusak / Hilang" class="dark:bg-slate-800">Rusak / Hilang</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="ph ph-caret-down text-gray-400 dark:text-slate-500"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ATURAN MUTLAK WARNING -->
                <div x-show="kondisi === 'Rusak / Hilang'" x-cloak x-transition
                     class="bg-red-50 dark:bg-red-500/10 border-l-4 border-red-600 dark:border-red-500 px-3.5 py-2.5 rounded-r-xl shadow-sm transition-colors">
                    <div class="flex items-start gap-2.5">
                        <i class="ph ph-prohibit text-red-600 dark:text-red-400 text-2xl animate-pulse shrink-0"></i>
                        <div class="text-xs text-red-700 dark:text-red-300 leading-snug">
                            <span class="font-black text-red-800 dark:text-red-400 uppercase tracking-wider">ATURAN MUTLAK — WAJIB GANTI BUKU:</span>
                            Buku hilang/rusak parah <strong>tidak boleh diganti uang tunai</strong>; siswa wajib menyerahkan buku fisik berjudul sama.
                            <span class="font-bold text-red-800 dark:text-red-300">(Stok tidak kembali sebelum buku pengganti diserahkan)</span>
                        </div>
                    </div>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-slate-300 mb-1">
                        Catatan Petugas / Kepala Perpus
                        <span x-show="kondisi === 'Normal'" class="text-xs font-normal text-gray-400">(Opsional)</span>
                        <span x-show="kondisi === 'Rusak / Hilang'" x-cloak class="text-xs font-bold text-red-500">*Wajib diisi untuk buku rusak/hilang</span>
                    </label>
                    <textarea name="catatan" rows="2" :required="kondisi === 'Rusak / Hilang'" placeholder="Tuliskan catatan kondisi buku..."
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-600 rounded-xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-purple-600 outline-none transition-colors text-sm text-gray-800 dark:text-slate-200 placeholder-gray-400 dark:placeholder-slate-500 resize-none">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                </div>

                <div class="pt-3 border-t border-gray-100 dark:border-slate-700 flex justify-end gap-3 transition-colors">
                    <a href="{{ route('peminjaman.index') }}" class="px-5 py-2 text-sm font-bold text-gray-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
                        Batal
                    </a>
                    <button type="submit" :disabled="submitting" class="px-6 py-2 text-sm font-bold text-white bg-purple-600 rounded-xl hover:bg-purple-700 disabled:opacity-60 disabled:cursor-not-allowed shadow-md transition-all flex items-center gap-2 cursor-pointer">
                        <span x-text="submitting ? 'Memproses...' : 'Validasi'">Validasi</span>
                        <i class="ph ph-lock-key text-base"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
