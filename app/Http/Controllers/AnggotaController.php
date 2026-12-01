<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $anggotas = Anggota::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    foreach (['nama_lengkap', 'nis', 'kelas'] as $kolom) {
                        $q->orWhere($kolom, 'like', "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $kelasTersedia = Anggota::whereNotNull('kelas')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.anggota.index', compact('anggotas', 'kelasTersedia'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated        = $this->validasiAnggota($request);
        $validated['nis'] = $this->buatNisOtomatis();

        Anggota::create($validated);

        return redirect()->route('anggota.index')
            ->with('success', "Data anggota baru berhasil disimpan dengan NIS {$validated['nis']}!");
    }

    public function show(Anggota $anggota)
    {
        $anggota->load('peminjamans.buku');

        return view('admin.anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $anggota->update($this->validasiAnggota($request));

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }

    public function cetakKartu($id)
    {
        $anggota    = Anggota::where('id', $id)->get();
        $pengaturan = Pengaturan::aktif();

        return view('admin.anggota.cetak-kartu', compact('anggota', 'pengaturan'));
    }

    public function cetakMassal(Request $request)
    {
        $request->validate(['kelas' => 'required|string']);

        $anggota = Anggota::where('kelas', $request->kelas)->orderBy('nama_lengkap')->get();

        if ($anggota->isEmpty()) {
            return back()->with('error', 'Tidak ada siswa di kelas tersebut.');
        }

        return view('admin.anggota.cetak-kartu', [
            'anggota'    => $anggota,
            'pengaturan' => Pengaturan::aktif(),
        ]);
    }

    private function validasiAnggota(Request $request): array
    {
        return $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'kelas'         => ['required', 'string', Rule::in(Anggota::DAFTAR_KELAS)],
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'nullable|string',
            'status'        => 'required|in:Aktif,Tidak Aktif',
        ], [
            'kelas.in' => 'Pilihan kelas tidak valid.',
        ]);
    }

    private function buatNisOtomatis(): string
    {
        $prefix    = substr(date('Y'), 1, 3);
        $lastNis   = Anggota::where('nis', 'like', "{$prefix}%")->max('nis');
        $nomorUrut = $lastNis ? ((int) substr($lastNis, 3)) + 1 : 1;

        return $prefix . str_pad((string) $nomorUrut, 7, '0', STR_PAD_LEFT);
    }
}
