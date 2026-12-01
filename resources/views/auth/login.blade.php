<!DOCTYPE html>
@php
    $pengaturanData = $pengaturan ?? \App\Models\Pengaturan::aktif();
    $namaSekolah    = $pengaturanData?->nama_sekolah ?: 'SDN 6 Ciseureuh Purwakarta';
    $tahunSekarang  = now('Asia/Jakarta')->year;
@endphp
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Perpustakaan {{ $namaSekolah }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="relative flex items-center justify-center min-h-screen p-4 overflow-hidden font-sans text-gray-800 bg-center bg-no-repeat bg-cover"
      style="background-image: url('{{ asset('images/anak-anak.jpg') }}');">

    <div class="absolute inset-0 z-0 bg-blue-900/40 backdrop-blur-sm"></div>

    <x-toast />

    <div class="relative z-10 w-full max-w-[400px] overflow-hidden border shadow-2xl rounded-3xl border-white/20 bg-white/95 backdrop-blur-md">
        <div class="p-6 sm:p-8">

            <div class="mb-5 text-center">
                <div class="flex items-center justify-center w-16 h-16 p-1.5 mx-auto mb-3 overflow-hidden bg-white border border-gray-100 shadow-md rounded-2xl">
                    <img src="{{ asset('images/sd.png') }}" alt="Logo {{ $namaSekolah }}" class="object-contain w-full h-full">
                </div>
                <h1 class="text-xl font-black tracking-tight text-gray-900">Perpustakaan Digital</h1>
                <p class="mt-1 text-xs font-bold text-blue-600">{{ $namaSekolah }}</p>
            </div>

            <form action="{{ route('login.process') }}" method="POST"
                  x-data="{ submitting: false }" @submit="submitting = true"
                  class="flex flex-col gap-3.5">
                @csrf

                <div>
                    <label class="block mb-1.5 text-xs font-bold text-gray-700">Masuk Sebagai</label>
                    <div class="grid grid-cols-2 gap-1 p-1 border border-gray-200 bg-gray-100/80 rounded-xl">
                        <label class="text-center cursor-pointer">
                            <input type="radio" name="role" value="admin" class="peer sr-only" @checked(old('role', 'petugas') === 'admin') required>
                            <div class="flex items-center justify-center gap-1.5 py-1.5 text-xs font-bold text-gray-500 transition-all rounded-lg peer-checked:bg-white peer-checked:text-blue-600 peer-checked:shadow-sm">
                                <i class="text-sm ph-fill ph-shield-check"></i> Admin
                            </div>
                        </label>
                        <label class="text-center cursor-pointer">
                            <input type="radio" name="role" value="petugas" class="peer sr-only" @checked(old('role', 'petugas') === 'petugas') required>
                            <div class="flex items-center justify-center gap-1.5 py-1.5 text-xs font-bold text-gray-500 transition-all rounded-lg peer-checked:bg-white peer-checked:text-emerald-600 peer-checked:shadow-sm">
                                <i class="text-sm ph-fill ph-user"></i> Petugas
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="email" class="block mb-1.5 text-xs font-bold text-gray-700">Alamat Email</label>
                    <div class="relative group">
                        <i class="absolute text-lg text-gray-400 transition-colors -translate-y-1/2 pointer-events-none left-3.5 top-1/2 ph ph-envelope-simple group-focus-within:text-blue-600"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="username" required placeholder="Email"
                               readonly onfocus="this.removeAttribute('readonly'); document.getElementById('password').removeAttribute('readonly');"
                               class="w-full py-2.5 pl-10 pr-4 text-sm transition-all border border-gray-300 outline-none rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div x-data="{ show: false }">
                    <label for="password" class="block mb-1.5 text-xs font-bold text-gray-700">Kata Sandi</label>
                    <div class="relative group">
                        <i class="absolute text-lg text-gray-400 transition-colors -translate-y-1/2 pointer-events-none left-3.5 top-1/2 ph ph-lock-key group-focus-within:text-blue-600"></i>
                        <input :type="show ? 'text' : 'password'" name="password" id="password" autocomplete="current-password" required placeholder="Password"
                               readonly onfocus="this.removeAttribute('readonly'); document.getElementById('email').removeAttribute('readonly');"
                               class="w-full py-2.5 pl-10 pr-10 text-sm transition-all border border-gray-300 outline-none rounded-xl bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <button type="button" @click="show = !show" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 transition-colors hover:text-blue-600 focus:outline-none cursor-pointer">
                            <i class="text-lg" :class="show ? 'ph ph-eye-slash' : 'ph ph-eye'"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" :disabled="submitting"
                        class="flex items-center justify-center w-full gap-2 py-2.5 mt-2 text-sm font-bold text-white transition-all bg-blue-600 shadow-md rounded-xl hover:bg-blue-700 active:bg-blue-800 disabled:opacity-60 disabled:cursor-not-allowed shadow-blue-200 cursor-pointer">
                    <span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span>
                </button>
            </form>

            <p class="mt-5 text-[11px] font-semibold text-center text-gray-500">
                &copy; {{ $tahunSekarang }} {{ $namaSekolah }}
            </p>
        </div>
    </div>
</body>
</html>
