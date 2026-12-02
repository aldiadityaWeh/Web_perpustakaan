<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Menampilkan data buku
    public function index(Request $request)
    {
        $bukus = Buku::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    foreach (['kode_buku', 'judul', 'pengarang', 'isbn', 'kategori', 'ddc'] as $kolom) {
                        $q->orWhere($kolom, 'like', "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $kategoriTersedia = Buku::whereNotNull('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('admin.buku.index', compact('bukus', 'kategoriTersedia'));
    }

    
    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validasiBuku($request);
        $validated['kode_buku'] = $this->buatKodeBukuOtomatis($validated['kategori'], $validated['ddc']);

        if ($request->hasFile('gambar_sampul')) {
            $validated['gambar_sampul'] = $request->file('gambar_sampul')->store('sampul-buku', 'public');
        }

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', "Data buku baru berhasil disimpan dengan kode {$validated['kode_buku']}!");
    }

    public function show(Buku $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $this->validasiBuku($request, $buku->id);
        $ddcLama   = trim((string) $buku->ddc) ?: null;

        if (empty($buku->kode_buku) || $buku->kategori !== $validated['kategori'] || $ddcLama !== $validated['ddc']) {
            $validated['kode_buku'] = $this->buatKodeBukuOtomatis($validated['kategori'], $validated['ddc']);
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

    public function destroy(Buku $buku)
    {
        if ($buku->gambar_sampul) {
            Storage::disk('public')->delete($buku->gambar_sampul);
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }

    public function cetakLabel($id)
    {
        $buku       = Buku::where('id', $id)->get();
        $pengaturan = Pengaturan::aktif();

        return view('admin.buku.cetak-label', compact('buku', 'pengaturan'));
    }

    public function cetakMassal(Request $request)
    {
        $request->validate(['kategori' => 'required|string']);

        $buku = Buku::where('kategori', $request->kategori)->orderBy('judul')->get();

        if ($buku->isEmpty()) {
            return back()->with('error', 'Tidak ada buku dalam kategori tersebut.');
        }

        return view('admin.buku.cetak-label', [
            'buku'       => $buku,
            'pengaturan' => Pengaturan::aktif(),
        ]);
    }

    public function generateKode(Request $request)
    {
        $kategori = trim((string) $request->query('kategori', ''));
        $ddc      = trim((string) $request->query('ddc', ''));

        if ($kategori === '' && $ddc === '') {
            return response()->json(['kode_buku' => '']);
        }

        return response()->json([
            'kode_buku' => $this->buatKodeBukuOtomatis($kategori ?: '000', $ddc ?: null),
        ]);
    }

    private function validasiBuku(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'isbn'          => ['required', 'digits_between:5,15', Rule::unique('buku', 'isbn')->ignore($ignoreId)],
            'judul'         => 'required|string|max:255',
            'pengarang'     => 'required|string|max:255',
            'penerbit'      => 'required|string|max:255',
            'tahun_terbit'  => 'required|digits:4|integer|min:1980|max:' . date('Y'),
            'kategori'      => ['required', 'string', Rule::in(array_keys(Buku::KATEGORI_DDC))],
            'ddc'           => 'nullable|string|max:50',
            'stok'          => 'required|integer|min:0',
            'rak'           => 'required|string|max:50',
            'gambar_sampul' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'isbn.digits_between' => 'ISBN harus terdiri dari 5 hingga 15 angka.',
            'kategori.in'         => 'Kategori utama tidak valid. Silakan pilih dari standar DDC.',
        ]);

        $validated['ddc'] = trim((string) ($validated['ddc'] ?? '')) ?: null;

        return $validated;
    }

    private function buatKodeBukuOtomatis(string $kategori, ?string $ddc = null): string
    {
        $prefixDdc = trim($ddc ?: $kategori);
        $urutan    = Buku::where('kode_buku', 'like', "{$prefixDdc}.01.%")->count() + 1;
        $kodeBaru  = sprintf('%s.01.%02d', $prefixDdc, $urutan);

        while (Buku::where('kode_buku', $kodeBaru)->exists()) {
            $urutan++;
            $kodeBaru = sprintf('%s.01.%02d', $prefixDdc, $urutan);
        }

        return $kodeBaru;
    }
}
