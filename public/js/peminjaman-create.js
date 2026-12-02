window.formPeminjaman = (init = {}) => ({
    ...init,
    semuaAnggota: Array.isArray(init.semuaAnggota) ? init.semuaAnggota : [],
    semuaBuku: Array.isArray(init.semuaBuku) ? init.semuaBuku : [],
    bukuDipilihIds: Array.isArray(init.bukuDipilihIds) ? [...new Set(init.bukuDipilihIds.map(String))] : [],
    kelasDipilih: init.kelasDipilih ?? '',
    kategoriDipilih: init.kategoriDipilih ?? '',
    maksBuku: Math.max(0, Number(init.maksBuku ?? 3)),
    submitting: false,
    cariBuku: '',
    daftarKelas: Array.isArray(init.daftarKelas) && init.daftarKelas.length
        ? init.daftarKelas
        : ['1A', '1B', '1C', '2A', '2B', '2C', '3A', '3B', '3C', '4A', '4B', '4C', '5A', '5B', '5C', '6A', '6B', '6C'],
    kategoriList: Array.isArray(init.kategoriList) && init.kategoriList.length
        ? init.kategoriList
        : [
            { id: '000', nama: '000 - Komputer, Informasi & Referensi' },
            { id: '100', nama: '100 - Filsafat & Psikologi' },
            { id: '200', nama: '200 - Agama' },
            { id: '300', nama: '300 - Ilmu Sosial' },
            { id: '400', nama: '400 - Bahasa' },
            { id: '500', nama: '500 - Sains & Matematika' },
            { id: '600', nama: '600 - Teknologi & Ilmu Terapan' },
            { id: '700', nama: '700 - Kesenian, Hiburan & Olahraga' },
            { id: '800', nama: '800 - Kesusastraan (Sastra)' },
            { id: '900', nama: '900 - Sejarah & Geografi' },
        ],

    get anggotaDiKelas() {
        return this.semuaAnggota.filter(a => String(a.kelas ?? '') === String(this.kelasDipilih));
    },

    get bukuTampil() {
        const q = this.cariBuku.trim().toLowerCase();
        if (!this.kategoriDipilih && !q) return [];

        return this.semuaBuku.filter(b => {
            const okKat = !this.kategoriDipilih || this.kategoriDipilih === 'all' || String(b.kategori ?? '') === String(this.kategoriDipilih);
            const okCari = !q || [b.judul, b.kode_buku, b.pengarang, b.ddc, b.isbn].some(v => String(v ?? '').toLowerCase().includes(q));
            return okKat && okCari;
        });
    },

    get daftarBukuDipilih() {
        return this.bukuDipilihIds
            .map(id => this.semuaBuku.find(b => String(b.id) === String(id)))
            .filter(Boolean);
    },

    get labelKategoriAktif() {
        if (this.kategoriDipilih === 'all') return 'Semua Kategori DDC';
        return this.kategoriList.find(k => String(k.id) === String(this.kategoriDipilih))?.nama ?? 'Belum Memilih DDC';
    },

    isTerpilih(id) {
        return this.bukuDipilihIds.includes(String(id));
    },

    toggleBuku(id) {
        const s = String(id);
        if (this.isTerpilih(s)) {
            this.hapusBuku(s);
            return;
        }

        if (this.bukuDipilihIds.length >= this.maksBuku) return;

        const buku = this.semuaBuku.find(b => String(b.id) === s);
        if (buku && buku.stok !== undefined && Number(buku.stok) <= 0) return;

        this.bukuDipilihIds.push(s);
    },

    hapusBuku(id) {
        this.bukuDipilihIds = this.bukuDipilihIds.filter(i => i !== String(id));
    },
});
