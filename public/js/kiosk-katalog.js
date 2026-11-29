// 1. KONFIGURASI IKON & WARNA KATEGORI DDC

const KATEGORI_DDC = {
    '000': { icon: 'ph-fill ph-desktop',               badge: 'bg-indigo-100 text-indigo-600 dark:bg-indigo-500/20 dark:text-indigo-400',    label: '000 - Komputer' },
    '100': { icon: 'ph-fill ph-brain',                 badge: 'bg-purple-100 text-purple-600 dark:bg-purple-500/20 dark:text-purple-400',    label: '100 - Filsafat' },
    '200': { icon: 'ph-fill ph-mosque',                badge: 'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-400', label: '200 - Agama' },
    '300': { icon: 'ph-fill ph-users-three',           badge: 'bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400',         label: '300 - Sosial' },
    '400': { icon: 'ph-fill ph-translate',             badge: 'bg-pink-100 text-pink-600 dark:bg-pink-500/20 dark:text-pink-400',             label: '400 - Bahasa' },
    '500': { icon: 'ph-fill ph-atom',                  badge: 'bg-cyan-100 text-cyan-600 dark:bg-cyan-500/20 dark:text-cyan-400',             label: '500 - Sains' },
    '600': { icon: 'ph-fill ph-cpu',                   badge: 'bg-blue-100 text-blue-600 dark:bg-blue-500/20 dark:text-blue-400',             label: '600 - Teknologi' },
    '700': { icon: 'ph-fill ph-palette',               badge: 'bg-rose-100 text-rose-600 dark:bg-rose-500/20 dark:text-rose-400',             label: '700 - Seni & Olahraga' },
    '800': { icon: 'ph-fill ph-book-open-text',        badge: 'bg-violet-100 text-violet-600 dark:bg-violet-500/20 dark:text-violet-400',     label: '800 - Sastra' },
    '900': { icon: 'ph-fill ph-globe-hemisphere-east', badge: 'bg-teal-100 text-teal-600 dark:bg-teal-500/20 dark:text-teal-400',             label: '900 - Sejarah' },
};

// =========================================================
// 2. STATE & LOGIKA ALPINE.JS UNTUK KATALOG KIOSK
// =========================================================
document.addEventListener('alpine:init', () => {
    Alpine.data('kioskApp', (sisaKuota, totalMaksBuku, sedangDipinjam) => ({
        darkMode: localStorage.getItem('darkMode') === 'true',
        selectedIds: [],
        maxLimit: Number(sisaKuota) || 0,
        totalMax: Number(totalMaksBuku) || 3,
        activeLoans: Number(sedangDipinjam) || 0,
        showLimitModal: false,
        searchQuery: '',
        searchCategory: '',

        init() {
            this.$watch('darkMode', (val) => localStorage.setItem('darkMode', val));
        },

        toggleTheme() {
            this.darkMode = !this.darkMode;
        },

        // Helper tampilan filter kategori
        getCategoryIcon(code = this.searchCategory) {
            return KATEGORI_DDC[code]?.icon ?? 'ph-bold ph-funnel';
        },

        getCategoryBadgeClass(code = this.searchCategory) {
            return KATEGORI_DDC[code]?.badge ?? 'bg-gray-100 text-gray-500 dark:bg-slate-800 dark:text-slate-400';
        },

        getCategoryShortName() {
            return KATEGORI_DDC[this.searchCategory]?.label ?? 'Semua Kategori';
        },

        // Pilih atau batalkan buku
        isSelected(id) {
            return this.selectedIds.includes(id);
        },

        toggleBook(id) {
            if (this.isSelected(id)) {
                this.selectedIds = this.selectedIds.filter((item) => item !== id);
                return;
            }

            if (this.maxLimit <= 0 || this.selectedIds.length >= this.maxLimit) {
                this.showLimitModal = true;
                return;
            }

            this.selectedIds.push(id);
        },

        // Pesan modal saat kuota habis / tercapai
        getLimitMessage() {
            if (this.maxLimit <= 0) {
                return `Kamu sedang meminjam <strong class="text-red-500">${this.activeLoans} buku</strong> dan sudah mencapai batas maksimal (<strong class="text-[#5a86e5] dark:text-blue-400">${this.totalMax} buku</strong>). Kembalikan buku sebelumnya terlebih dahulu.`;
            }
            if (this.activeLoans > 0) {
                return `Kamu masih meminjam <strong>${this.activeLoans} buku</strong>. Sisa kuota yang bisa kamu pinjam saat ini maksimal <strong class="text-[#5a86e5] dark:text-blue-400">${this.maxLimit} buku</strong> lagi.`;
            }
            return `Maaf, aturan perpustakaan membatasi peminjaman maksimal <strong class="text-[#5a86e5] dark:text-blue-400 text-base">${this.totalMax}</strong> buku.`;
        },

        // Filter pencarian judul, pengarang, kode buku & kategori
        matchesSearch(judul, pengarang, kodeBuku, kategoriId) {
            if (this.searchCategory !== '' && kategoriId !== this.searchCategory) return false;

            const keyword = this.searchQuery.trim().toLowerCase();
            if (keyword === '') return true;

            return `${judul} ${pengarang} ${kodeBuku}`.toLowerCase().includes(keyword);
        },
    }));
});

// =========================================================
// 3. KONFIRMASI & FLASH ALERT SWEETALERT2
// =========================================================
function getSwalTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        customClass: {
            popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-8 py-2.5 rounded-full text-sm font-bold shadow-md',
            cancelButton: 'px-8 py-2.5 rounded-full text-sm font-bold shadow-md',
        },
    };
}

function konfirmasiSelesai() {
    const theme = getSwalTheme();
    const { batasKembali = '-', maksHari = '7' } = document.body.dataset;

    Swal.fire({
        ...theme,
        title: 'Konfirmasi Peminjaman',
        html: `Apakah kamu yakin ingin meminjam buku yang dipilih?<br><span class="text-xs opacity-75">Batas pengembalian: <strong>${batasKembali}</strong> (${maksHari} hari)</span>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#5a86e5',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Pinjam',
        cancelButtonText: 'Batal',
        allowOutsideClick: false,
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            ...theme,
            title: 'Memproses Data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading(),
        });
        document.getElementById('formSubmitPeminjaman').submit();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const { flashSuccess, flashError } = document.body.dataset;

    if (flashSuccess) {
        Swal.fire({
            ...getSwalTheme(),
            title: 'Peminjaman Selesai!',
            text: flashSuccess,
            icon: 'success',
            confirmButtonColor: '#5a86e5',
        });
    } else if (flashError) {
        Swal.fire({
            ...getSwalTheme(),
            title: 'Peminjaman Ditolak',
            text: flashError,
            icon: 'error',
            confirmButtonColor: '#ef4444',
        });
    }
});
