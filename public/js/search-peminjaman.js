document.addEventListener('DOMContentLoaded', () => {
    const wadahTabel = document.getElementById('table-container');
    if (!wadahTabel) return;

    let batasWaktu = null;

    wadahTabel.addEventListener('submit', (e) => {
        if (e.target.closest('form')) e.preventDefault();
    });

    wadahTabel.addEventListener('input', (e) => {
        if (e.target.id !== 'searchInput') return;

        const kolomPencarian = e.target;
        const urlDasar = kolomPencarian.closest('form')?.getAttribute('action') ?? window.location.pathname;
        const filterAktif = new URLSearchParams(window.location.search).get('filter');
        const tbodySaatIni = wadahTabel.querySelector('tbody');

        clearTimeout(batasWaktu);
        if (tbodySaatIni) tbodySaatIni.style.opacity = '0.4';

        batasWaktu = setTimeout(async () => {
            const urlTujuan = `${urlDasar}?search=${encodeURIComponent(kolomPencarian.value)}${filterAktif ? `&filter=${encodeURIComponent(filterAktif)}` : ''}`;

            try {
                const respon = await fetch(urlTujuan, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const dokumenBaru = new DOMParser().parseFromString(await respon.text(), 'text/html');

                const tbodyBaru = dokumenBaru.querySelector('#table-container tbody');
                if (tbodyBaru && tbodySaatIni) tbodySaatIni.innerHTML = tbodyBaru.innerHTML;

                const paginationSaatIni = document.getElementById('area-pagination');
                const paginationBaru = dokumenBaru.getElementById('area-pagination');
                if (paginationBaru && paginationSaatIni) paginationSaatIni.innerHTML = paginationBaru.innerHTML;

                window.history.pushState(null, '', urlTujuan);
            } catch (err) {
                console.error('Terjadi kesalahan pencarian AJAX:', err);
            } finally {
                if (tbodySaatIni) tbodySaatIni.style.opacity = '1';
            }
        }, 300);
    });
});
