<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $daftarKelas = Anggota::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('admin.laporan.index', compact('daftarKelas'));
    }

    public function peminjaman(Request $request)
    {
        [$start, $end] = $this->validasiRentangTanggal($request);

        $peminjaman = Peminjaman::with(['buku', 'anggota'])
            ->whereBetween('tanggal_pinjam', [$start, $end])
            ->latest('tanggal_pinjam')
            ->get();

        $pengaturan = Pengaturan::aktif();

        if ($request->input('export') === 'excel') {
            return $this->exportExcelSirkulasi($peminjaman, $request->start_date, $request->end_date, $pengaturan);
        }

        return view('admin.laporan.cetak-peminjaman', compact('peminjaman', 'request', 'pengaturan'));
    }

    public function buku(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('start_date') || $request->filled('end_date')) {
            [$start, $end] = $this->validasiRentangTanggal($request, 'periode buku');
            $query->whereBetween('created_at', [$start, $end]);
        }

        $buku       = $query->latest('id')->get();
        $pengaturan = Pengaturan::aktif();

        if ($request->input('export') === 'excel') {
            return $this->exportExcelBuku($buku, $pengaturan, $request->start_date, $request->end_date);
        }

        return view('admin.laporan.cetak-buku', compact('buku', 'pengaturan', 'request'));
    }

    public function anggota(Request $request)
    {
        $kelasDipilih   = (string) $request->input('kelas', 'all');
        $adaFilterKelas = ! in_array($kelasDipilih, ['all', 'semua', ''], true);

        $anggota = Anggota::query()
            ->when($adaFilterKelas, fn ($q) => $q->where('kelas', $kelasDipilih))
            ->orderBy('kelas')
            ->orderBy('nama_lengkap')
            ->get();

        $pengaturan = Pengaturan::aktif();

        if ($request->input('export') === 'excel') {
            return $this->exportExcelAnggota($anggota, $pengaturan, $kelasDipilih);
        }

        return view('admin.laporan.cetak-anggota', compact('anggota', 'pengaturan', 'request', 'kelasDipilih'));
    }

    private function validasiRentangTanggal(Request $request, string $konteks = 'laporan'): array
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required'     => "Pilih tanggal awal {$konteks} terlebih dahulu.",
            'end_date.required'       => "Pilih tanggal akhir {$konteks} terlebih dahulu.",
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih mundur dari tanggal awal.',
        ]);

        return [
            Carbon::parse($request->start_date)->startOfDay(),
            Carbon::parse($request->end_date)->endOfDay(),
        ];
    }

    private function streamExcel(string $filename, string $judul, array $subjudul, array $kolom, callable $renderIsi)
    {
        $colspan = count($kolom);

        return response()->streamDownload(function () use ($judul, $subjudul, $kolom, $colspan, $renderIsi) {
            echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
            echo "<table border='1'>";
            echo "<tr><th colspan='{$colspan}' style='font-size:16px; font-weight:bold;'>" . e($judul) . '</th></tr>';

            foreach ($subjudul as $baris) {
                echo "<tr><th colspan='{$colspan}'>" . e($baris) . '</th></tr>';
            }

            echo "<tr><td colspan='{$colspan}'></td></tr>";
            echo "<tr style='background-color:#f2f2f2; font-weight:bold;'>";
            foreach ($kolom as $header) {
                echo '<th>' . e($header) . '</th>';
            }
            echo '</tr>';

            $renderIsi();

            echo '</table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }

    private function exportExcelSirkulasi($peminjaman, string $startDate, string $endDate, Pengaturan $pengaturan)
    {
        $namaSekolah = $pengaturan->nama_sekolah ?? 'SDN 6 Ciseureuh';

        return $this->streamExcel(
            "Laporan_Sirkulasi_{$startDate}_sampai_{$endDate}.xls",
            'REKAP LAPORAN SIRKULASI PEMINJAMAN',
            ["Instansi: {$namaSekolah}", "Periode: {$startDate} s/d {$endDate}"],
            ['No', 'Tanggal Pinjam', 'Nama Siswa', 'NIS', 'Judul Buku', 'Status', 'Denda (Rp)'],
            function () use ($peminjaman) {
                $totalDenda = 0;

                foreach ($peminjaman as $index => $item) {
                    $denda       = (int) ($item->denda ?? 0);
                    $totalDenda += $denda;
                    $tglPinjam   = Carbon::parse($item->tanggal_pinjam)->format('d-m-Y');

                    echo '<tr>';
                    echo "<td style='text-align:center;'>" . ($index + 1) . '</td>';
                    echo "<td style='text-align:center;'>{$tglPinjam}</td>";
                    echo '<td>' . e($item->anggota->nama_lengkap ?? '-') . '</td>';
                    echo "<td>'" . e($item->anggota->nis ?? '-') . '</td>';
                    echo '<td>' . e($item->buku->judul ?? '-') . '</td>';
                    echo "<td style='text-align:center;'>" . ucfirst(e($item->status)) . '</td>';
                    echo "<td style='text-align:right;'>" . number_format($denda, 0, ',', '.') . '</td>';
                    echo '</tr>';
                }

                echo "<tr style='background-color:#e6e6e6; font-weight:bold;'>";
                echo "<td colspan='6' style='text-align:right;'>TOTAL KESELURUHAN DENDA:</td>";
                echo "<td style='text-align:right;'>Rp " . number_format($totalDenda, 0, ',', '.') . '</td>';
                echo '</tr>';
            }
        );
    }

    private function exportExcelBuku($buku, Pengaturan $pengaturan, ?string $startDate = null, ?string $endDate = null)
    {
        $adaPeriode   = $startDate && $endDate;
        $periodeFile  = $adaPeriode ? "{$startDate}_sd_{$endDate}" : date('Y-m-d');
        $namaSekolah  = $pengaturan->nama_sekolah ?? 'SDN 6 Ciseureuh';
        $judulPeriode = $adaPeriode
            ? 'Laporan Stok Buku Periode ' . Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y')
            : 'Laporan Stok Buku (Semua Periode)';

        return $this->streamExcel(
            "Laporan_Stok_Buku_{$periodeFile}.xls",
            $judulPeriode,
            ["Instansi: {$namaSekolah}"],
            ['Kode Buku', 'ISBN', 'Judul Buku', 'Katalog', 'Pengarang', 'Penerbit', 'Tanggal Penerimaan', 'Jumlah Buku', 'Keterangan'],
            function () use ($buku) {
                $totalStok = 0;

                foreach ($buku as $item) {
                    $totalStok += (int) $item->stok;
                    $tglInput   = $item->created_at ? Carbon::parse($item->created_at)->format('d/m/Y') : '-';

                    echo '<tr>';
                    echo "<td style=\"text-align:center; mso-number-format:'\@';\">" . e($item->kode_buku ?: '-') . '</td>';
                    echo "<td style='text-align:center;'>'" . e($item->isbn ?? '-') . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->judul) . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->kategori ?? '-') . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->pengarang ?? '-') . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->penerbit ?? '-') . '</td>';
                    echo "<td style='text-align:center;'>{$tglInput}</td>";
                    echo "<td style='text-align:center;'>" . (int) $item->stok . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->rak ?: '-') . '</td>';
                    echo '</tr>';
                }

                echo "<tr style='background-color:#e6e6e6; font-weight:bold;'>";
                echo "<td colspan='7' style='text-align:right;'>Total Jumlah Buku:</td>";
                echo "<td style='text-align:center;'>" . number_format($totalStok, 0, ',', '.') . '</td>';
                echo "<td style='text-align:center;'>-</td>";
                echo '</tr>';
            }
        );
    }

    private function exportExcelAnggota($anggota, Pengaturan $pengaturan, string $kelasDipilih = 'all')
    {
        $adaFilter   = ! in_array($kelasDipilih, ['all', 'semua', ''], true);
        $suffixKelas = $adaFilter ? 'Kelas_' . str_replace(' ', '_', $kelasDipilih) : 'Semua_Kelas';
        $labelKelas  = $adaFilter ? "Kelas {$kelasDipilih}" : 'Semua Kelas';
        $namaSekolah = $pengaturan->nama_sekolah ?? 'SDN 6 Ciseureuh';

        return $this->streamExcel(
            "Data_Anggota_{$suffixKelas}_" . date('Y-m-d') . '.xls',
            'LAPORAN DATA ANGGOTA PERPUSTAKAAN',
            ["Instansi: {$namaSekolah}", "Filter Kelas: {$labelKelas}"],
            ['No', 'Nama Lengkap', 'NIS', 'Kelas', 'Jenis Kelamin', 'Status'],
            function () use ($anggota) {
                foreach ($anggota as $index => $item) {
                    echo '<tr>';
                    echo "<td style='text-align:center;'>" . ($index + 1) . '</td>';
                    echo '<td>' . e($item->nama_lengkap) . '</td>';
                    echo "<td>'" . e($item->nis) . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->kelas) . '</td>';
                    echo "<td style='text-align:center;'>" . e($item->jenis_kelamin) . '</td>';
                    echo "<td style='text-align:center;'>" . ucfirst(e($item->status)) . '</td>';
                    echo '</tr>';
                }

                echo "<tr style='background-color:#e6e6e6; font-weight:bold;'>";
                echo "<td colspan='5' style='text-align:right;'>TOTAL ANGGOTA TERDAFTAR:</td>";
                echo "<td style='text-align:center;'>" . $anggota->count() . ' Siswa</td>';
                echo '</tr>';
            }
        );
    }
}
