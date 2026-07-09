<!-- Confirm Modal Component -->
<div x-data="{
        show: false,
        title: 'Konfirmasi',
        message: 'Apakah Anda yakin ingin melanjutkan?',
        action: '',
        method: 'POST',
        
        openModal(detail) {
            this.title = detail.title || this.title;
            this.message = detail.message || this.message;
            this.action = detail.action;
            this.method = detail.method || 'POST';
            this.show = true;
        },
        closeModal() {
            this.show = false;
        }
    }"
    @open-confirm-modal.window="openModal($event.detail)"
    x-show="show"
    style="display: none;"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    @keydown.escape.window="closeModal()">
    
    <!-- Backdrop -->
    <div x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"
         @click="closeModal()"></div>
         
    <!-- Modal Content -->
    <div x-show="show"
         x-transition:enter="transition ease-out duration-300 delay-100"
         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90"
         class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
         
         <div class="h-1.5 w-full bg-rose-500"></div>
         
         <div class="p-6">
             <div class="flex justify-center mb-5">
                 <div class="w-16 h-16 rounded-full bg-rose-50 flex items-center justify-center border-4 border-rose-100">
                     <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                     </svg>
                 </div>
             </div>
             
             <h3 class="text-center text-lg font-black uppercase tracking-wider text-slate-800 ml-font-gaming mb-2" x-text="title"></h3>
             <p class="text-center text-xs text-slate-500 font-semibold mb-6 leading-relaxed px-4" x-text="message"></p>
             
             <div class="flex items-center gap-3">
                 <button @click="closeModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold uppercase tracking-wider transition-colors ml-font-gaming">
                     Batal
                 </button>
                 <form :action="action" method="POST" class="flex-1">
                     @csrf
                     <template x-if="method === 'DELETE'">
                        @method('DELETE')
                     </template>
                     <button type="submit" class="w-full py-2.5 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors ml-font-gaming shadow-md shadow-rose-500/30">
                         Ya, Hapus
                     </button>
                 </form>
             </div>
         </div>
    </div>
</div>
