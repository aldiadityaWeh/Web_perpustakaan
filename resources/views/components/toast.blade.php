<!-- resources/views/components/toast.blade.php -->
<div class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 pointer-events-none">

    <!-- Pop-up Sukses -->
    @if(session('success'))
        <div role="alert"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-10"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 border-l-4 border-l-emerald-500 dark:border-l-emerald-400 shadow-xl rounded-xl px-4 py-3.5 flex items-center gap-3 w-[calc(100vw-2.5rem)] sm:w-80 pointer-events-auto transition-colors">

            <i class="ph-fill ph-check-circle text-2xl text-emerald-500 dark:text-emerald-400 shrink-0"></i>
            <p class="text-sm font-medium text-gray-700 dark:text-slate-200 flex-1 leading-snug">
                {{ session('success') }}
            </p>

            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                    class="text-gray-400 dark:text-slate-500 hover:text-gray-600 dark:hover:text-slate-300 transition cursor-pointer shrink-0">
                <i class="ph ph-x text-lg"></i>
            </button>
        </div>
    @endif

    <!-- Pop-up Error -->
    @if(session('error') || $errors->any())
        <div role="alert"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-10"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="bg-white dark:bg-slate-800 border border-gray-100 dark:border-slate-700 border-l-4 border-l-red-500 dark:border-l-red-400 shadow-xl rounded-xl px-4 py-3.5 flex items-center gap-3 w-[calc(100vw-2.5rem)] sm:w-80 pointer-events-auto transition-colors">

            <i class="ph-fill ph-warning-circle text-2xl text-red-500 dark:text-red-400 shrink-0"></i>
            <p class="text-sm font-medium text-gray-700 dark:text-slate-200 flex-1 leading-snug">
                {{ session('error') ?? $errors->first() }}
            </p>

            <button type="button" @click="show = false" aria-label="Tutup notifikasi"
                    class="text-gray-400 dark:text-slate-500 hover:text-gray-600 dark:hover:text-slate-300 transition cursor-pointer shrink-0">
                <i class="ph ph-x text-lg"></i>
            </button>
        </div>
    @endif

</div>
