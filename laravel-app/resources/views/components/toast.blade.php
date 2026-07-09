@props(['message' => null, 'type' => 'success'])

<!-- Toast Component -->
<div x-data="{
        show: false,
        message: '{{ session('success') ?? session('status') ?? session('error') ?? $message }}',
        type: '{{ session('error') ? 'error' : (session('success') || session('status') ? 'success' : $type) }}',
        init() {
            if (this.message && this.message !== '') {
                // Beri jeda sedikit agar animasi transition Alpine bisa berjalan mulus
                setTimeout(() => {
                    this.show = true;
                }, 100);
                
                setTimeout(() => { this.show = false; }, 4000);
            }
        },
        close() {
            this.show = false;
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-500 transform"
    x-transition:enter-start="opacity-0 translate-x-full"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-300 transform"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-full"
    class="fixed top-20 right-5 z-50 max-w-sm w-full shadow-lg rounded-xl pointer-events-auto overflow-hidden border"
    :class="type === 'success' ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200'"
    style="display: none;">

    <div class="p-4 flex items-start gap-3">
        <div class="flex-shrink-0 mt-0.5">
            <!-- Success Icon -->
            <svg x-show="type === 'success'" class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <!-- Error Icon -->
            <svg x-show="type === 'error'" class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        
        <div class="flex-1 w-0">
            <p class="text-sm font-semibold ml-font-gaming" :class="type === 'success' ? 'text-emerald-800' : 'text-rose-800'" x-text="type === 'success' ? 'Berhasil' : 'Peringatan'"></p>
            <p class="mt-1 text-[11px] text-slate-600 font-medium leading-relaxed" x-text="message"></p>
        </div>
        
        <div class="flex-shrink-0 flex ml-4">
            <button @click="close()" class="inline-flex text-slate-400 hover:text-slate-500 focus:outline-none transition-colors">
                <span class="sr-only">Tutup</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
</div>
