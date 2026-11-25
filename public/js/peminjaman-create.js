document.addEventListener('DOMContentLoaded', function () {
    const inputPinjam = document.getElementById('tanggal_pinjam');
    const inputKembali = document.getElementById('tanggal_kembali');

    if (!inputPinjam || !inputKembali) return;

    const batasHari = parseInt(inputKembali.dataset.batasHari, 10) || 7;
    const hasOldTanggalKembali = inputKembali.dataset.hasOld === '1';

    function otomatisIsiTanggalKembali() {
        if (!inputPinjam.value) return;

        const tgl = new Date(inputPinjam.value);
        tgl.setDate(tgl.getDate() + batasHari);

        const yyyy = tgl.getFullYear();
        const mm = String(tgl.getMonth() + 1).padStart(2, '0');
        const dd = String(tgl.getDate()).padStart(2, '0');

        inputKembali.value = `${yyyy}-${mm}-${dd}`;
        inputKembali.min = inputPinjam.value;
    }

    if (!hasOldTanggalKembali) {
        otomatisIsiTanggalKembali();
    } else {
        inputKembali.min = inputPinjam.value;
    }

    inputPinjam.addEventListener('change', otomatisIsiTanggalKembali);
});
