<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['anggota', 'buku']);

        // PERBAIKAN: Dibungkus closure function($q) agar tidak bocor saat digabung dengan filter status
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('anggota', function ($subQ) use ($search) {
                    $subQ->where('nama_lengkap', 'like', '%' . $search . '%')
                         ->orWhere('nis', 'like', '%' . $search . '%');
                })->orWhereHas('buku', function ($subQ) use ($search) {
                    $subQ->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('kode_buku', 'like', '%' . $search . '%')
                        ->orWhere('isbn', 'like', '%' . $search . '%');
                })->orWhere('status', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('filter') && $request->filter != 'semua') {
            $filter = $request->filter;
            $hariIni = Carbon::today();

            if ($filter == 'dipinjam') {
                $query->where('status', 'Dipinjam')->whereDate('tanggal_jatuh_tempo', '>=', $hariIni);
            } elseif ($filter == 'terlambat') {
                $query->where('status', 'Dipinjam')->whereDate('tanggal_jatuh_tempo', '<', $hariIni);
            } elseif ($filter == 'dikembalikan') {
                $query->where('status', 'Dikembalikan');
            }
        }

        $peminjamans = $query->latest()->paginate(6)->withQueryString();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::where('status', 'Aktif')->orderBy('nama_lengkap', 'asc')->get();
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul', 'asc')->get();$pengaturan = Pengaturan::first() ?? new Pengaturan([
            'maksimal_hari_pinjam' => 7,
            'maksimal_buku_pinjam' => 3,
        ]);

        $dataAnggota = $anggotas->map(fn($a) => [
            'id' => (string) $a->id,
            'nama' => $a->nama_lengkap,
            'kelas' => $a->kelas,
        ])->values();

        $dataBuku = $bukus->map(fn($b) => [
            'id' => (string) $b->id,
            'judul' => $b->judul,
            'kode_buku' => $b->kode_buku ?? '-',
            'pengarang' => $b->pengarang ?? '-',
            'stok' => (int) $b->stok,
            'kategori' => (string) $b->kategori,
            'ddc' => $b->ddc ?: (string) $b->kategori,
            'rak' => $b->rak ?? '-',
            'sampul' => $b->gambar_sampul ? asset('storage/' . $b->gambar_sampul) : null,
        ])->values();

        $oldBukuIds = collect(old('buku_id', []))->map(fn($id) => (string)$id)->values();
        $maksBuku = (int) ($pengaturan->maksimal_buku_pinjam ?? 3);
        $maksHari = (int) ($pengaturan->maksimal_hari_pinjam ?? 7);
        $tglPinjam = \Carbon\Carbon::today()->translatedFormat('d M Y');
        $tglKembali = \Carbon\Carbon::today()->addDays($maksHari)->translatedFormat('d M Y');

        return view('admin.peminjaman.create', compact(
            'dataAnggota',
            'dataBuku',
            'oldBukuIds',
            'maksBuku',
            'maksHari',
            'tglPinjam',
            'tglKembali'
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

        // Panggil data Pengaturan (Batas Hari & Batas Buku)
        $pengaturan = Pengaturan::first() ?? new Pengaturan([
            'maksimal_buku_pinjam' => 3,
            'maksimal_hari_pinjam' => 7
        ]);

        // 1. FITUR DINAMIS: TANGGAL PINJAM & BATAS KEMBALI OTOMATIS DARI PENGATURAN
        $tglPinjam  = Carbon::today()->toDateString();
        $tglKembali = Carbon::today()->addDays((int) $pengaturan->maksimal_hari_pinjam)->toDateString();

        // 2. FITUR DINAMIS: CEK BATAS MAKSIMAL BUKU YANG BOLEH DIPINJAM
        $sedangDipinjam = Peminjaman::where('anggota_id', $request->anggota_id)
                                    ->where('status', 'Dipinjam')
                                    ->count();
        $akanDipinjam = count($request->buku_id);

        if (($sedangDipinjam + $akanDipinjam) > $pengaturan->maksimal_buku_pinjam) {
            $sisaKuota = $pengaturan->maksimal_buku_pinjam - $sedangDipinjam;

            if ($sedangDipinjam == 0) {
                $pesanError = "Peminjaman ditolak. Anda mencoba meminjam $akanDipinjam buku sekaligus, padahal batas maksimal peminjaman hanya {$pengaturan->maksimal_buku_pinjam} buku per siswa.";
            } elseif ($sisaKuota <= 0) {
                $pesanError = "Peminjaman ditolak. Siswa ini telah mencapai batas maksimal pinjaman ({$pengaturan->maksimal_buku_pinjam} buku) yang belum dikembalikan.";
            } else {
                $pesanError = "Peminjaman ditolak. Siswa ini masih memiliki tunggakan $sedangDipinjam buku. Sisa kuota pinjamannya saat ini hanya $sisaKuota buku lagi.";
            }

            return back()->withErrors(['error_sistem' => $pesanError])->withInput();
        }

        // PROSES SIMPAN KE DATABASE DENGAN TRANSACTION
        try {
            DB::transaction(function () use ($request, $tglPinjam, $tglKembali) {
                foreach ($request->buku_id as $buku_id) {
                    $buku = Buku::lockForUpdate()->findOrFail($buku_id);

                    if ($buku->stok <= 0) {
                        throw new \Exception("Maaf, stok buku '{$buku->judul}' habis saat sedang diproses.");
                    }

                    Peminjaman::create([
                        'anggota_id'          => $request->anggota_id,
                        'buku_id'             => $buku_id,
                        'tanggal_pinjam'      => $tglPinjam,
                        'tanggal_jatuh_tempo' => $tglKembali,
                        'status'              => 'Dipinjam',
                    ]);

                    $buku->decrement('stok');
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diproses. Stok buku telah dikurangi otomatis.');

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

        if ($peminjaman->status == 'Dipinjam' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Riwayat peminjaman berhasil dibatalkan dan stok dikembalikan.');
    }

    public function formValidasi($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->findOrFail($id);

        return view('admin.peminjaman.validasi', compact('peminjaman'));
    }

    public function prosesValidasi(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Mencegah validasi ganda jika buku ternyata sudah dikembalikan
        if ($peminjaman->status == 'Dikembalikan') {
            return back()->with('error', 'Buku ini sudah divalidasi sebelumnya.');
        }

        // 1. TANGKAP TOTAL DENDA DARI FORM
        $totalDenda = $request->denda ?? 0;

        // 2. LOGIKA PENGAMAN (BACKUP)
        if ($totalDenda == 0 && $peminjaman->denda_berjalan > 0) {
            $totalDenda = $peminjaman->denda_berjalan;
        }

        $catatanAkhir = $request->catatan;

        // SESUAIKAN DENGAN VALUE DARI FORM BARU
        if ($request->has('kondisi_buku') && $request->kondisi_buku != 'Normal') {
            $catatanAkhir = "Kondisi: " . $request->kondisi_buku . " | " . $request->catatan;
        }

        $statusDenda = $totalDenda > 0 ? 'Belum Lunas' : 'Bebas Denda';

        // 3. KUNCI DATA: Masukkan tanggal dikembalikan agar denda berhenti!
        $peminjaman->update([
            'tanggal_kembali' => now(),
            'status'               => 'Dikembalikan',
            'denda'                => $totalDenda,
            'status_denda'         => $statusDenda,
            'catatan'              => $catatanAkhir,
        ]);

        // 4. LOGIKA ATURAN MUTLAK (DISESUAIKAN DENGAN FORM BARU)
        if ($request->kondisi_buku === 'Normal' && $peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        // 5. Arahkan halaman
        if ($statusDenda == 'Belum Lunas') {
            return redirect()->route('denda.index')->with('success', 'Buku telah dikembalikan, namun terdapat tagihan denda sebesar Rp ' . number_format($totalDenda, 0, ',', '.') . ' yang harus dibayar.');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Pengembalian buku berhasil divalidasi tanpa denda!');
    }

    public function daftarDenda(Request $request)
    {
        // Hanya mengambil yang Belum Lunas
        $query = Peminjaman::with(['anggota', 'buku'])
                           ->where('denda', '>', 0)
                           ->where('status_denda', 'Belum Lunas');

        // Jika ada inputan pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('anggota', function ($subQ) use ($search) {
                    $subQ->where('nama_lengkap', 'like', '%' . $search . '%')
                         ->orWhere('nis', 'like', '%' . $search . '%');
                })->orWhereHas('buku', function ($subQ) use ($search) {
                    $subQ->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('kode_buku', 'like', '%' . $search . '%')
                        ->orWhere('isbn', 'like', '%' . $search . '%');
                });
            });
        }

        // Tampilkan data, urutkan dari yang terbaru
        $peminjamans = $query->latest()->paginate(10)->withQueryString();

        return view('admin.peminjaman.denda', compact('peminjamans'));
    }

    public function lunasiDenda($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Sinkronisasi waktu updated_at agar masuk ke laporan kas denda dengan waktu yang tepat
        $peminjaman->update([
            'status_denda' => 'Lunas',
            'updated_at'   => now(),
        ]);

        $namaAnggota = $peminjaman->anggota->nama_lengkap ?? 'Anggota';

        return back()->with('success', 'Uang denda dari ' . $namaAnggota . ' sebesar Rp' . number_format($peminjaman->denda, 0, ',', '.') . ' telah diterima (LUNAS).');
    }

    public function terimaBukuGanti($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Pengaman agar tidak bisa diklik dua kali
        if (!str_contains($peminjaman->catatan ?? '', 'Kondisi: Rusak / Hilang')) {
            return back()->with('error', 'Buku pengganti untuk transaksi ini sudah pernah diterima sebelumnya.');
        }

        // 1. Tambahkan kembali stok buku karena siswa sudah membawa gantinya
        if ($peminjaman->buku) {
            $peminjaman->buku->increment('stok');
        }

        // 2. Ubah teks catatan agar sistem tahu buku sudah diganti
        $catatanBaru = str_replace('Kondisi: Rusak / Hilang', 'Kondisi: SUDAH DIGANTI', $peminjaman->catatan);

        $peminjaman->update([
            'catatan' => $catatanBaru
        ]);

        return back()->with('success', 'Buku fisik pengganti telah diterima dan stok perpustakaan berhasil ditambahkan kembali.');
    }
}
