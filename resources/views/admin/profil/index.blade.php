<x-admin-layout>
    <x-slot:title>Profil Saya - Sistem Perpustakaan</x-slot:title>

    @php
        $inputClass = 'w-full px-3.5 py-2 pr-10 bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-600 text-gray-800 dark:text-slate-200 rounded-xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-red-500 outline-none text-sm transition placeholder-gray-400 dark:placeholder-slate-500';
        $labelClass = 'block text-[11px] font-bold text-gray-600 dark:text-slate-400 uppercase mb-1';
        $tanggalTerdaftar = $user->created_at
            ? $user->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y')
            : '-';
    @endphp

    <div class="w-full">
        <!-- Header -->
        <div class="mb-4">
            <h1 class="text-xl font-bold text-gray-900 dark:text-slate-100">Profil Saya</h1>
            <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">
                {{ $user->isAdmin() ? 'Informasi akun dan pengaturan keamanan kata sandi Anda.' : 'Informasi detail akun Anda.' }}
            </p>
        </div>

        @if($user->isAdmin())
            <!-- TAMPILAN ADMIN: 2 KOLOM -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

                <!-- KOLOM KIRI: INFORMASI AKUN -->
                <div class="lg:col-span-5 bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                    <div class="flex items-center gap-2.5 mb-4 pb-2.5 border-b border-gray-100 dark:border-slate-700">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                            <i class="ph ph-user-circle text-lg"></i>
                        </div>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-slate-100">Informasi Akun</h3>
                    </div>

                    <div class="flex flex-col items-center text-center my-auto py-2">
                        <div class="w-16 h-16 rounded-full bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 flex items-center justify-center font-black text-2xl mb-2.5 shadow-inner border-2 border-white dark:border-slate-700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-slate-100 leading-tight mb-1">{{ $user->name }}</h2>
                        <span class="px-2.5 py-0.5 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-[10px] font-bold rounded-full uppercase tracking-wider">
                            Administrator Utama
                        </span>
                    </div>

                    <div class="w-full space-y-2.5 mt-4">
                        <div class="flex items-center gap-3 p-2.5 bg-gray-50 dark:bg-slate-900/50 rounded-xl border border-gray-100 dark:border-slate-700/50">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-slate-400 shadow-sm shrink-0">
                                <i class="ph ph-envelope-simple text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Alamat Email Login</p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-slate-200 truncate">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2.5 bg-gray-50 dark:bg-slate-900/50 rounded-xl border border-gray-100 dark:border-slate-700/50">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-slate-400 shadow-sm shrink-0">
                                <i class="ph ph-calendar-blank text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Tanggal Terdaftar</p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-slate-200">{{ $tanggalTerdaftar }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORM GANTI SANDI -->
                <div class="lg:col-span-7 bg-white dark:bg-slate-800 p-5 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 flex flex-col">
                    <form action="{{ route('profil.update') }}" method="POST"
                        x-data="{ showLama: false, showBaru: false, showKonfirmasi: false, submitting: false }"
                        @submit="submitting = true"
                        class="flex flex-col flex-1 justify-between">
                        @csrf
                        @method('PUT')

                        <div>
                            <div class="flex items-center gap-2.5 mb-4 pb-2.5 border-b border-gray-100 dark:border-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
                                    <i class="ph ph-shield-check text-lg"></i>
                                </div>
                                <h3 class="text-sm font-bold text-gray-900 dark:text-slate-100">Keamanan & Kata Sandi</h3>
                            </div>

                            @if ($errors->any())
                                <div class="mb-4 p-3 bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl text-red-600 dark:text-red-400 text-xs">
                                    <ul class="list-disc pl-5 space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="bg-blue-50 dark:bg-blue-500/10 border border-blue-100 dark:border-blue-500/20 px-3.5 py-2.5 rounded-xl mb-4 flex items-center gap-2.5">
                                <i class="ph ph-info text-blue-500 text-lg shrink-0"></i>
                                <p class="text-xs text-blue-700 dark:text-blue-400">Ganti sandi Anda secara berkala demi keamanan akun.</p>
                            </div>

                            <div class="space-y-3.5">
                                <!-- Sandi Lama -->
                                <div>
                                    <label class="{{ $labelClass }}">Kata Sandi Lama <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <input :type="showLama ? 'text' : 'password'" name="current_password" required autocomplete="current-password" placeholder="Masukkan kata sandi saat ini" readonly onfocus="this.removeAttribute('readonly');" class="{{ $inputClass }}">
                                        <button type="button" @click="showLama = !showLama" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 cursor-pointer">
                                            <i class="text-base" :class="showLama ? 'ph ph-eye-slash' : 'ph ph-eye'"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Sandi Baru & Konfirmasi -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label class="{{ $labelClass }}">Kata Sandi Baru <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input :type="showBaru ? 'text' : 'password'" name="new_password" required minlength="4" autocomplete="new-password" placeholder="Minimal 4 karakter" readonly onfocus="this.removeAttribute('readonly');" class="{{ $inputClass }}">
                                            <button type="button" @click="showBaru = !showBaru" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 cursor-pointer">
                                                <i class="text-base" :class="showBaru ? 'ph ph-eye-slash' : 'ph ph-eye'"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="{{ $labelClass }}">Konfirmasi Sandi Baru <span class="text-red-500">*</span></label>
                                        <div class="relative">
                                            <input :type="showKonfirmasi ? 'text' : 'password'" name="new_password_confirmation" required minlength="4" autocomplete="new-password" placeholder="Ulangi sandi baru" readonly onfocus="this.removeAttribute('readonly');" class="{{ $inputClass }}">
                                            <button type="button" @click="showKonfirmasi = !showKonfirmasi" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 cursor-pointer">
                                                <i class="text-base" :class="showKonfirmasi ? 'ph ph-eye-slash' : 'ph ph-eye'"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end mt-5 pt-3.5 border-t border-gray-100 dark:border-slate-700/60">
                            <button type="submit" :disabled="submitting" class="w-full sm:w-auto bg-red-600 hover:bg-red-700 disabled:opacity-60 disabled:cursor-not-allowed text-white px-5 py-2 rounded-xl text-sm font-semibold flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                                <i class="ph ph-key text-base"></i>
                                <span x-text="submitting ? 'Memperbarui...' : 'Perbarui Kata Sandi'">Perbarui Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @else
            <!-- TAMPILAN PETUGAS: PROFIL STATIS -->
            <div class="flex items-center justify-center py-4">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 w-full max-w-md flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center font-black text-2xl mb-2.5 shadow-inner border-2 border-white dark:border-slate-700">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <h2 class="text-lg font-bold text-gray-900 dark:text-slate-100 leading-tight mb-1">{{ $user->name }}</h2>
                    <span class="px-2.5 py-0.5 bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400 text-[10px] font-bold rounded-full uppercase tracking-wider mb-4">
                        Petugas Perpustakaan
                    </span>

                    <div class="w-full space-y-2.5 text-left">
                        <div class="flex items-center gap-3 p-2.5 bg-gray-50 dark:bg-slate-900/50 rounded-xl border border-gray-100 dark:border-slate-700/50">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-slate-400 shadow-sm shrink-0">
                                <i class="ph ph-envelope-simple text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Alamat Email</p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-slate-200 truncate">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-2.5 bg-gray-50 dark:bg-slate-900/50 rounded-xl border border-gray-100 dark:border-slate-700/50">
                            <div class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-slate-400 shadow-sm shrink-0">
                                <i class="ph ph-calendar-blank text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Tanggal Terdaftar</p>
                                <p class="text-sm font-semibold text-gray-800 dark:text-slate-200">{{ $tanggalTerdaftar }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3.5 border-t border-gray-100 dark:border-slate-700/50 w-full">
                        <p class="text-xs text-gray-500 dark:text-slate-400 flex items-center justify-center gap-1.5">
                            <i class="ph ph-info text-blue-500 text-sm shrink-0"></i>
                            Hubungi Administrator untuk perubahan akun.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-admin-layout>
