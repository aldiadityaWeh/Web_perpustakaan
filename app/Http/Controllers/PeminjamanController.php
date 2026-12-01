<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);

        $this->terapkanPencarian($query, $request->search, sertakanStatus: true);

        $hariIni = Carbon::today();
        match ($request->filter) {
            'dipinjam'     => $query->where('status', 'Dipinjam')->whereDate('tanggal_jatuh_tempo', '>=', $hariIni),
            'terlambat'    => $query->where('status', 'Dipinjam')->whereDate('tanggal_jatuh_tempo', '<', $hariIni),
            'dikembalikan' => $query->where('status', 'Dikembalikan'),
            default        => null,
        };

        $peminjamans = $query->latest()->paginate(6)->withQueryString();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $pengaturan = Pengaturan::aktif();
        $maksBuku   = $pengaturan->maksimal_buku_pinjam;
        $maksHari   = $pengaturan->maksimal_hari_pinjam;

        $dataAnggota = Anggota::where('status', 'Aktif')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn ($a) => [
                'id'    => (string) $a->id,
                'nama'  => $a->nama_lengkap,
                'kelas' => $a->kelas,
            ])->values();

        $dataBuku = Buku::where('stok', '>', 0)
            ->orderBy('judul')
            ->get()
            ->map(fn ($b) => [
                'id'        => (string) $b->id,
                'judul'     => $b->judul,
                'kode_buku' => $b->kode_buku ?? '-',
                'pengarang' => $b->pengarang ?? '-',
                'stok'      => (int) $b->stok,
                'kategori'  => (string) $b->kategori,
                'ddc'       => $b->ddc ?: (string) $b->kategori,
                'rak'       => $b->rak ?? '-',
                'sampul'    => $b->gambar_sampul ? asset('storage/' . $b->gambar_sampul) : null,
            ])->values();

        $oldBukuIds = collect(old('buku_id', []))->map(fn ($id) => (string) $id)->values();
        $tglPinjam  = Carbon::today()->locale('id')->translatedFormat('d M Y');
        $tglKembali = Carbon::today()->addDays($maksHari)->locale('id')->translatedFormat('d M Y');

        return view('admin.peminjaman.create', compact(
            'dataAnggota', 'dataBuku', 'oldBukuIds', 'maksBuku', 'maksHari', 'tglPinjam', 'tglKembali'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id'    => 'required|array|min:1',
            'buku_id.*'  => 'required|exists:buku,id',
        ], [
            'buku_id.required' => 'Pilih minimal 1 buku untuk dipinjam.',
        ]);

        $pengaturan = Pengaturan::aktif();
        $maksBuku   = $pengaturan->maksimal_buku_pinjam;

        $sedangDipinjam = Peminjaman::where('anggota_id', $request->anggota_id)
            ->where('status', 'Dipinjam')
            ->count();
        $akanDipinjam = count($request->buku_id);

        if (($sedangDipinjam + $akanDipinjam) > $maksBuku) {
            return back()
                ->withErrors(['error_sistem' => $this->pesanKuotaPenuh($sedangDipinjam, $akanDipinjam, $maksBuku)])
                ->withInput();
        }

        $tglPinjam  = Carbon::today()->toDateString();
        $tglKembali = Carbon::today()->addDays($pengaturan->maksimal_hari_pinjam)->toDateString();

        try {
            DB::transaction(function () use ($request, $tglPinjam, $tglKembali) {
                foreach ($request->buku_id as $bukuId) {
                    $buku = Buku::lockForUpdate()->findOrFail($bukuId);

                    if ($buku->stok <= 0) {
                        throw new \Exception("Maaf, stok buku '{$buku->judul}' habis saat sedang diproses.");
                    }

                    Peminjaman::create([
                        'anggota_id'          => $request->anggota_id,
                        'buku_id'             => $bukuId,
                        'tanggal_pinjam'      => $tglPinjam,
                        'tanggal_jatuh_tempo' => $tglKembali,
                        'status'              => 'Dipinjam',
                    ]);

                    $buku->decrement('stok');
                }
            });

            return redirect()->route('peminjaman.index')
                ->with('success', 'Peminjaman berhasil diproses. Stok buku telah dikurangi otomatis.');
        } catch (\Exception $e) {
            return back()->withErrors(['error_sistem' => $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (strtolower((string) $peminjaman->status) === 'dipinjam' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Riwayat peminjaman berhasil dibatalkan dan stok dikembalikan.');
    }

    public function formValidasi($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->findOrFail($id);

        return view('admin.peminjaman.validasi', compact('peminjaman'));
    }

    public function prosesValidasi(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (strtolower((string) $peminjaman->status) === 'dikembalikan') {
            return back()->with('error', 'Buku ini sudah divalidasi sebelumnya.');
        }

        $totalDenda = (int) ($request->denda ?? 0);
        if ($totalDenda === 0 && $peminjaman->denda_berjalan > 0) {
            $totalDenda = $peminjaman->denda_berjalan;
        }

        $catatanAkhir = ($request->filled('kondisi_buku') && $request->kondisi_buku !== 'Normal')
            ? "Kondisi: {$request->kondisi_buku} | {$request->catatan}"
            : $request->catatan;

        $statusDenda = $totalDenda > 0 ? 'Belum Lunas' : 'Bebas Denda';

        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status'          => 'Dikembalikan',
            'denda'           => $totalDenda,
            'status_denda'    => $statusDenda,
            'catatan'         => $catatanAkhir,
        ]);

        if ($request->kondisi_buku === 'Normal' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        if ($statusDenda === 'Belum Lunas') {
            return redirect()->route('denda.index')
                ->with('success', 'Buku telah dikembalikan, namun terdapat tagihan denda sebesar Rp ' . number_format($totalDenda, 0, ',', '.') . ' yang harus dibayar.');
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengembalian buku berhasil divalidasi tanpa denda!');
    }

    public function daftarDenda(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku'])
            ->where('denda', '>', 0)
            ->where('status_denda', 'Belum Lunas');

        $this->terapkanPencarian($query, $request->search);

        $peminjamans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.peminjaman.denda', compact('peminjamans'));
    }

    public function lunasiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status_denda' => 'Lunas',
            'updated_at'   => now(),
        ]);

        $namaAnggota = $peminjaman->anggota->nama_lengkap ?? 'Anggota';
        $nominal     = number_format($peminjaman->denda, 0, ',', '.');

        return back()->with('success', "Uang denda dari {$namaAnggota} sebesar Rp{$nominal} telah diterima (LUNAS).");
    }

    public function terimaBukuGanti($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if (! str_contains($peminjaman->catatan ?? '', 'Kondisi: Rusak / Hilang')) {
            return back()->with('error', 'Buku pengganti untuk transaksi ini sudah pernah diterima sebelumnya.');
        }

        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->update([
            'catatan' => str_replace('Kondisi: Rusak / Hilang', 'Kondisi: SUDAH DIGANTI', $peminjaman->catatan),
        ]);

        return back()->with('success', 'Buku fisik pengganti telah diterima dan stok perpustakaan berhasil ditambahkan kembali.');
    }

    private function terapkanPencarian($query, ?string $search, bool $sertakanStatus = false): void
    {
        if (! filled($search)) {
            return;
        }

        $query->where(function ($q) use ($search, $sertakanStatus) {
            $q->whereHas('anggota', fn ($sub) => $sub
                ->where('nama_lengkap', 'like', "%{$search}%")
                ->orWhere('nis', 'like', "%{$search}%")
            )->orWhereHas('buku', fn ($sub) => $sub
                ->where('judul', 'like', "%{$search}%")
                ->orWhere('kode_buku', 'like', "%{$search}%")
                ->orWhere('isbn', 'like', "%{$search}%")
            );

            if ($sertakanStatus) {
                $q->orWhere('status', 'like', "%{$search}%");
            }
        });
    }

    private function pesanKuotaPenuh(int $sedangDipinjam, int $akanDipinjam, int $maksBuku): string
    {
        $sisaKuota = $maksBuku - $sedangDipinjam;

        if ($sedangDipinjam === 0) {
            return "Peminjaman ditolak. Anda mencoba meminjam {$akanDipinjam} buku sekaligus, padahal batas maksimal peminjaman hanya {$maksBuku} buku per siswa.";
        }

        if ($sisaKuota <= 0) {
            return "Peminjaman ditolak. Siswa ini telah mencapai batas maksimal pinjaman ({$maksBuku} buku) yang belum dikembalikan.";
        }

        return "Peminjaman ditolak. Siswa ini masih memiliki tunggakan {$sedangDipinjam} buku. Sisa kuota pinjamannya saat ini hanya {$sisaKuota} buku lagi.";
    }
}
