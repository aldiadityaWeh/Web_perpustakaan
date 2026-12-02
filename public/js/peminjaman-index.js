const getSwalBase = () => {
    const isDark = document.documentElement.classList.contains('dark');
    return {
        isDark,
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        cancelButtonColor: isDark ? '#334155' : '#6b7280',
        customClass: {
            popup: 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
            cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm text-white',
        },
    };
};

const showLoadingSwal = (title, theme) => {
    Swal.fire({
        title,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        background: theme.background,
        color: theme.color,
        customClass: { popup: theme.customClass.popup },
        didOpen: () => Swal.showLoading(),
    });
};

window.konfirmasiTerimaGanti = (form) => {
    const targetForm = typeof form === 'string' ? document.getElementById(form) : form;
    if (!targetForm || typeof Swal === 'undefined') return;

    const theme = getSwalBase();

    Swal.fire({
        title: 'Terima Buku Ganti?',
        text: 'Apakah siswa sudah menyerahkan buku fisik pengganti yang baru? Stok akan ditambahkan ke sistem.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: theme.cancelButtonColor,
        confirmButtonText: 'Ya, Terima & Putar Stok',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        background: theme.background,
        color: theme.color,
        customClass: theme.customClass,
    }).then((result) => {
        if (!result.isConfirmed) return;
        showLoadingSwal('Memproses Stok...', theme);
        targetForm.submit();
    });
};

window.konfirmasiHapusPeminjaman = (form) => {
    const targetForm = typeof form === 'string' ? document.getElementById(form) : form;
    if (!targetForm || typeof Swal === 'undefined') return;

    const theme = getSwalBase();

    Swal.fire({
        title: 'Hapus Transaksi?',
        text: 'Transaksi ini akan dihapus permanen. Jika status masih dipinjam, stok buku akan otomatis dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: theme.cancelButtonColor,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        background: theme.background,
        color: theme.color,
        customClass: theme.customClass,
    }).then((result) => {
        if (!result.isConfirmed) return;
        showLoadingSwal('Menghapus Transaksi...', theme);
        targetForm.submit();
    });
};
