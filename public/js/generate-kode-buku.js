document.addEventListener('DOMContentLoaded', function () {
    const kategoriSelect = document.getElementById('kategori');
    const ddcInput = document.getElementById('ddc');
    const kodeBukuInput = document.getElementById('kode_buku');

    if (!kategoriSelect || !ddcInput || !kodeBukuInput) return;

    const generateUrl = kodeBukuInput.dataset.url;
    let debounceTimer;

    async function updateKodeBuku() {
        const kategori = kategoriSelect.value;
        const ddc = ddcInput.value.trim();

        if (!kategori && !ddc) {
            kodeBukuInput.value = '';
            return;
        }

        kodeBukuInput.placeholder = 'Membuat kode...';

        try {
            const url = new URL(generateUrl, window.location.origin);
            url.searchParams.set('kategori', kategori);
            url.searchParams.set('ddc', ddc);

            const response = await fetch(url.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            kodeBukuInput.value = data.kode_buku || '';
        } catch (error) {
            console.error('Gagal generate kode buku:', error);
        }
    }

    kategoriSelect.addEventListener('change', updateKodeBuku);
    ddcInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(updateKodeBuku, 300);
    });

    // Jalankan otomatis jika nilai lama terisi (misalnya setelah validasi form lain gagal)
    if (kategoriSelect.value || ddcInput.value.trim()) {
        updateKodeBuku();
    }
});
