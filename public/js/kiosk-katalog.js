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

document.addEventListener('alpine:init', () => {
    Alpine.data('kioskApp', (sisaKuota, totalMaksBuku, sedangDipinjam) => ({
        darkMode: localStorage.getItem('darkMode') === 'true',
        selectedIds: [],
        maxLimit: Math.max(0, Number(sisaKuota) || 0),
        totalMax: Math.max(1, Number(totalMaksBuku) || 3),
        activeLoans: Math.max(0, Number(sedangDipinjam) || 0),
        showLimitModal: false,
        searchQuery: '',
        searchCategory: '',

        init() {
            this.$watch('darkMode', (val) => localStorage.setItem('darkMode', val));
        },

        toggleTheme() {
            this.darkMode = !this.darkMode;
        },

        getCategoryIcon(code = this.searchCategory) {
            return KATEGORI_DDC[String(code)]?.icon ?? 'ph-bold ph-funnel';
        },

        getCategoryBadgeClass(code = this.searchCategory) {
            return KATEGORI_DDC[String(code)]?.badge ?? 'bg-gray-100 text-gray-500 dark:bg-slate-800 dark:text-slate-400';
        },

        getCategoryShortName() {
            return KATEGORI_DDC[String(this.searchCategory)]?.label ?? 'Semua Kategori';
        },

        isSelected(id) {
            return this.selectedIds.includes(String(id));
        },

        toggleBook(id) {
            const bookId = String(id);
            if (this.isSelected(bookId)) {
                this.selectedIds = this.selectedIds.filter((item) => item !== bookId);
                return;
            }

            if (this.maxLimit <= 0 || this.selectedIds.length >= this.maxLimit) {
                this.showLimitModal = true;
                return;
            }

            this.selectedIds.push(bookId);
        },

        getLimitMessage() {
            if (this.maxLimit <= 0) {
                return `Kamu sedang meminjam <strong class="text-red-500">${this.activeLoans} buku</strong> dan sudah mencapai batas maksimal (<strong class="text-[#5a86e5] dark:text-blue-400">${this.totalMax} buku</strong>). Kembalikan buku sebelumnya terlebih dahulu.`;
            }
            if (this.activeLoans > 0) {
                return `Kamu masih meminjam <strong>${this.activeLoans} buku</strong>. Sisa kuota yang bisa kamu pinjam saat ini maksimal <strong class="text-[#5a86e5] dark:text-blue-400">${this.maxLimit} buku</strong> lagi.`;
            }
            return `Maaf, aturan perpustakaan membatasi peminjaman maksimal <strong class="text-[#5a86e5] dark:text-blue-400 text-base">${this.totalMax}</strong> buku.`;
        },

        matchesSearch(judul, pengarang, kodeBuku, kategoriId) {
            if (this.searchCategory !== '' && String(kategoriId ?? '') !== String(this.searchCategory)) {
                return false;
            }

            const keyword = this.searchQuery.trim().toLowerCase();
            if (keyword === '') return true;

            return `${judul ?? ''} ${pengarang ?? ''} ${kodeBuku ?? ''}`.toLowerCase().includes(keyword);
        },
    }));
});

function getSwalTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        cancelButtonColor: isDark ? '#334155' : '#6b7280',
        customClass: {
            popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-7 py-2.5 rounded-full text-sm font-bold shadow-md',
            cancelButton: 'px-7 py-2.5 rounded-full text-sm font-bold shadow-md text-white',
        },
    };
}

window.konfirmasiSelesai = () => {
    const form = document.getElementById('formSubmitPeminjaman');
    if (!form) return;

    const jumlahBuku = form.querySelectorAll('input[name="buku_ids[]"]').length;
    if (jumlahBuku === 0) return;

    if (typeof Swal === 'undefined') {
        form.submit();
        return;
    }

    const theme = getSwalTheme();
    const { batasKembali = '-', maksHari = '7' } = document.body.dataset;

    Swal.fire({
        background: theme.background,
        color: theme.color,
        customClass: theme.customClass,
        title: 'Konfirmasi Peminjaman',
        html: `Apakah kamu yakin ingin meminjam <strong>${jumlahBuku} buku</strong> yang dipilih?<br><span class="text-xs opacity-75">Batas pengembalian: <strong>${batasKembali}</strong> (${maksHari} hari)</span>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#5a86e5',
        cancelButtonColor: theme.cancelButtonColor,
        confirmButtonText: 'Ya, Pinjam',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        allowOutsideClick: false,
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            background: theme.background,
            color: theme.color,
            customClass: { popup: theme.customClass.popup },
            title: 'Memproses Data...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading(),
        });
        form.submit();
    });
};

document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swal === 'undefined') return;

    const { flashSuccess, flashError } = document.body.dataset;
    const theme = getSwalTheme();

    if (flashSuccess) {
        Swal.fire({
            background: theme.background,
            color: theme.color,
            customClass: theme.customClass,
            title: 'Peminjaman Selesai!',
            text: flashSuccess,
            icon: 'success',
            confirmButtonColor: '#5a86e5',
        });
    } else if (flashError) {
        Swal.fire({
            background: theme.background,
            color: theme.color,
            customClass: theme.customClass,
            title: 'Peminjaman Ditolak',
            text: flashError,
            icon: 'error',
            confirmButtonColor: '#ef4444',
        });
    }
});
