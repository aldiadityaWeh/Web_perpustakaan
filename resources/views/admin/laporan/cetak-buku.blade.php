<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Stok Buku</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; margin: 0; padding: 20px; font-size: 12px; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 12px; margin-bottom: 20px; }
        .kop-surat h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat p { margin: 4px 0 0 0; font-size: 12px; }
        .judul-laporan { text-align: center; margin-bottom: 18px; font-size: 16px; line-height: 1.5; }
        table { border-collapse: collapse; margin-bottom: 30px; width: 100%; border: 2px solid #000; }
        table th, table td { border: 1px solid #000; padding: 6px 8px; text-align: center; vertical-align: middle; font-size: 11px; }
        table th { font-weight: bold; background-color: #f2f2f2; }
        .text-center { text-align: center; }

        /* Area Tanda Tangan Dua Kolom (Kepala Perpustakaan & Kepala Sekolah) */
        .ttd-container { width: 100%; margin-top: 40px; display: table; page-break-inside: avoid; }
        .ttd-column { display: table-cell; width: 50%; text-align: center; vertical-align: top; }
        .ttd-space { height: 60px; }

        @media print {
            @page { size: landscape; margin: 1cm; }
            .no-print { display: none; }
            thead { display: table-header-group; }
            tfoot { display: table-row-group; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body onload="window.print()">

    @php
        $pengaturanData = $pengaturan ?? \App\Models\Pengaturan::aktif();
        $tanggalCetak   = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
        $startDate      = isset($request) ? $request->input('start_date') : request('start_date');
        $endDate        = isset($request) ? $request->input('end_date') : request('end_date');
        $totalStok      = 0;
    @endphp

    <!-- KOP SURAT DINAMIS -->
    <div class="kop-surat">
        <h1>{{ strtoupper($pengaturanData->nama_sekolah ?? 'SEKOLAH') }}</h1>
        <p>PERPUSTAKAAN SEKOLAH</p>
        <p>{{ $pengaturanData->alamat_sekolah ?? 'Alamat Belum Diatur' }}</p>
    </div>

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        @if($startDate && $endDate)
            <strong>Laporan Stok Buku Periode</strong> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        @elseif($startDate)
            <strong>Laporan Stok Buku Mulai</strong> {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        @elseif($endDate)
            <strong>Laporan Stok Buku Sampai</strong> {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        @else
            <strong>Laporan Stok Buku</strong> (Semua Periode)
        @endif
        <br>
        <span style="font-size: 12px; font-weight: normal;">Dicetak pada: {{ $tanggalCetak }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th width="11%">Kode Buku</th>
                <th width="12%">ISBN</th>
                <th width="18%">Judul Buku</th>
                <th width="14%">Katalog</th>
                <th width="13%">Pengarang</th>
                <th width="13%">Penerbit</th>
                <th width="8%">Tanggal<br>Penerimaan</th>
                <th width="5%">Jumlah<br>Buku</th>
                <th width="6%">Rak</th>
            </tr>
        </thead>
        <tbody>
            @forelse($buku as $item)
                @php
                    $tampilKatalog = $item->kategori
                        ? ($item->nama_kategori ? $item->kategori . ' - ' . $item->nama_kategori : ucfirst($item->kategori))
                        : '-';
                    $totalStok += (int) $item->stok;
                @endphp
                <tr>
                    <td>{{ $item->kode_buku ?: '-' }}</td>
                    <td>{{ $item->isbn ?: '-' }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $tampilKatalog }}</td>
                    <td>{{ $item->pengarang ?: '-' }}</td>
                    <td>{{ $item->penerbit ?: '-' }}</td>
                    <td>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->timezone('Asia/Jakarta')->format('d/m/Y') : '-' }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->rak ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 20px;">
                        Tidak ada data buku yang ditemukan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if(count($buku) > 0)
            <tfoot>
                <tr>
                    <th colspan="7" style="text-align: right; background-color: #f9f9f9;">Total Jumlah Buku:</th>
                    <th style="background-color: #f9f9f9;">{{ $totalStok }}</th>
                    <th style="background-color: #f9f9f9;">-</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <!-- TANDA TANGAN DINAMIS (KEPALA PERPUSTAKAAN & KEPALA SEKOLAH) -->
    <div class="ttd-container">
        <!-- Kolom Kiri: Kepala Perpustakaan -->
        <div class="ttd-column">
            <p>Mengetahui,</p>
            <p>Kepala Perpustakaan</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">{{ $pengaturanData->kepala_perpustakaan ?? 'Nama Kepala Perpus' }}</p>
            <p>NIP. {{ $pengaturanData->nip_kepala ?? '-' }}</p>
        </div>

        <!-- Kolom Kanan: Kepala Sekolah -->
        <div class="ttd-column">
            <p>Purwakarta, {{ $tanggalCetak }}</p>
            <p>Kepala Sekolah</p>
            <div class="ttd-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">{{ $pengaturanData->kepala_sekolah ?? 'Nama Kepala Sekolah' }}</p>
            <p>NIP. {{ $pengaturanData->nip_kepala_sekolah ?? '-' }}</p>
        </div>
    </div>

</body>
</html>
