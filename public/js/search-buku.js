document.addEventListener('DOMContentLoaded', () => {
    const formPencarianBuku = document.getElementById('searchFormBuku');
    const kolomPencarianBuku = document.getElementById('searchInputBuku');
    const wadahTabelBuku = document.getElementById('table-container-buku');
    const labelCariBuku = document.getElementById('searchLabelBuku');
    const ikonLoadingBuku = document.getElementById('loadingSpinnerBuku');

    formPencarianBuku?.addEventListener('submit', (e) => e.preventDefault());
    if (!kolomPencarianBuku || !wadahTabelBuku) return;

    const urlDasarBuku = formPencarianBuku?.getAttribute('data-url') ?? '';
    let batasWaktuBuku = null;

    const setLoading = (aktif) => {
        wadahTabelBuku.style.opacity = aktif ? '0.5' : '1';
        labelCariBuku?.classList.toggle('hidden', aktif);
        ikonLoadingBuku?.classList.toggle('hidden', !aktif);
    };

    kolomPencarianBuku.addEventListener('input', () => {
        clearTimeout(batasWaktuBuku);
        setLoading(true);

        batasWaktuBuku = setTimeout(async () => {
            const urlTujuan = `${urlDasarBuku}?search=${encodeURIComponent(kolomPencarianBuku.value)}`;

            try {
                const respon = await fetch(urlTujuan, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const html = await respon.text();
                const dokumenBaru = new DOMParser().parseFromString(html, 'text/html');
                const wadahTabelBaru = dokumenBaru.getElementById('table-container-buku');

                if (wadahTabelBaru) wadahTabelBuku.innerHTML = wadahTabelBaru.innerHTML;
                window.history.pushState(null, '', urlTujuan);
            } catch (err) {
                console.error('Terjadi kesalahan saat mencari data buku:', err);
            } finally {
                setLoading(false);
            }
        }, 300);
    });
});
