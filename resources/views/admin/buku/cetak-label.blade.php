<!DOCTYPE html>
@php
    $pengaturanData = $pengaturan ?? \App\Models\Pengaturan::aktif();
    $namaSekolah    = strtoupper($pengaturanData?->nama_sekolah ?: 'UPTD SDN 6 CISEUREUH');
@endphp
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Buku</title>

    <!-- Tailwind CDN & Phosphor Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        @media print {
            @page {
                margin: 1cm;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
        }
        .label-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: flex-start;
        }
        .label-box {
            width: 4cm;
            height: 5cm;
            border: 1px dashed #4b5563; /* Garis potong */
            display: flex;
            flex-direction: column;
            page-break-inside: avoid;
            break-inside: avoid;
            background-color: #ffffff;
        }
        .label-header {
            padding: 8px 4px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            line-height: 1.3;
        }
        .label-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 16px;
            font-weight: bold;
            line-height: 1.35;
            color: #000000;
        }
        .label-footer {
            border-top: 1px solid #d1d5db;
            padding: 4px 6px;
            text-align: center;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            letter-spacing: 0.3px;
            word-break: break-all;
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <!-- Header Tombol Print (Sembunyi saat dicetak) -->
    <div class="max-w-6xl mx-auto mb-6 flex flex-col sm:flex-row justify-between items-center gap-4 no-print">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Preview Label Punggung Buku</h2>
            <p class="text-gray-500 text-sm">Menampilkan <b>{{ count($buku) }}</b> label. Warna otomatis menyesuaikan kategori DDC (000–900).</p>
        </div>
        <div class="flex gap-3">
            <button type="button" onclick="window.close()" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-5 py-2.5 rounded-lg font-bold transition-all shadow-sm cursor-pointer">
                Batal
            </button>
            <button type="button" onclick="window.print()" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-lg font-bold flex items-center gap-2 shadow-md transition-all cursor-pointer">
                <i class="ph ph-printer text-xl"></i> Print Stiker
            </button>
        </div>
    </div>

    <!-- Kertas Print -->
    <div class="max-w-6xl mx-auto label-container">
        @forelse($buku as $b)
            @php
                // Tampilkan DDC spesifik jika ada, jika kosong gunakan kategori utama
                $kodeDdcPrint  = $b->ddc ?: ($b->kategori ?: '000');

                // Warna background selalu diambil dari digit pertama kategori utama
                $kategoriUtama = (string) ($b->kategori ?: '000');
                $awalan        = substr(trim($kategoriUtama), 0, 1);

                // Warna sesuai standar WARNA LABEL PERKELAS
                $warnaBg = match($awalan) {
                    '0' => '#FFFF00', // Kuning
                    '1' => '#0000FF', // Biru Tua
                    '2' => '#76E3FF', // Biru Muda
                    '3' => '#FFFFFF', // Putih
                    '4' => '#FF0000', // Merah
                    '5' => '#D490BD', // Pink
                    '6' => '#975CCB', // Ungu
                    '7' => '#7CEB99', // Hijau Muda
                    '8' => '#E50000', // Merah Gelap
                    '9' => '#00BFBF', // Tosca / Cyan
                    default => '#FFFFFF',
                };

                // Teks kontras: background gelap teks putih, background terang teks hitam
                $warnaTeks    = in_array($awalan, ['1', '4', '6', '8', '9'], true) ? '#FFFFFF' : '#000000';
                $borderBottom = $awalan === '3' ? 'border-bottom: 2px solid #000;' : '';

                // Logika Call Number (Nomor Panggil)
                $namaPengarang = trim((string) ($b->pengarang ?? '')) ?: 'NN';
                $judulBuku     = trim((string) ($b->judul ?? '')) ?: 'b';
                $kodePenulis   = mb_strtoupper(mb_substr($namaPengarang, 0, 3));
                $kodeJudul     = mb_strtolower(mb_substr($judulBuku, 0, 1));
            @endphp

            <div class="label-box">
                <!-- Header Kotak Warna -->
                <div class="label-header" style="background-color: {{ $warnaBg }}; color: {{ $warnaTeks }}; {{ $borderBottom }}">
                    <div>PERPUSTAKAAN</div>
                    <div>{{ $namaSekolah }}</div>
                </div>

                <!-- Body Label Nomor Klasifikasi -->
                <div class="label-body">
                    <div>{{ $kodeDdcPrint }}</div>
                    <div>{{ $kodePenulis }}</div>
                    <div>{{ $kodeJudul }}</div>
                </div>

                <!-- Footer Kode Buku Unik -->
                <div class="label-footer">
                    {{ $b->kode_buku ?: '-' }}
                </div>
            </div>
        @empty
            <div class="w-full bg-white border border-gray-200 rounded-2xl p-10 text-center text-gray-500 no-print">
                <i class="ph ph-tag text-4xl text-gray-300 mb-2"></i>
                <p class="text-sm font-semibold text-gray-700">Tidak ada data buku untuk dicetak labelnya.</p>
            </div>
        @endforelse
    </div>
</body>
</html>
