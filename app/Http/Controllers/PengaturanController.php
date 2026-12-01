<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index()
    {
        $this->cekAdminUtama();

        $pengaturan = Pengaturan::aktif();
        $petugas    = User::latest()->get();

        return view('admin.pengaturan.index', compact('pengaturan', 'petugas'));
    }

    public function update(Request $request)
    {
        $this->cekAdminUtama();

        $validated = $request->validate([
            'nama_sekolah'         => 'required|string|max:255',
            'alamat_sekolah'       => 'nullable|string',
            'kepala_sekolah'       => 'nullable|string|max:255',
            'nip_kepala_sekolah'   => 'nullable|string|max:50',
            'kepala_perpustakaan'  => 'nullable|string|max:255',
            'nip_kepala'           => 'nullable|string|max:255',
            'denda_per_hari'       => 'required|integer|min:0',
            'maksimal_hari_pinjam' => 'required|integer|min:1',
            'maksimal_buku_pinjam' => 'required|integer|min:1',
        ]);

        $pengaturan = Pengaturan::first();
        $pengaturan ? $pengaturan->update($validated) : Pengaturan::create($validated);

        Cache::forget('nominal_denda_per_hari');

        return redirect()->route('pengaturan.index')
            ->with('success', 'Pengaturan sistem berhasil diperbarui!');
    }

    public function storePetugas(Request $request)
    {
        $this->cekAdminUtama();

        $validated             = $this->validasiPetugas($request);
        $validated['password'] = Hash::make($validated['password']);
        $validated['role']     = 'petugas';

        User::create($validated);

        return redirect()->route('pengaturan.index')
            ->with('success', 'Akun petugas baru berhasil ditambahkan!');
    }

    public function updatePetugas(Request $request, $id)
    {
        $this->cekAdminUtama();

        if ($this->isAkunUtama($id)) {
            return redirect()->route('pengaturan.index')
                ->with('error', 'Silakan gunakan menu Profil Saya untuk mengubah data Admin Utama.');
        }

        $user      = User::findOrFail($id);
        $validated = $this->validasiPetugas($request, $user->id);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('pengaturan.index')
            ->with('success', "Data / Kata sandi petugas {$user->name} berhasil diperbarui!");
    }

    public function destroyPetugas($id)
    {
        $this->cekAdminUtama();

        if ($this->isAkunUtama($id)) {
            return redirect()->route('pengaturan.index')
                ->with('error', 'Akun Utama tidak dapat dihapus!');
        }

        User::findOrFail($id)->delete();

        return redirect()->route('pengaturan.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }

    private function cekAdminUtama(): void
    {
        if (Auth::id() !== 1) {
            abort(403, 'Akses Ditolak! Hanya Admin Utama yang dapat membuka Pengaturan Sistem.');
        }
    }

    private function isAkunUtama(int|string $id): bool
    {
        return (int) $id === 1 || (int) $id === Auth::id();
    }

    private function validasiPetugas(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'     => 'required|string|min:3|max:50',
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignoreId)],
            'password' => [$ignoreId ? 'nullable' : 'required', 'string', 'min:4'],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'email.unique'  => 'Email ini sudah digunakan oleh akun lain.',
            'password.min'  => 'Kata sandi minimal 4 karakter.',
        ]);
    }
}
