document.addEventListener('DOMContentLoaded', () => {
    const formPencarian = document.getElementById('searchForm');
    const kolomPencarian = document.getElementById('searchInput');
    const wadahTabel = document.getElementById('table-container');
    const labelCari = document.getElementById('searchLabel');
    const ikonLoading = document.getElementById('loadingSpinner');

    formPencarian?.addEventListener('submit', (e) => e.preventDefault());
    if (!kolomPencarian || !wadahTabel) return;

    const urlDasar = formPencarian?.getAttribute('data-url') ?? '';
    let batasWaktu = null;

    const setLoading = (aktif) => {
        wadahTabel.style.opacity = aktif ? '0.5' : '1';
        labelCari?.classList.toggle('hidden', aktif);
        ikonLoading?.classList.toggle('hidden', !aktif);
    };

    kolomPencarian.addEventListener('input', () => {
        clearTimeout(batasWaktu);
        setLoading(true);

        batasWaktu = setTimeout(async () => {
            const urlTujuan = `${urlDasar}?search=${encodeURIComponent(kolomPencarian.value)}`;

            try {
                const respon = await fetch(urlTujuan, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const html = await respon.text();
                const dokumenBaru = new DOMParser().parseFromString(html, 'text/html');
                const wadahTabelBaru = dokumenBaru.getElementById('table-container');

                if (wadahTabelBaru) wadahTabel.innerHTML = wadahTabelBaru.innerHTML;
                window.history.pushState(null, '', urlTujuan);
            } catch (err) {
                console.error('Terjadi kesalahan saat mencari data:', err);
            } finally {
                setLoading(false);
            }
        }, 300);
    });
});
