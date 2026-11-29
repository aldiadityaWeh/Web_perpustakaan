window.konfirmasiHapusKas = (form) => {
    const isDark = document.documentElement.classList.contains('dark');

    Swal.fire({
        title: 'Hapus Riwayat Kas?',
        text: 'Data transaksi ini akan dihapus permanen dan mengurangi total saldo kas denda.',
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