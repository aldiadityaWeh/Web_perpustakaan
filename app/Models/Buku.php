<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    public const KATEGORI_DDC = [
        '000' => 'Komputer, Informasi & Referensi',
        '100' => 'Filsafat & Psikologi',
        '200' => 'Agama',
        '300' => 'Ilmu Sosial',
        '400' => 'Bahasa',
        '500' => 'Sains & Matematika',
        '600' => 'Teknologi & Ilmu Terapan',
        '700' => 'Kesenian & Rekreasi',
        '800' => 'Sastra',
        '900' => 'Sejarah & Geografi',
    ];

    protected $table = 'buku';
    protected $guarded = ['id'];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function getNamaKategoriAttribute(): string
    {
        return self::KATEGORI_DDC[$this->kategori] ?? 'Kategori Tidak Diketahui';
    }
}
