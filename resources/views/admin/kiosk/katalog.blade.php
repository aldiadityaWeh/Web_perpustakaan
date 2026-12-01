<!DOCTYPE html>
@php
    $pengaturanData   = $pengaturan ?? \App\Models\Pengaturan::aktif();
    $maksBuku         = (int) ($pengaturanData->maksimal_buku_pinjam ?? 3);
    $maksHari         = (int) ($pengaturanData->maksimal_hari_pinjam ?? 7);
    $dipinjamSekarang = (int) ($sedangDipinjam ?? 0);
    $kuotaTersisa     = (int) ($sisaKuota ?? max(0, $maksBuku - $dipinjamSekarang));
    $tglBatasKembali  = now('Asia/Jakarta')->addDays($maksHari)->locale('id')->translatedFormat('d M Y');
    $totalBukuKatalog = collect($bukus ?? [])->flatten(1)->count();

    $kategoriLabel = [
        '000' => 'Komputer & Informasi', '100' => 'Filsafat & Psikologi', '200' => 'Agama',
        '300' => 'Ilmu Sosial',          '400' => 'Bahasa',               '500' => 'Sains & Matematika',
        '600' => 'Teknologi Terapan',    '700' => 'Seni & Olahraga',      '800' => 'Kesusastraan',
        '900' => 'Sejarah & Geografi',
    ];
@endphp
<html lang="id"
      x-data="kioskApp({{ $kuotaTersisa }}, {{ $maksBuku }}, {{ $dipinjamSekarang }})"
      :class="{ 'dark': darkMode }"
      class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku SD Kiosk</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { darkMode: 'class' }</script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/kiosk-katalog.js') }}"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-[#f8fafd] dark:bg-slate-950 min-h-screen pb-28 font-sans transition-colors"
      data-batas-kembali="{{ $tglBatasKembali }}"
      data-maks-hari="{{ $maksHari }}"
      data-flash-success="{{ session('success') ?? '' }}"
      data-flash-error="{{ session('error') ?? ($errors->any() ? $errors->first() : '') }}">

    <!-- HEADER -->
    <header class="bg-[#5a86e5] dark:bg-slate-900 sticky top-0 z-40 shadow-sm border-b border-transparent dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between">
            <h1 class="font-bold text-sm sm:text-base tracking-wide text-white flex items-center gap-2">
                <i class="ph ph-books text-xl"></i> Perpustakaan Digital
            </h1>

            <div class="flex items-center gap-4 sm:gap-5">
                <!-- Toggle Tema -->
                <button type="button" @click="toggleTheme()" title="Ganti Mode Tema"
                        class="text-white/80 hover:text-white transition hover:scale-110 cursor-pointer">
                    <i class="ph text-xl" :class="darkMode ? 'ph-sun-dim text-amber-400' : 'ph-moon-stars'"></i>
                </button>

                <!-- Logout & Nama Siswa -->
                <div class="flex items-center gap-3 border-l border-white/20 pl-4">
                    <a href="{{ route('kiosk.index') }}" class="flex items-center gap-1.5 text-white/90 hover:text-white text-xs sm:text-sm font-semibold">
                        <i class="ph ph-sign-out text-lg"></i>
                        <span class="hidden sm:inline">LOGOUT</span>
                    </a>
                    <div class="flex items-center gap-2 bg-white/15 py-1.5 px-3 rounded-full border border-white/25">
                        <i class="ph-fill ph-user-circle text-xl text-white"></i>
                        <span class="text-xs sm:text-sm font-semibold text-white max-w-[100px] sm:max-w-[150px] truncate">
                            {{ session('kiosk_anggota_nama') ?? 'Siswa' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

        <!-- HERO, INFO KUOTA & PENCARIAN -->
        <section class="text-center max-w-4xl mx-auto mb-7">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-800 dark:text-slate-100 mb-1.5 tracking-tight">
                Selamat Datang Anak-Anak
            </h2>
            <p class="text-gray-500 dark:text-slate-400 text-sm">
                Temukan buku yang ingin kamu pinjam di sini.
            </p>

            <!-- Info Kuota & Batas Kembali -->
            <div class="mt-2.5 flex items-center justify-center gap-3 text-xs sm:text-sm text-gray-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <i class="ph-duotone ph-book-bookmark text-base {{ $kuotaTersisa > 0 ? 'text-[#5a86e5] dark:text-blue-400' : 'text-red-500' }}"></i>
                    Kuota <strong class="{{ $kuotaTersisa > 0 ? 'text-gray-800 dark:text-slate-100' : 'text-red-600 dark:text-red-400' }}">{{ $kuotaTersisa }}/{{ $maksBuku }}</strong>
                </span>
                <span class="text-gray-300 dark:text-slate-600">•</span>
                <span class="inline-flex items-center gap-1.5">
                    <i class="ph-duotone ph-calendar-blank text-base text-[#5a86e5] dark:text-blue-400"></i>
                    Kembali <strong class="text-gray-800 dark:text-slate-100">{{ $tglBatasKembali }}</strong>
                </span>
            </div>

            <!-- Peringatan Jika Kuota Habis -->
            @if($kuotaTersisa <= 0)
                <div class="mt-4 max-w-2xl mx-auto p-3.5 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/30 rounded-2xl text-red-700 dark:text-red-300 text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm">
                    <i class="ph-fill ph-warning-circle text-xl shrink-0"></i>
                    <span>Batas maksimal pinjaman (<strong>{{ $maksBuku }} buku</strong>) tercapai. Kembalikan buku sebelumnya terlebih dahulu.</span>
                </div>
            @endif

            <!-- Bar Pencarian & Filter Kategori -->
            <div class="mt-5 flex flex-col md:flex-row items-center justify-center gap-3">
                <!-- Input Cari -->
                <div class="relative w-full md:w-[440px]">
                    <i class="ph ph-magnifying-glass text-gray-400 text-lg absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input x-ref="searchInput" type="text" x-model="searchQuery" placeholder="Cari judul, kode buku, atau pengarang..."
                           class="w-full pl-11 pr-10 py-3 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-700 rounded-full shadow-sm focus:ring-2 focus:ring-[#5a86e5] outline-none text-sm font-medium text-gray-700 dark:text-slate-200 placeholder-gray-400">
                    <button type="button" x-show="searchQuery.length > 0" x-cloak @click="searchQuery = ''"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-slate-300 cursor-pointer">
                        <i class="ph ph-x-circle text-lg"></i>
                    </button>
                </div>

                <!-- Dropdown Filter Kategori DDC -->
                <div class="relative" x-data="{ openFilter: false }">
                    <button type="button" @click="openFilter = !openFilter" @click.away="openFilter = false"
                            :title="getCategoryShortName()"
                            class="w-12 h-12 bg-white dark:bg-slate-900 border rounded-full flex items-center justify-center shadow-sm transition cursor-pointer relative"
                            :class="searchCategory !== '' ? 'border-[#5a86e5] dark:border-blue-500 ring-2 ring-[#5a86e5]/20' : 'border-gray-200 dark:border-slate-700 hover:border-[#5a86e5]'">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center" :class="getCategoryBadgeClass()">
                            <i class="text-lg" :class="getCategoryIcon()"></i>
                        </div>
                        <span x-show="searchCategory !== ''" x-cloak x-text="searchCategory"
                              class="absolute -top-1 -right-1 px-1.5 py-0.5 rounded-full bg-[#5a86e5] text-white text-[9px] font-extrabold leading-none shadow border border-white dark:border-slate-900"></span>
                    </button>

                    <!-- Daftar Pilihan Kategori -->
                    <div x-show="openFilter" x-cloak x-transition
                         class="absolute right-0 md:left-1/2 md:-translate-x-1/2 top-14 w-72 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 z-50 py-2 text-left max-h-[60vh] overflow-y-auto [&::-webkit-scrollbar]:hidden">
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-slate-700/50 flex items-center justify-between">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pilih Kategori DDC</p>
                            <button type="button" x-show="searchCategory !== ''" @click="searchCategory = ''; openFilter = false" class="text-[10px] font-bold text-red-500 hover:underline cursor-pointer">Reset</button>
                        </div>

                        <button type="button" @click="searchCategory = ''; openFilter = false"
                                class="w-full px-4 py-2.5 text-left text-sm font-medium hover:bg-gray-50 dark:hover:bg-slate-700/60 flex items-center justify-between cursor-pointer"
                                :class="searchCategory === '' ? 'text-[#5a86e5] font-bold bg-blue-50/70 dark:bg-slate-700/50' : 'text-gray-700 dark:text-slate-200'">
                            <span class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-slate-700 text-[#5a86e5] dark:text-blue-400 flex items-center justify-center"><i class="ph-fill ph-squares-four text-base"></i></span>
                                Semua Kategori
                            </span>
                            <i x-show="searchCategory === ''" class="ph-fill ph-check-circle text-lg text-[#5a86e5] dark:text-blue-400"></i>
                        </button>

                        @foreach($kategoriLabel as $key => $label)
                            <button type="button" @click="searchCategory = '{{ $key }}'; openFilter = false"
                                    class="w-full px-4 py-2 text-left text-sm hover:bg-gray-50 dark:hover:bg-slate-700/60 flex items-center justify-between group cursor-pointer"
                                    :class="searchCategory === '{{ $key }}' ? 'text-[#5a86e5] font-bold bg-blue-50/70 dark:bg-slate-700/50' : 'text-gray-700 dark:text-slate-200'">
                                <span class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" :class="getCategoryBadgeClass('{{ $key }}')">
                                        <i class="text-base" :class="getCategoryIcon('{{ $key }}')"></i>
                                    </span>
                                    <span>
                                        <span class="block text-xs font-bold leading-tight">{{ $label }}</span>
                                        <span class="block text-[10px] text-gray-400 font-mono">Kode DDC: {{ $key }}</span>
                                    </span>
                                </span>
                                <i x-show="searchCategory === '{{ $key }}'" class="ph-fill ph-check-circle text-lg text-[#5a86e5] dark:text-blue-400"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Cari -->
                <button type="button"
                        @click="searchQuery.trim() === '' ? $refs.searchInput.focus() : $refs.katalogGrid.scrollIntoView({ behavior: 'smooth', block: 'start' })"
                        class="w-full md:w-auto bg-[#5a86e5] hover:bg-blue-600 text-white px-7 h-12 rounded-full font-bold shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                    <i class="ph-bold ph-magnifying-glass text-base"></i> Cari
                </button>
            </div>
        </section>

        <!-- GRID KATALOG BUKU -->
        <section x-ref="katalogGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3 sm:gap-4">
            @if($totalBukuKatalog === 0)
                <div class="col-span-full py-14 text-center bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700">
                    <i class="ph ph-books text-4xl text-gray-300 dark:text-slate-600 mb-2"></i>
                    <p class="text-sm font-bold text-gray-700 dark:text-slate-200">Belum Ada Buku Tersedia</p>
                    <p class="text-xs text-gray-400 dark:text-slate-500 mt-1">Stok buku di perpustakaan sedang kosong atau dipinjam semua.</p>
                </div>
            @else
                @foreach($bukus ?? [] as $kategori => $kumpulanBuku)
                    @foreach($kumpulanBuku as $buku)
                        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col h-full group hover:shadow-md transition"
                             x-show="matchesSearch(@js($buku->judul), @js($buku->pengarang ?? ''), @js($buku->kode_buku ?? ''), @js((string) $kategori))">

                            <!-- Sampul Buku -->
                            <div class="p-2.5 pb-0">
                                <div @click="toggleBook({{ $buku->id }})"
                                     class="relative w-full aspect-[4/5] bg-gray-100 dark:bg-slate-900 rounded-xl cursor-pointer overflow-hidden border border-gray-50 dark:border-slate-700">
                                    @if($buku->gambar_sampul)
                                        <img src="{{ asset('storage/' . $buku->gambar_sampul) }}"
                                             alt="Sampul {{ $buku->judul }}"
                                             onerror="this.onerror=null;this.src='https://placehold.co/300x400/f3f4f6/a1a1aa?text=Buku'"
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                                             :class="isSelected({{ $buku->id }}) ? 'scale-105 opacity-80' : ''">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-slate-600">
                                            <i class="ph ph-book-open text-3xl"></i>
                                        </div>
                                    @endif

                                    <!-- Checklist Jika Dipilih -->
                                    <div x-show="isSelected({{ $buku->id }})" x-cloak x-transition
                                         class="absolute inset-0 bg-[#5a86e5]/20 dark:bg-blue-500/30 flex items-start justify-end p-2 z-10">
                                        <div class="bg-[#5a86e5] text-white rounded-full p-1 shadow-lg">
                                            <i class="ph-fill ph-check-circle text-lg"></i>
                                        </div>
                                    </div>

                                    <!-- Badge Sisa Stok -->
                                    <span class="absolute bottom-2 left-1/2 -translate-x-1/2 z-20 bg-gray-800/90 backdrop-blur-sm text-white text-[9px] px-2.5 py-0.5 rounded-full font-bold tracking-wider uppercase whitespace-nowrap">
                                        Sisa: {{ $buku->stok }}
                                    </span>
                                </div>
                            </div>

                            <!-- Info & Tombol Pilih -->
                            <div class="flex flex-col flex-1 p-3">
                                <div class="flex items-center justify-between gap-1 mb-1">
                                    <p class="text-[9px] font-bold text-[#5a86e5] dark:text-blue-400 uppercase tracking-wider line-clamp-1">
                                        {{ $kategoriLabel[$kategori] ?? $kategori }}
                                    </p>
                                    @if($buku->kode_buku)
                                        <span class="shrink-0 px-1.5 py-0.5 rounded bg-purple-50 dark:bg-purple-500/15 text-purple-600 dark:text-purple-400 font-mono text-[9px] font-bold">
                                            {{ $buku->kode_buku }}
                                        </span>
                                    @endif
                                </div>

                                <h4 class="font-extrabold text-gray-900 dark:text-slate-100 text-xs sm:text-[13px] leading-snug line-clamp-2 mb-0.5 min-h-[2.1rem]" title="{{ $buku->judul }}">
                                    {{ $buku->judul }}
                                </h4>
                                <p class="text-[11px] text-gray-400 dark:text-slate-500 line-clamp-1 mb-2.5" title="{{ $buku->pengarang ?: '-' }}">
                                    {{ $buku->pengarang ?: '-' }}
                                </p>

                                <button type="button" @click="toggleBook({{ $buku->id }})"
                                        class="mt-auto w-full py-1.5 sm:py-2 rounded-xl text-xs font-bold border flex items-center justify-center gap-1.5 transition cursor-pointer"
                                        :class="isSelected({{ $buku->id }})
                                            ? 'bg-red-50 text-red-500 border-red-200 hover:bg-red-500 hover:text-white dark:bg-red-500/10 dark:border-red-500/30'
                                            : (maxLimit <= 0
                                                ? 'bg-gray-100 text-gray-400 border-gray-200 dark:bg-slate-900 dark:border-slate-700 dark:text-slate-500 cursor-not-allowed'
                                                : 'bg-white text-[#5a86e5] border-gray-200 hover:border-[#5a86e5] dark:bg-slate-800 dark:border-slate-600 dark:hover:border-blue-500')">
                                    <i class="text-sm" :class="isSelected({{ $buku->id }}) ? 'ph ph-x-circle' : (maxLimit <= 0 ? 'ph ph-lock' : 'ph ph-plus-circle')"></i>
                                    <span x-text="isSelected({{ $buku->id }}) ? 'Batal' : (maxLimit <= 0 ? 'Kuota Penuh' : 'Pilih')"></span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            @endif
        </section>

        <!-- Keterangan Hasil Filter -->
        <div x-show="searchQuery.length > 0 || searchCategory !== ''" x-cloak class="mt-8 text-center text-sm text-gray-500 dark:text-slate-400">
            Menampilkan hasil
            <span x-show="searchQuery.length > 0">untuk "<strong class="text-[#5a86e5] dark:text-blue-400" x-text="searchQuery"></strong>"</span>
            <span x-show="searchCategory !== ''">di kategori <strong class="text-[#5a86e5] dark:text-blue-400" x-text="getCategoryShortName()"></strong></span>
        </div>
    </main>

    <!-- FLOATING BAR: KONFIRMASI PINJAM -->
    <div class="fixed bottom-0 inset-x-0 bg-white dark:bg-slate-900 border-t border-gray-200 dark:border-slate-800 shadow-[0_-10px_40px_rgba(0,0,0,0.08)] z-50 transition-transform duration-300"
         :class="selectedIds.length > 0 ? 'translate-y-0' : 'translate-y-full'">
        <div class="max-w-7xl mx-auto px-4 py-3.5 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div>
                <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400">
                    Buku Terpilih • Batas kembali <strong class="text-gray-700 dark:text-slate-200">{{ $tglBatasKembali }}</strong>
                </p>
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl font-extrabold text-[#5a86e5] dark:text-blue-400" x-text="selectedIds.length"></span>
                    <span class="text-sm text-gray-400 dark:text-slate-500 font-medium">/ {{ $kuotaTersisa }} Sisa Kuota</span>
                </div>
            </div>

            <form action="{{ route('kiosk.store') }}" method="POST" id="formSubmitPeminjaman"
                  class="w-full sm:w-auto" onsubmit="event.preventDefault(); konfirmasiSelesai()">
                @csrf
                <template x-for="id in selectedIds" :key="id">
                    <input type="hidden" name="buku_ids[]" :value="id">
                </template>
                <button type="submit" class="w-full sm:w-auto bg-[#5a86e5] hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700 text-white px-7 py-3 rounded-full font-bold text-base shadow-lg flex items-center justify-center gap-2 cursor-pointer">
                    Selesaikan Peminjaman <i class="ph ph-check-circle text-xl"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL PERINGATAN BATAS MAKSIMAL -->
    <div x-show="showLimitModal" x-cloak x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div @click.away="showLimitModal = false" x-transition class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-7 w-full max-w-sm shadow-2xl text-center border dark:border-slate-700">
            <div class="w-16 h-16 bg-red-50 dark:bg-red-500/10 text-red-500 dark:text-red-400 rounded-full flex items-center justify-center mx-auto mb-4 border border-red-100 dark:border-red-500/20">
                <i class="ph ph-warning-octagon text-4xl"></i>
            </div>
            <h3 class="text-xl font-black text-gray-900 dark:text-slate-100 mb-2">Batas Maksimal!</h3>
            <p class="text-gray-500 dark:text-slate-400 text-sm mb-6 leading-relaxed" x-html="getLimitMessage()"></p>
            <button @click="showLimitModal = false" type="button" class="w-full bg-gray-900 dark:bg-slate-900 hover:bg-black text-white font-bold py-3 px-4 rounded-xl shadow-lg border dark:border-slate-700 cursor-pointer">
                Saya Mengerti
            </button>
        </div>
    </div>

</body>
</html>
