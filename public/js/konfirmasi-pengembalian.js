window.konfirmasiHapusPengembalian = (form) => {
    const targetForm = typeof form === 'string' ? document.getElementById(form) : form;
    if (!targetForm || typeof Swal === 'undefined') return;

    const isDark = document.documentElement.classList.contains('dark');
    const popupClass = 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent');
    const background = isDark ? '#1e293b' : '#ffffff';
    const color = isDark ? '#f8fafc' : '#1e293b';

    Swal.fire({
        title: 'Hapus Riwayat Pengembalian?',
        text: 'Data riwayat transaksi ini akan dihapus permanen dari sistem.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: isDark ? '#334155' : '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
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
            title: 'Menghapus Riwayat...',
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
