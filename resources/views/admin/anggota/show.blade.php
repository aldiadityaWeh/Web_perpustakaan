<x-admin-layout>
    <x-slot:title>
        Detail Anggota - Sistem Perpustakaan
    </x-slot:title>

    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-gray-800 dark:text-slate-100 transition-colors">Informasi Detail Anggota</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5 transition-colors">Melihat kelengkapan data siswa</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('anggota.index') }}" class="inline-flex items-center gap-2 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 hover:bg-gray-50 dark:hover:bg-slate-700 text-gray-700 dark:text-slate-300 px-3.5 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                <i class="ph ph-arrow-left text-base"></i>
                Kembali
            </a>

            <!-- TOMBOL CETAK KARTU PDF (Membuka Tab Baru) -->
            <a href="{{ route('anggota.cetak_kartu', $anggota->id) }}" target="_blank" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-3.5 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900 cursor-pointer">
                <i class="ph ph-printer text-base"></i>
                Cetak Kartu
            </a>

            <!-- HANYA ADMIN YANG BISA MELIHAT TOMBOL EDIT -->
            @if(auth()->user()->isAdmin())
                <a href="{{ route('anggota.edit', $anggota->id) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                    <i class="ph ph-pencil-simple text-base"></i>
                    Edit Anggota
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start w-full">

        <!-- KOLOM KIRI: PROFIL & DETAIL ANGGOTA -->
        <div class="lg:col-span-5 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">
            <div class="p-5">
                <!-- Header Profil: Avatar + Nama + Total Peminjaman -->
                <div class="flex items-center gap-4 pb-4 mb-4 border-b border-gray-100 dark:border-slate-700 transition-colors">
                    <div class="w-16 h-16 rounded-full bg-gray-50 dark:bg-slate-900 border-2 border-white dark:border-slate-700 shadow-sm flex items-center justify-center shrink-0 relative transition-colors">
                        @if($anggota->jenis_kelamin == 'L')
                            <i class="ph ph-student text-3xl text-blue-500 dark:text-blue-400"></i>
                        @else
                            <i class="ph ph-student text-3xl text-pink-500 dark:text-pink-400"></i>
                        @endif

                        <!-- Status Badge Absolute -->
                        <div class="absolute -bottom-0.5 -right-0.5">
                            @if($anggota->status == 'Aktif')
                                <span class="flex items-center justify-center w-5 h-5 bg-emerald-500 text-white rounded-full border-2 border-white dark:border-slate-800" title="Status Aktif">
                                    <i class="ph ph-check text-[10px] font-bold"></i>
                                </span>
                            @else
                                <span class="flex items-center justify-center w-5 h-5 bg-red-500 text-white rounded-full border-2 border-white dark:border-slate-800" title="Status Tidak Aktif">
                                    <i class="ph ph-x text-[10px] font-bold"></i>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg font-extrabold text-gray-800 dark:text-slate-100 leading-tight truncate" title="{{ $anggota->nama_lengkap }}">
                            {{ $anggota->nama_lengkap }}
                        </h2>
                        <p class="text-sm text-gray-500 dark:text-slate-400 flex items-center gap-1.5 mt-0.5 font-mono">
                            <i class="ph ph-identification-card text-purple-600 dark:text-purple-400"></i> NIS: {{ $anggota->nis }}
                        </p>
                    </div>

                    <div class="bg-purple-50 dark:bg-purple-500/10 rounded-xl px-3 py-2 border border-purple-100 dark:border-purple-500/20 text-center shrink-0 transition-colors">
                        <span class="text-[10px] text-purple-700 dark:text-purple-400 font-bold uppercase tracking-wider block">Pinjam</span>
                        <span class="text-lg font-black text-purple-800 dark:text-purple-300 leading-none">
                            {{ $anggota->peminjamans->count() }}<span class="text-[11px] font-normal text-purple-600 dark:text-purple-400 ml-0.5">x</span>
                        </span>
                    </div>
                </div>

                <!-- Grid Informasi Detail -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-3.5 gap-x-5">
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Kelas Saat Ini</p>
                        <p class="font-semibold text-gray-800 dark:text-slate-200 text-sm border-l-2 border-purple-500 pl-2">Kelas {{ $anggota->kelas }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Jenis Kelamin</p>
                        <p class="font-medium text-sm text-gray-800 dark:text-slate-200 flex items-center gap-1.5">
                            @if($anggota->jenis_kelamin == 'L')
                                <i class="ph ph-gender-male text-blue-500 dark:text-blue-400 text-lg"></i> Laki-laki
                            @else
                                <i class="ph ph-gender-female text-pink-500 dark:text-pink-400 text-lg"></i> Perempuan
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Tempat, Tgl Lahir</p>
                        <p class="font-medium text-sm text-gray-800 dark:text-slate-200">
                            {{ $anggota->tempat_lahir ?? '-' }},
                            @if($anggota->tanggal_lahir)
                                {{ \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('d-m-Y') }}
                            @else
                                -
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Status Keanggotaan</p>
                        @if($anggota->status == 'Aktif')
                            <span class="px-2.5 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-lg uppercase tracking-wider inline-block transition-colors">Siswa Aktif</span>
                        @else
                            <span class="px-2.5 py-1 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-[10px] font-bold rounded-lg uppercase tracking-wider inline-block transition-colors">Sudah Lulus / Pindah</span>
                        @endif
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider mb-1">Alamat Tempat Tinggal</p>
                        <p class="font-medium text-sm text-gray-800 dark:text-slate-300 leading-relaxed">
                            {{ $anggota->alamat ?: 'Tidak ada informasi alamat yang dicantumkan.' }}
                        </p>
                    </div>
                    <div class="sm:col-span-2 pt-3 border-t border-gray-100 dark:border-slate-700 flex items-center justify-between">
                        <span class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Terdaftar Sejak</span>
                        <span class="font-medium text-gray-600 dark:text-slate-400 text-xs">
                            {{ $anggota->created_at ? $anggota->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y') : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: TABEL RIWAYAT PEMINJAMAN SISWA -->
        <div class="lg:col-span-7 bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">
            <div class="px-5 py-3.5 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between bg-gray-50/50 dark:bg-slate-800/50">
                <div>
                    <h3 class="font-bold text-gray-800 dark:text-slate-100 text-base">Riwayat Peminjaman</h3>
                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Daftar buku yang pernah dan sedang dipinjam oleh siswa ini</p>
                </div>
                <div class="h-9 w-9 rounded-xl bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 flex items-center justify-center text-lg shrink-0 transition-colors">
                    <i class="ph ph-handshake"></i>
                </div>
            </div>

            <div class="overflow-x-auto overflow-y-auto max-h-[380px] lg:max-h-[calc(100vh-225px)]">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white dark:bg-slate-800 border-b border-gray-100 dark:border-slate-700 sticky top-0 z-10 transition-colors">
                        <tr class="text-gray-500 dark:text-slate-400 text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3 px-4 w-12 text-center">NO</th>
                            <th class="py-3 px-4">JUDUL BUKU</th>
                            <th class="py-3 px-4 whitespace-nowrap">TGL PINJAM</th>
                            <th class="py-3 px-4 whitespace-nowrap">TGL KEMBALI</th>
                            <th class="py-3 px-4">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                        @forelse($anggota->peminjamans->sortByDesc('id') as $pinjam)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors text-xs sm:text-sm">
                            <td class="py-3 px-4 text-gray-600 dark:text-slate-400 font-medium text-center">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-bold text-gray-800 dark:text-slate-200">
                                {{ $pinjam->buku->judul ?? 'Buku telah dihapus' }}
                            </td>
                            <td class="py-3 px-4 text-gray-600 dark:text-slate-400 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->locale('id')->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 px-4 text-gray-600 dark:text-slate-400 whitespace-nowrap">
                                @if($pinjam->tanggal_kembali)
                                    @php $tglKembali = $pinjam->tanggal_kembali->timezone('Asia/Jakarta'); @endphp
                                    <span class="block">{{ $tglKembali->locale('id')->translatedFormat('d M Y') }}</span>
                                    @if($tglKembali->format('H:i:s') !== '00:00:00')
                                        <span class="block text-[10px] text-gray-400 dark:text-slate-500">{{ $tglKembali->format('H:i') }} WIB</span>
                                    @endif
                                @else
                                    <span class="text-gray-400 dark:text-slate-500 italic">Belum kembali</span><br>
                                    <span class="text-[10px] font-bold text-red-500 dark:text-red-400">Batas: {{ \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d M Y') }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($pinjam->status_aktual === 'Dipinjam')
                                    <span class="px-2.5 py-1 bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-400 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-colors">Dipinjam</span>
                                @elseif($pinjam->status_aktual === 'Dikembalikan')
                                    <span class="px-2.5 py-1 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-colors">Selesai</span>
                                @elseif($pinjam->status_aktual === 'Terlambat')
                                    <span class="px-2.5 py-1 bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-colors">Terlambat</span>
                                @else
                                    <span class="px-2.5 py-1 bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 text-[10px] font-bold rounded-lg uppercase tracking-wider transition-colors">{{ $pinjam->status_aktual }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400 dark:text-slate-500">
                                    <i class="ph ph-receipt text-4xl mb-2 text-gray-300 dark:text-slate-600"></i>
                                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400">Siswa ini belum pernah meminjam buku</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-admin-layout>
