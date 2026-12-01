<x-admin-layout>
    <x-slot:title>
        Detail Peminjaman - Sistem Perpustakaan
    </x-slot:title>

    <div class="max-w-4xl mx-auto w-full">
        <!-- Wadah Utama Minimalis dengan Transisi Dark Mode -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 p-5 sm:p-6 relative transition-colors">

            <!-- Tombol Close (X) -->
            <a href="{{ route('peminjaman.index') }}" class="absolute top-4 right-4 p-2 text-gray-400 dark:text-slate-500 hover:text-gray-600 dark:hover:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 rounded-full transition-all focus:outline-none" title="Tutup">
                <i class="ph ph-x text-xl font-bold"></i>
            </a>

            <!-- Judul Halaman -->
            <div class="flex items-center gap-3 mb-5">
                <div class="w-9 h-9 rounded-full bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                    <i class="ph ph-handshake text-xl font-bold"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Detail Transaksi</h1>
            </div>

            <!-- GRID ATAS: Informasi Buku & Peminjam -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- Kotak Buku -->
                <div class="flex flex-col">
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Informasi Buku</p>
                    <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 flex-1 border border-gray-100 dark:border-slate-700/50 transition-colors">
                        <p class="text-base font-bold text-gray-800 dark:text-slate-200 mb-0.5 transition-colors">{{ $peminjaman->buku->judul ?? 'Buku Dihapus' }}</p>
                        <p class="text-sm text-gray-500 dark:text-slate-400 mb-2.5 font-mono transition-colors">ISBN: {{ $peminjaman->buku->isbn ?? '-' }}</p>

                        <!-- Kategori DDC (Disesuaikan dengan kolom 'kategori') -->
                        <span class="inline-block px-2.5 py-1 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-600 rounded-md text-[11px] font-bold text-emerald-600 dark:text-emerald-400 transition-colors">
                            <i class="ph ph-bookmark-simple"></i> Kategori: {{ $peminjaman->buku ? $peminjaman->buku->kategori . ' - ' . $peminjaman->buku->nama_kategori : 'Umum' }}
                        </span>
                    </div>
                </div>

                <!-- Kotak Peminjam -->
                <div class="flex flex-col">
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Informasi Peminjam</p>
                    <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl p-4 flex-1 border border-gray-100 dark:border-slate-700/50 transition-colors">
                        <p class="text-base font-bold text-gray-800 dark:text-slate-200 mb-0.5 transition-colors">{{ $peminjaman->anggota->nama_lengkap ?? 'Anggota Dihapus' }}</p>
                        <p class="text-sm text-gray-500 dark:text-slate-400 mb-2.5 font-mono transition-colors">NIS: {{ $peminjaman->anggota->nis ?? '-' }}</p>

                        <!-- Kelas -->
                        <span class="inline-block px-2.5 py-1 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-600 rounded-md text-[11px] font-bold text-blue-600 dark:text-blue-400 transition-colors">
                            <i class="ph ph-student"></i> Kelas {{ $peminjaman->anggota->kelas ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- GRID TENGAH: Waktu (Menggunakan Ikon Gambar dari public/images) -->
            <div class="grid grid-cols-1 {{ $peminjaman->tanggal_kembali ? 'md:grid-cols-3' : 'md:grid-cols-2' }} gap-4 mb-4 p-4 bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 rounded-xl shadow-sm transition-colors">
                <!-- Tanggal Pinjam -->
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 flex items-center justify-center shrink-0 transition-colors">
                        <img src="{{ asset('images/peminjaman.png') }}"
                            onerror="this.onerror=null; this.src='{{ asset('images/calendar.png') }}';"
                            alt="Tanggal Pinjam"
                            class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">Tanggal Pinjam</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-slate-200 transition-colors">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->locale('id')->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </div>

                <!-- Batas Kembali -->
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-100 dark:border-amber-500/20 flex items-center justify-center shrink-0 transition-colors">
                        <img src="{{ asset('images/pengembalian.png') }}"
                            onerror="this.onerror=null; this.src='{{ asset('images/deadline.png') }}';"
                            alt="Batas Kembali"
                            class="w-6 h-6 object-contain dark:opacity-90">
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">Batas Kembali</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-slate-200 transition-colors">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </div>

                <!-- Tanggal Kembali (Muncul jika buku sudah dikembalikan) -->
                @if($peminjaman->tanggal_kembali)
                    @php
                        $tglKembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->timezone('Asia/Jakarta');
                        $jamKembali = ($tglKembali->format('H:i:s') === '00:00:00' && $peminjaman->updated_at)
                            ? \Carbon\Carbon::parse($peminjaman->updated_at)->timezone('Asia/Jakarta')
                            : $tglKembali;
                    @endphp
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 flex items-center justify-center shrink-0 text-emerald-600 dark:text-emerald-400 transition-colors">
                            <i class="ph ph-check-circle text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-0.5">Tanggal Kembali</p>
                            <p class="text-sm font-bold text-gray-800 dark:text-slate-200 transition-colors">
                                {{ $tglKembali->locale('id')->translatedFormat('d F Y') }}
                            </p>
                            <p class="text-xs font-medium text-emerald-600 dark:text-emerald-400">
                                {{ $jamKembali->format('H:i') }} WIB
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- GRID BAWAH: Status, Petugas & Catatan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- STATUS -->
                <div>
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Status Saat Ini</p>
                    @php
                        $statusAkurat = strtolower(trim($peminjaman->status_aktual));
                        $catatanTransaksi = $peminjaman->catatan ?? '';
                        $isRusakHilang = str_contains($catatanTransaksi, 'Kondisi: Rusak / Hilang');
                    @endphp

                    <div class="flex flex-wrap items-center gap-2">
                        @if($statusAkurat === 'dipinjam')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span> Dipinjam
                            </span>
                        @elseif($statusAkurat === 'terlambat')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 dark:bg-red-400 animate-pulse"></span> Terlambat
                            </span>
                            <span class="text-xs font-bold text-red-600 dark:text-red-400 transition-colors">Denda: Rp {{ number_format($peminjaman->denda_berjalan, 0, ',', '.') }}</span>
                        @elseif($statusAkurat === 'dikembalikan')
                            @if($peminjaman->status_denda === 'Belum Lunas')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-500/20 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 dark:bg-red-400"></span> Belum Lunas
                                </span>
                            @endif

                            @if($isRusakHilang)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span> Tunggu Buku Ganti
                                </span>
                            @endif

                            @if($peminjaman->status_denda !== 'Belum Lunas' && !$isRusakHilang)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span> Selesai
                                </span>
                            @endif
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 border border-gray-200 dark:border-slate-600 text-xs font-bold rounded-lg uppercase tracking-wider transition-colors">
                                {{ $peminjaman->status_aktual }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- PETUGAS -->
                <div>
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1.5">Petugas Sistem</p>
                    <p class="text-sm font-bold text-gray-800 dark:text-slate-200 flex items-center gap-2 transition-colors">
                        <i class="ph ph-user-circle text-purple-500 text-lg"></i> {{ $peminjaman->user->name ?? Auth::user()->name ?? 'Administrator' }}
                    </p>
                </div>

                <!-- CATATAN -->
                <div class="sm:col-span-2 pt-3.5 border-t border-gray-100 dark:border-slate-700 transition-colors">
                    <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Catatan Tambahan</p>
                    <p class="text-sm font-medium text-gray-700 dark:text-slate-300 leading-relaxed transition-colors">
                        {{ filled($peminjaman->catatan) ? $peminjaman->catatan : 'Kondisi buku baik, tidak ada catatan khusus yang ditinggalkan.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
