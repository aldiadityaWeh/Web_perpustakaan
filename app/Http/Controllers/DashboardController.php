<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $queryJatuhTempo = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<=', Carbon::today());

        $totalBuku      = Buku::count();
        $anggotaAktif   = Anggota::where('status', 'Aktif')->count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $jatuhTempo     = (clone $queryJatuhTempo)->count();

        $perluPerhatian = $queryJatuhTempo->with(['anggota', 'buku'])
            ->orderBy('tanggal_jatuh_tempo')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalBuku', 'anggotaAktif', 'sedangDipinjam', 'jatuhTempo', 'perluPerhatian'
        ));
    }
}
