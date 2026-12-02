document.addEventListener('DOMContentLoaded', () => {
    const kategoriSelect = document.getElementById('kategori');
    const ddcInput = document.getElementById('ddc');
    const kodeBukuInput = document.getElementById('kode_buku');

    if (!kategoriSelect || !ddcInput || !kodeBukuInput) return;

    const generateUrl = kodeBukuInput.dataset.url;
    if (!generateUrl) return;

    const defaultPlaceholder = kodeBukuInput.placeholder;
    let debounceTimer = null;
    let activeController = null;

    async function updateKodeBuku() {
        const kategori = kategoriSelect.value.trim();
        const ddc = ddcInput.value.trim();

        if (activeController) {
            activeController.abort();
            activeController = null;
        }

        if (!kategori && !ddc) {
            kodeBukuInput.value = '';
            kodeBukuInput.placeholder = defaultPlaceholder;
            return;
        }

        const controller = new AbortController();
        activeController = controller;
        kodeBukuInput.placeholder = 'Membuat kode...';

        try {
            const url = new URL(generateUrl, window.location.origin);
            url.searchParams.set('kategori', kategori);
            url.searchParams.set('ddc', ddc);

            const response = await fetch(url.toString(), {
                signal: controller.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const data = await response.json();
            kodeBukuInput.value = data.kode_buku ?? '';
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('Gagal generate kode buku:', error);
            }
        } finally {
            if (activeController === controller) {
                activeController = null;
                kodeBukuInput.placeholder = defaultPlaceholder;
            }
        }
    }

    kategoriSelect.addEventListener('change', () => {
        clearTimeout(debounceTimer);
        updateKodeBuku();
    });

    ddcInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(updateKodeBuku, 300);
    });

    if (!kodeBukuInput.value.trim() && (kategoriSelect.value || ddcInput.value.trim())) {
        updateKodeBuku();
    }
});
