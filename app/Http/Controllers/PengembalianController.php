<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $pengembalians = Peminjaman::with(['anggota', 'buku'])
            ->where('status', 'Dikembalikan')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->whereHas('anggota', fn ($sub) => $sub
                        ->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                    )->orWhereHas('buku', fn ($sub) => $sub
                        ->where('judul', 'like', "%{$search}%")
                        ->orWhere('kode_buku', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%")
                    );
                });
            })
            ->latest('tanggal_kembali')
            ->latest('updated_at')
            ->paginate(6)
            ->withQueryString();

        return view('admin.pengembalian.index', compact('pengembalians'));
    }

    public function destroy($id)
    {
        Peminjaman::findOrFail($id)->delete();

        return redirect()->route('pengembalian.index')
            ->with('success', 'Riwayat pengembalian berhasil dihapus permanen.');
    }
}
