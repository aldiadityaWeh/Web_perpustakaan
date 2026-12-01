<x-admin-layout>
    <x-slot:title>
        Detail Buku - Sistem Perpustakaan
    </x-slot:title>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Informasi Detail Buku</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5 transition-colors">Melihat kelengkapan data inventaris buku</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-3.5 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                <i class="ph ph-arrow-left text-base"></i>
                Kembali
            </a>

            <!-- TOMBOL CETAK LABEL PDF (Membuka Tab Baru) -->
            <a href="{{ route('buku.cetak_label', $buku->id) }}" target="_blank" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-2 rounded-xl text-sm font-bold transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 cursor-pointer">
                <i class="ph ph-printer text-base"></i>
                Cetak Label
            </a>

            <!-- HANYA ADMIN YANG BISA MELIHAT TOMBOL EDIT -->
            @if(auth()->user()->isAdmin())
                <a href="{{ route('buku.edit', $buku->id) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                    <i class="ph ph-pencil-simple text-base"></i>
                    Edit Buku
                </a>
            @endif
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden w-full transition-colors">
        <div class="p-5 sm:p-6 flex flex-col md:flex-row gap-6 items-start">

            <!-- Bagian Kiri: Cover Buku & Stok -->
            <div class="w-full md:w-52 shrink-0 flex flex-col items-center">
                @if($buku->gambar_sampul)
                    <img src="{{ asset('storage/' . $buku->gambar_sampul) }}" alt="Sampul {{ $buku->judul }}" onerror="this.onerror=null;this.src='https://placehold.co/240x360/f3f4f6/a1a1aa?text=X'" class="w-full max-w-[190px] aspect-[2/3] object-cover rounded-xl shadow-md border border-gray-200 dark:border-slate-600 transition-colors">
                @else
                    <div class="w-full max-w-[190px] aspect-[2/3] bg-gray-50 dark:bg-slate-900 rounded-xl flex flex-col items-center justify-center text-gray-400 dark:text-slate-500 border-2 border-dashed border-gray-200 dark:border-slate-700 transition-colors">
                        <i class="ph ph-book-open text-4xl mb-1.5"></i>
                        <span class="text-xs font-medium">Tanpa Sampul</span>
                    </div>
                @endif

                <div class="mt-3.5 w-full max-w-[190px]">
                    <div class="bg-gray-50 dark:bg-slate-900/50 rounded-xl px-4 py-2.5 border border-gray-100 dark:border-slate-700 flex items-center justify-between transition-colors">
                        <span class="text-xs text-gray-500 dark:text-slate-400 font-medium">Stok Tersedia</span>
                        <span class="text-xl font-black {{ $buku->stok > 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                            {{ $buku->stok }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Informasi Buku -->
            <div class="w-full flex-1 flex flex-col gap-4">

                <div class="border-b border-gray-100 dark:border-slate-700 pb-3 transition-colors">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="inline-block px-2.5 py-0.5 bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400 text-[11px] font-bold rounded-lg uppercase tracking-wider transition-colors border border-purple-200 dark:border-purple-500/30">
                            Kategori Utama: {{ $buku->kategori }} - {{ $buku->nama_kategori }}
                        </span>
                        <span class="inline-block px-2.5 py-0.5 bg-blue-50 dark:bg-blue-500/15 text-blue-700 dark:text-blue-300 text-[11px] font-bold font-mono rounded-lg tracking-wider transition-colors border border-blue-200 dark:border-blue-500/30">
                            Kode: {{ $buku->kode_buku ?? '-' }}
                        </span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-gray-800 dark:text-slate-100 leading-tight mb-1 transition-colors">{{ $buku->judul }}</h2>
                    <p class="text-base text-gray-600 dark:text-slate-400 flex items-center gap-2 transition-colors">
                        <i class="ph ph-pen-nib text-purple-600 dark:text-purple-400"></i> {{ $buku->pengarang }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-3.5 gap-x-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Kode Buku</p>
                        <p class="font-medium text-gray-800 dark:text-slate-200">
                            <span class="bg-purple-50 dark:bg-purple-500/10 text-purple-700 dark:text-purple-300 px-2.5 py-0.5 rounded border border-purple-200 dark:border-purple-500/20 font-mono text-sm font-bold shadow-sm transition-colors">
                                {{ $buku->kode_buku ?? '-' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Nomor ISBN</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-slate-200 font-mono">{{ $buku->isbn ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Klasifikasi DDC</p>
                        <p class="font-medium text-gray-800 dark:text-slate-200">
                            <span class="bg-gray-100 dark:bg-slate-700 px-2 py-0.5 rounded border border-gray-200 dark:border-slate-600 font-mono text-sm shadow-sm transition-colors">
                                {{ $buku->ddc ?: $buku->kategori }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Penerbit</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-slate-200">{{ $buku->penerbit ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Tahun Terbit</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-slate-200">{{ $buku->tahun_terbit ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Lokasi Penyimpanan</p>
                        <p class="text-sm font-medium text-gray-800 dark:text-slate-200 flex items-center gap-1.5">
                            <i class="ph ph-books text-purple-600 dark:text-purple-400"></i> {{ $buku->rak ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status Ketersediaan</p>
                        @if($buku->stok > 0)
                            <span class="px-3 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-lg uppercase tracking-wider inline-block mt-0.5 transition-colors">Tersedia untuk dipinjam</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-[10px] font-bold rounded-lg uppercase tracking-wider inline-block mt-0.5 transition-colors">Sedang Kosong</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Terakhir Diperbarui</p>
                        <p class="font-medium text-gray-600 dark:text-slate-400 text-sm">
                            {{ $buku->updated_at ? $buku->updated_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y - H:i') . ' WIB' : '-' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-admin-layout>
