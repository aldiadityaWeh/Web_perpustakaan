<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();

        // Logika Live Search AJAX & Pencarian Buku (Kode Buku, Judul, Pengarang, ISBN, Kategori, DDC)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_buku', 'like', '%' . $search . '%')
                  ->orWhere('judul', 'like', '%' . $search . '%')
                  ->orWhere('pengarang', 'like', '%' . $search . '%')
                  ->orWhere('isbn', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%')
                  ->orWhere('ddc', 'like', '%' . $search . '%');
            });
        }

        // Batasi 5 data per halaman dengan pagination
        $bukus = $query->latest()->paginate(5)->withQueryString();

        // Ambil daftar kategori (DDC Utama) yang unik dari database untuk Dropdown Cetak Massal
        $kategoriTersedia = Buku::select('kategori')
            ->whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Jika request datang dari AJAX (Live Search), kembalikan hanya bagian view-nya saja
        if ($request->ajax()) {
            return view('admin.buku.index', compact('bukus', 'kategoriTersedia'));
        }

        return view('admin.buku.index', compact('bukus', 'kategoriTersedia'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn' => 'required|digits_between:5,15|unique:buku,isbn',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1980|max:' . date('Y'),
            'kategori' => 'required|string|in:000,100,200,300,400,500,600,700,800,900',
            'ddc' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'rak' => 'required|string|max:50',
            'gambar_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'isbn.digits_between' => 'ISBN harus terdiri dari 5 hingga 15 angka.',
            'kategori.in' => 'Kategori utama tidak valid. Silakan pilih dari standar DDC.'
        ]);

        // Generate Kode Buku otomatis berdasarkan DDC / Kategori Utama
        $ddcBersih = isset($validated['ddc']) ? trim($validated['ddc']) : null;
        $validated['ddc'] = $ddcBersih !== '' ? $ddcBersih : null;
        $validated['kode_buku'] = $this->buatKodeBukuOtomatis($validated['kategori'], $validated['ddc']);

        if ($request->hasFile('gambar_sampul')) {
            $validated['gambar_sampul'] = $request->file('gambar_sampul')->store('sampul-buku', 'public');
        }

        Buku::create($validated);

        return redirect()->route('buku.index')->with('success', 'Data buku baru berhasil disimpan dengan kode ' . $validated['kode_buku'] . '!');
    }

    public function show(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'isbn' => 'required|digits_between:5,15|unique:buku,isbn,' . $buku->id,
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer|min:1980|max:' . date('Y'),
            'kategori' => 'required|string|in:000,100,200,300,400,500,600,700,800,900',
            'ddc' => 'nullable|string|max:50',
            'stok' => 'required|integer|min:0',
            'rak' => 'required|string|max:50',
            'gambar_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'isbn.digits_between' => 'ISBN harus terdiri dari 5 hingga 15 angka.',
            'kategori.in' => 'Kategori utama tidak valid. Silakan pilih dari standar DDC.'
        ]);

        $ddcBaru = isset($validated['ddc']) && trim($validated['ddc']) !== '' ? trim($validated['ddc']) : null;
        $validated['ddc'] = $ddcBaru;

        // Generate ulang otomatis hanya jika kode lama masih kosong ATAU Kategori/DDC berubah
        $ddcLama = $buku->ddc !== null && trim($buku->ddc) !== '' ? trim($buku->ddc) : null;
        if (empty($buku->kode_buku) || $buku->kategori !== $validated['kategori'] || $ddcLama !== $ddcBaru) {
            $validated['kode_buku'] = $this->buatKodeBukuOtomatis($validated['kategori'], $ddcBaru);
        }

        if ($request->hasFile('gambar_sampul')) {
            if ($buku->gambar_sampul) {
                Storage::disk('public')->delete($buku->gambar_sampul);
            }
            $validated['gambar_sampul'] = $request->file('gambar_sampul')->store('sampul-buku', 'public');
        }

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus file gambar dari storage jika ada
        if ($buku->gambar_sampul) {
            Storage::disk('public')->delete($buku->gambar_sampul);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }

    // Fungsi untuk Cetak 1 Label Buku
    public function cetakLabel($id)
    {
        // Ubah menjadi collection agar loop di view tetap aman
        $buku = Buku::where('id', $id)->get();
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        return view('admin.buku.cetak-label', compact('buku', 'pengaturan'));
    }

    // Fungsi Baru untuk Cetak Massal Per Kategori DDC Utama
    public function cetakMassal(Request $request)
    {
        $request->validate([
            'kategori' => 'required|string'
        ]);

        // Tarik semua buku yang kategorinya sesuai
        $buku = Buku::where('kategori', $request->kategori)->orderBy('judul')->get();
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        if ($buku->isEmpty()) {
            return back()->with('error', 'Tidak ada buku dalam kategori tersebut.');
        }

        return view('admin.buku.cetak-label', compact('buku', 'pengaturan'));
    }


    // Tambahkan method ini di dalam class BukuController
    public function generateKode(Request $request)
    {
        $kategori = trim((string) $request->query('kategori', ''));
        $ddc = trim((string) $request->query('ddc', ''));

        if ($kategori === '' && $ddc === '') {
            return response()->json(['kode_buku' => '']);
        }

        $kode = $this->buatKodeBukuOtomatis($kategori ?: '000', $ddc !== '' ? $ddc : null);

        return response()->json(['kode_buku' => $kode]);
    }

    private function buatKodeBukuOtomatis(string $kategori, ?string $ddc = null): string
    {
        // Ambil DDC spesifik jika diisi, jika kosong pakai Kategori Utama
        $prefixDdc = trim($ddc ?: $kategori);

        // Hitung jumlah buku pada DDC tersebut, mulai dari 01
        $urutan = Buku::where('kode_buku', 'like', $prefixDdc . '.01.%')->count() + 1;

        $kodeBaru = sprintf('%s.01.%02d', $prefixDdc, $urutan);

        // Pengaman jika pernah ada data yang dihapus agar tidak duplikat
        while (Buku::where('kode_buku', $kodeBaru)->exists()) {
            $urutan++;
            $kodeBaru = sprintf('%s.01.%02d', $prefixDdc, $urutan);
        }

        return $kodeBaru;
    }

}
