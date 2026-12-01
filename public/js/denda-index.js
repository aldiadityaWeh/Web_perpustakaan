function konfirmasiAksiDenda(form, { title, text, icon, confirmButtonColor, confirmButtonText }) {
    const isDark = document.documentElement.classList.contains('dark');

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
        background: isDark ? '#1e293b' : '#ffffff',
        color: isDark ? '#f8fafc' : '#1e293b',
        customClass: {
            popup: 'rounded-2xl shadow-xl border ' + (isDark ? 'border-slate-700' : 'border-transparent'),
            confirmButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm',
            cancelButton: 'px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}

function konfirmasiTerimaGantiDenda(form) {
    konfirmasiAksiDenda(form, {
        title: 'Terima Buku Ganti?',
        text: 'Apakah siswa sudah menyerahkan buku fisik pengganti yang baru? Stok akan ditambahkan ke sistem.',
        icon: 'question',
        confirmButtonColor: '#f59e0b',
        confirmButtonText: 'Ya, Terima & Putar Stok',
    });
}

function konfirmasiHapusDenda(form) {
    konfirmasiAksiDenda(form, {
        title: 'Hapus Tagihan Denda?',
        text: 'Transaksi dan tagihan denda ini akan dihapus permanen dari sistem.',
        icon: 'warning',
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'Ya, Hapus!',
    });
}
