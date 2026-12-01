<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $guarded = ['id'];
    protected $appends = ['hari_terlambat', 'denda_berjalan', 'status_aktual'];
    protected $casts = [
    'tanggal_kembali' => 'datetime',
];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function getStatusAktualAttribute(): string
    {
        if ($this->sudahDikembalikan()) {
            return 'Dikembalikan';
        }

        return $this->hari_terlambat > 0 ? 'Terlambat' : 'Dipinjam';
    }

    public function getHariTerlambatAttribute(): int
    {
        if (! $this->tanggal_jatuh_tempo || ($this->sudahDikembalikan() && ! $this->tanggal_kembali)) {
            return 0;
        }

        $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo)->startOfDay();
        $patokan = $this->tanggal_kembali
            ? Carbon::parse($this->tanggal_kembali)->startOfDay()
            : Carbon::today();

        return $patokan->gt($jatuhTempo) ? (int) $jatuhTempo->diffInDays($patokan) : 0;
    }

    public function getDendaBerjalanAttribute(): int
    {
        if ($this->sudahDikembalikan() && $this->denda !== null) {
            return (int) $this->denda;
        }

        if ($this->hari_terlambat <= 0) {
            return 0;
        }

        $dendaPerHari = Cache::remember('nominal_denda_per_hari', 3600, fn () =>
            (int) (Pengaturan::value('denda_per_hari') ?? 1000)
        );

        return $this->hari_terlambat * $dendaPerHari;
    }

    private function sudahDikembalikan(): bool
    {
        return strtolower(trim((string) $this->status)) === 'dikembalikan'
            || $this->tanggal_kembali !== null;
    }
}
