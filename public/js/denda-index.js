const konfirmasiAksiDenda = (form, { title, text, icon, confirmButtonColor, confirmButtonText, loadingTitle }) => {
    const targetForm = typeof form === 'string' ? document.getElementById(form) : form;
    if (!targetForm || typeof Swal === 'undefined') return;

    const isDark = document.documentElement.classList.contains('dark');
    const popupClass = 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent');
    const background = isDark ? '#1e293b' : '#ffffff';
    const color = isDark ? '#f8fafc' : '#1e293b';

    Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonColor,
        cancelButtonColor: isDark ? '#334155' : '#6b7280',
        confirmButtonText,
        cancelButtonText: 'Batal',
        reverseButtons: true,
        background,
        color,
        customClass: {
            popup: popupClass,
            confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
            cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm text-white',
        },
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            title: loadingTitle || 'Memproses...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            background,
            color,
            customClass: { popup: popupClass },
            didOpen: () => Swal.showLoading(),
        });
        targetForm.submit();
    });
};

window.konfirmasiTerimaGantiDenda = (form) => {
    konfirmasiAksiDenda(form, {
        title: 'Terima Buku Ganti?',
        text: 'Apakah siswa sudah menyerahkan buku fisik pengganti yang baru? Stok akan ditambahkan ke sistem.',
        icon: 'question',
        confirmButtonColor: '#f59e0b',
        confirmButtonText: 'Ya, Terima & Putar Stok',
        loadingTitle: 'Memproses Stok...',
    });
};

window.konfirmasiHapusDenda = (form) => {
    konfirmasiAksiDenda(form, {
        title: 'Hapus Tagihan Denda?',
        text: 'Transaksi dan tagihan denda ini akan dihapus permanen dari sistem.',
        icon: 'warning',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Hapus!',
        loadingTitle: 'Menghapus Tagihan...',
    });
};
