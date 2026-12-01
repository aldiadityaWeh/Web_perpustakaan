<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalisisController extends Controller
{
    public function index(Request $request)
    {
        $start = Carbon::parse($request->input('start_date', Carbon::today()->subDays(6)->toDateString()))->startOfDay();
        $end   = Carbon::parse($request->input('end_date', Carbon::today()->toDateString()))->endOfDay();

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $startDate    = $start->toDateString();
        $endDate      = $end->toDateString();
        $diffInDays   = (int) $start->diffInDays($end);
        $queryPeriode = Peminjaman::whereBetween('tanggal_pinjam', [$start, $end]);

        // 1. Ringkasan Statistik
        $totalTransaksi = (clone $queryPeriode)->count();
        $rataPinjam     = round($totalTransaksi / max(1, $diffInDays + 1));
        $bukuTerlambat  = Peminjaman::where('status', 'Dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', Carbon::today())
            ->count();

        $totalAnggota        = Anggota::count();
        $anggotaPernahPinjam = Peminjaman::distinct('anggota_id')->count('anggota_id');
        $persenAnggota       = $totalAnggota > 0
            ? min(100, round(($anggotaPernahPinjam / $totalAnggota) * 100))
            : 0;

        $totalKas = Peminjaman::where('status', 'Dikembalikan')
            ->where('denda', '>', 0)
            ->where('status_denda', 'Lunas')
            ->sum('denda');

        // 2. Line Chart: Tren Peminjaman Harian
        $peminjamanHarian = (clone $queryPeriode)
            ->selectRaw('DATE(tanggal_pinjam) as date, COUNT(*) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartDates = [];
        $chartData  = [];
        for ($i = 0; $i <= $diffInDays; $i++) {
            $date         = $start->copy()->addDays($i);
            $chartDates[] = $date->locale('id')->translatedFormat('d M');
            $chartData[]  = (int) ($peminjamanHarian[$date->toDateString()] ?? 0);
        }

        // 3. Donut Chart: Distribusi Kategori DDC
        $kategoriStats = Buku::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        $labelKategori = $kategoriStats->map(function ($stat) {
            $kode = (string) $stat->kategori;

            return isset(Buku::KATEGORI_DDC[$kode])
                ? "{$kode} - " . Buku::KATEGORI_DDC[$kode]
                : ucfirst($kode ?: 'Umum');
        })->all();
        $dataKategori = $kategoriStats->pluck('total')->map(fn ($total) => (int) $total)->all();

        // 4. Peringkat & Riwayat Periode
        $bukuPopuler = (clone $queryPeriode)
            ->selectRaw('buku_id, COUNT(*) as total_pinjam')
            ->with('buku')
            ->groupBy('buku_id')
            ->orderByDesc('total_pinjam')
            ->take(5)
            ->get();

        $anggotaTeraktif = (clone $queryPeriode)
            ->selectRaw('anggota_id, COUNT(*) as total')
            ->with('anggota')
            ->groupBy('anggota_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        $peminjamanTerbaru = (clone $queryPeriode)
            ->with(['buku', 'anggota'])
            ->latest('created_at')
            ->paginate(4)
            ->withQueryString();

        return view('admin.analisis.index', compact(
            'totalTransaksi', 'bukuTerlambat', 'persenAnggota', 'rataPinjam',
            'chartDates', 'chartData', 'labelKategori', 'dataKategori',
            'peminjamanTerbaru', 'bukuPopuler', 'startDate', 'endDate',
            'totalKas', 'anggotaTeraktif'
        ));
    }
}
