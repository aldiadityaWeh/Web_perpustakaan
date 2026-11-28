window.konfirmasiTerimaGanti = (form) => {
    const isDark = document.documentElement.classList.contains('dark');

    Swal.fire({
        title: 'Terima Buku Ganti?',
        text: 'Apakah siswa sudah menyerahkan buku fisik pengganti yang baru? Stok akan ditambahkan ke sistem.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Terima & Putar Stok',
        cancelButtonText: 'Batal',
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        customClass: {
            popup: 'rounded-3xl shadow-2xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-6 py-2.5 rounded-full text-sm font-bold shadow-md',
            cancelButton: 'px-6 py-2.5 rounded-full text-sm font-bold shadow-md',
        },
    }).then((result) => {
        if (!result.isConfirmed) return;

        Swal.fire({
            title: 'Memproses Stok...',
            allowOutsideClick: false,
            showConfirmButton: false,
            background: isDark ? '#1e293b' : '#ffffff',
            color: isDark ? '#f8fafc' : '#1e293b',
            didOpen: () => Swal.showLoading(),
        });
        form.submit();
    });
};

window.konfirmasiHapusPeminjaman = (form) => {
    const isDark = document.documentElement.classList.contains('dark');

    Swal.fire({
        title: 'Hapus Transaksi?',
        text: 'Transaksi ini akan dihapus permanen. Jika status masih dipinjam, stok buku akan otomatis dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: isDark ? '#334155' : '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        customClass: {
            popup: 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
            cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
        },
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
};
