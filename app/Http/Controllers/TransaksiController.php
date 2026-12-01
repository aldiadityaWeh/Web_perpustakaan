<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['buku', 'anggota'])
            ->where('status', 'Dikembalikan')
            ->where('denda', '>', 0)
            ->where('status_denda', 'Lunas');

        $totalKas = (clone $query)->sum('denda');

        $transaksis = $query
            ->when($request->filled('search'), function ($query) use ($request) {
                $search  = trim($request->search);
                $cleanId = ltrim(str_ireplace('trx-', '', $search), '0');

                $query->where(function ($q) use ($search, $cleanId) {
                    if ($cleanId !== '' && is_numeric($cleanId)) {
                        $q->where('id', 'like', "%{$cleanId}%");
                    }

                    $q->orWhereHas('anggota', fn ($sub) => $sub
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                    )->orWhereHas('buku', fn ($sub) => $sub
                        ->where('judul', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                    );
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('transaksis', 'totalKas'));
    }

    public function show(string $id)
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function destroy(string $id)
    {
        $transaksi = Peminjaman::findOrFail($id);

        if (strtolower(trim((string) $transaksi->status)) === 'dipinjam' && $transaksi->buku) {
            $transaksi->buku->increment('stok');
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Riwayat kas denda berhasil dihapus permanen!');
    }
}
