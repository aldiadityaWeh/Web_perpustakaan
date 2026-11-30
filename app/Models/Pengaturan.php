<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'alamat_sekolah',
        'kepala_sekolah',
        'nip_kepala_sekolah',
        'kepala_perpustakaan',
        'nip_kepala',
        'denda_per_hari',
        'maksimal_hari_pinjam',
        'maksimal_buku_pinjam',
    ];

    protected $casts = [
        'denda_per_hari'       => 'integer',
        'maksimal_hari_pinjam' => 'integer',
        'maksimal_buku_pinjam' => 'integer',
    ];

    public static function aktif(): self
    {
        return self::first() ?? new self([
            'nama_sekolah'         => 'SDN 6 Ciseureuh',
            'denda_per_hari'       => 1000,
            'maksimal_hari_pinjam' => 7,
            'maksimal_buku_pinjam' => 3,
        ]);
    }
}
