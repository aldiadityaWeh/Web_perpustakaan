<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class KioskController extends Controller
{
    // 1. Tampilkan Halaman Input NIS
    public function index()
    {
        return view('admin.kiosk.peminjaman');
    }

    // 2. Validasi NIS dan Masuk ke Katalog
    public function authenticate(Request $request)
    {
        $request->validate(['nis' => 'required|string']);

        $anggota = Anggota::where('nis', $request->nis)->first();

        if (!$anggota) {
            return back()->with('error', 'NIS tidak ditemukan. Pastikan Anda sudah terdaftar.');
        }
        if ($anggota->status !== 'Aktif') {
            return back()->with('error', 'Status keanggotaan Anda tidak aktif. Hubungi Admin.');
        }

        // Simpan data siswa ke session sementara
        Session::put('kiosk_anggota_id', $anggota->id);
        Session::put('kiosk_anggota_nama', $anggota->nama_lengkap);

        return redirect()->route('kiosk.katalog');
    }

    // 3. Tampilkan Katalog Buku
    public function katalog()
    {
        // Pastikan sudah "login" pakai NIS
        if (!Session::has('kiosk_anggota_id')) {
            return redirect()->route('kiosk.index')->with('error', 'Silakan masukkan NIS terlebih dahulu.');
        }

        $anggotaId = Session::get('kiosk_anggota_id');

        // Ambil data buku yang stoknya masih ada, lalu kelompokkan berdasarkan kategori
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul', 'asc')->get()->groupBy('kategori');
        $pengaturan = Pengaturan::first() ?? new Pengaturan([
            'maksimal_buku_pinjam' => 3,
            'maksimal_hari_pinjam' => 7,
        ]);

        // Hitung pinjaman aktif & sisa kuota siswa saat ini
        $sedangDipinjam = Peminjaman::where('anggota_id', $anggotaId)
            ->where('status', 'Dipinjam')
            ->count();
        $sisaKuota = max(0, (int) $pengaturan->maksimal_buku_pinjam - $sedangDipinjam);

        return view('admin.kiosk.katalog', compact('bukus', 'pengaturan', 'sedangDipinjam', 'sisaKuota'));
    }

    // 4. Proses Peminjaman (Checkout)
    public function store(Request $request)
    {
        if (!Session::has('kiosk_anggota_id')) {
            return redirect()->route('kiosk.index');
        }

        $request->validate([
            'buku_ids'   => 'required|array|min:1',
            'buku_ids.*' => 'required|exists:buku,id',
        ], [
            'buku_ids.required' => 'Pilih minimal 1 buku terlebih dahulu.',
        ]);

        $anggota_id = Session::get('kiosk_anggota_id');
        $nama_siswa = Session::get('kiosk_anggota_nama');
        $pengaturan = Pengaturan::first() ?? new Pengaturan([
            'maksimal_buku_pinjam' => 3,
            'maksimal_hari_pinjam' => 7,
        ]);

        // Pastikan tidak ada ID buku ganda dalam satu pengajuan
        $bukuIds = array_values(array_unique($request->buku_ids));

        // 1. CEK BATAS MAKSIMAL BUKU DARI PENGATURAN
        $maksBuku = (int) $pengaturan->maksimal_buku_pinjam;
        $sedangDipinjam = Peminjaman::where('anggota_id', $anggota_id)
            ->where('status', 'Dipinjam')
            ->count();
        $akanDipinjam = count($bukuIds);

        if (($sedangDipinjam + $akanDipinjam) > $maksBuku) {
            $sisaKuota = $maksBuku - $sedangDipinjam;

            if ($sedangDipinjam == 0) {
                $pesanError = "Peminjaman ditolak. Anda memilih {$akanDipinjam} buku, padahal batas maksimal hanya {$maksBuku} buku per siswa.";
            } elseif ($sisaKuota <= 0) {
                $pesanError = "Peminjaman ditolak. Anda sudah mencapai batas maksimal pinjaman ({$maksBuku} buku) yang belum dikembalikan.";
            } else {
                $pesanError = "Peminjaman ditolak. Anda masih meminjam {$sedangDipinjam} buku. Sisa kuota Anda saat ini hanya {$sisaKuota} buku lagi.";
            }

            return back()->with('error', $pesanError);
        }

        // 2. TETAPKAN TANGGAL PINJAM & BATAS KEMBALI OTOMATIS DARI PENGATURAN
        $tglPinjam  = Carbon::today()->toDateString();
        $tglKembali = Carbon::today()->addDays((int) $pengaturan->maksimal_hari_pinjam)->toDateString();

        try {
            DB::transaction(function () use ($bukuIds, $anggota_id, $tglPinjam, $tglKembali) {
                foreach ($bukuIds as $buku_id) {
                    $buku = Buku::lockForUpdate()->findOrFail($buku_id);

                    if ($buku->stok <= 0) {
                        throw new \Exception("Maaf, stok buku '{$buku->judul}' baru saja habis.");
                    }

                    Peminjaman::create([
                        'anggota_id'          => $anggota_id,
                        'buku_id'             => $buku_id,
                        'tanggal_pinjam'      => $tglPinjam,
                        'tanggal_jatuh_tempo' => $tglKembali,
                        // Status dibuat 'Dipinjam', namun admin perlu mengecek fisiknya
                        'status'              => 'Dipinjam',
                    ]);

                    $buku->decrement('stok');
                }
            });

            // Hapus session setelah berhasil meminjam
            Session::forget(['kiosk_anggota_id', 'kiosk_anggota_nama']);

            return redirect()->route('kiosk.index')->with('success', "Peminjaman atas nama {$nama_siswa} berhasil diajukan! Silakan bawa buku fisik Anda ke meja Admin untuk divalidasi.");

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
