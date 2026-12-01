<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class KioskController extends Controller
{
    public function index()
    {
        return view('admin.kiosk.peminjaman');
    }

    public function authenticate(Request $request)
    {
        $request->validate(['nis' => 'required|string']);

        $anggota = Anggota::where('nis', $request->nis)->first();

        if (! $anggota) {
            return back()->with('error', 'NIS tidak ditemukan. Pastikan Anda sudah terdaftar.');
        }

        if ($anggota->status !== 'Aktif') {
            return back()->with('error', 'Status keanggotaan Anda tidak aktif. Hubungi Admin.');
        }

        Session::put([
            'kiosk_anggota_id'   => $anggota->id,
            'kiosk_anggota_nama' => $anggota->nama_lengkap,
        ]);

        return redirect()->route('kiosk.katalog');
    }

    public function katalog()
    {
        $anggotaId = Session::get('kiosk_anggota_id');

        if (! $anggotaId) {
            return redirect()->route('kiosk.index')->with('error', 'Silakan masukkan NIS terlebih dahulu.');
        }

        $bukus          = Buku::where('stok', '>', 0)->orderBy('judul')->get()->groupBy('kategori');
        $pengaturan     = Pengaturan::aktif();
        $sedangDipinjam = $this->hitungSedangDipinjam($anggotaId);
        $sisaKuota      = max(0, $pengaturan->maksimal_buku_pinjam - $sedangDipinjam);

        return view('admin.kiosk.katalog', compact('bukus', 'pengaturan', 'sedangDipinjam', 'sisaKuota'));
    }

    public function store(Request $request)
    {
        $anggotaId = Session::get('kiosk_anggota_id');

        if (! $anggotaId) {
            return redirect()->route('kiosk.index');
        }

        $request->validate([
            'buku_ids'   => 'required|array|min:1',
            'buku_ids.*' => 'required|exists:buku,id',
        ], [
            'buku_ids.required' => 'Pilih minimal 1 buku terlebih dahulu.',
        ]);

        $namaSiswa      = Session::get('kiosk_anggota_nama');
        $pengaturan     = Pengaturan::aktif();
        $bukuIds        = array_values(array_unique($request->buku_ids));
        $maksBuku       = $pengaturan->maksimal_buku_pinjam;
        $sedangDipinjam = $this->hitungSedangDipinjam($anggotaId);
        $akanDipinjam   = count($bukuIds);

        if (($sedangDipinjam + $akanDipinjam) > $maksBuku) {
            return back()->with('error', $this->pesanKuotaPenuh($sedangDipinjam, $akanDipinjam, $maksBuku));
        }

        $tglPinjam  = Carbon::today()->toDateString();
        $tglKembali = Carbon::today()->addDays($pengaturan->maksimal_hari_pinjam)->toDateString();

        try {
            DB::transaction(function () use ($bukuIds, $anggotaId, $tglPinjam, $tglKembali) {
                foreach ($bukuIds as $bukuId) {
                    $buku = Buku::lockForUpdate()->findOrFail($bukuId);

                    if ($buku->stok <= 0) {
                        throw new \Exception("Maaf, stok buku '{$buku->judul}' baru saja habis.");
                    }

                    Peminjaman::create([
                        'anggota_id'          => $anggotaId,
                        'buku_id'             => $bukuId,
                        'tanggal_pinjam'      => $tglPinjam,
                        'tanggal_jatuh_tempo' => $tglKembali,
                        'status'              => 'Dipinjam',
                    ]);

                    $buku->decrement('stok');
                }
            });

            Session::forget(['kiosk_anggota_id', 'kiosk_anggota_nama']);

            return redirect()->route('kiosk.index')
                ->with('success', "Peminjaman atas nama {$namaSiswa} berhasil diajukan! Silakan bawa buku fisik Anda ke meja Admin untuk divalidasi.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function hitungSedangDipinjam(int $anggotaId): int
    {
        return Peminjaman::where('anggota_id', $anggotaId)
            ->where('status', 'Dipinjam')
            ->count();
    }

    private function pesanKuotaPenuh(int $sedangDipinjam, int $akanDipinjam, int $maksBuku): string
    {
        $sisaKuota = $maksBuku - $sedangDipinjam;

        if ($sedangDipinjam === 0) {
            return "Peminjaman ditolak. Anda memilih {$akanDipinjam} buku, padahal batas maksimal hanya {$maksBuku} buku per siswa.";
        }

        if ($sisaKuota <= 0) {
            return "Peminjaman ditolak. Anda sudah mencapai batas maksimal pinjaman ({$maksBuku} buku) yang belum dikembalikan.";
        }

        return "Peminjaman ditolak. Anda masih meminjam {$sedangDipinjam} buku. Sisa kuota Anda saat ini hanya {$sisaKuota} buku lagi.";
    }
}
