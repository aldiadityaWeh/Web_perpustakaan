<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.profil.index', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password'     => 'required|min:4|confirmed',
        ], [
            'current_password.required'         => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi lama yang Anda masukkan salah.',
            'new_password.required'             => 'Kata sandi baru wajib diisi.',
            'new_password.min'                  => 'Kata sandi baru minimal 4 karakter.',
            'new_password.confirmed'            => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui demi keamanan akun!');
    }
}
