<x-app-layout>
    <div class="py-6 sm:py-10 min-h-screen ml-bg-light">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Page Header / Average Rating Card -->
            <div class="ml-card-light rounded-2xl p-6" style="border-left: 4px solid #00BCD4 !important;">
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <!-- Big Score -->
                    <div class="flex flex-col items-center shrink-0">
                        <span class="text-6xl font-black ml-font-gaming" style="color: #00BCD4;">
                            {{ number_format($averageRating, 1) }}
                        </span>
                        <div class="flex items-center gap-0.5 mt-1">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= round($averageRating))
                                    <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @else
                                    <svg class="w-5 h-5 text-slate-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endif
                            @endfor
                        </div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1 ml-font-gaming">
                            dari {{ $totalRatings }} ulasan
                        </span>
                    </div>
                    <!-- Label -->
                    <div>
                        <h1 class="text-xl sm:text-2xl font-extrabold ml-font-gaming tracking-wider uppercase" style="color: #00BCD4;">Rating Aplikasi</h1>
                        <p class="text-sm text-slate-500 font-medium mt-1">Rata-rata penilaian dari seluruh pemain terhadap sistem analisis sentimen ini.</p>
                    </div>
                </div>
            </div>

            <!-- Session Alerts -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Conditional: Form or Locked State -->
            @if(is_null($myRating))
                <!-- FORM: User has not rated yet -->
                <div class="ml-card-light rounded-2xl p-6 sm:p-8">
                    <h2 class="text-sm font-black ml-font-gaming uppercase tracking-wider text-slate-700 mb-6">Berikan Penilaian Anda</h2>
                    <form action="{{ route('rating.store') }}" method="POST" x-data="{ selected: 0, hovered: 0 }">
                        @csrf

                        <!-- Star Selector -->
                        <div class="flex flex-col items-center gap-3 mb-8">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming">Pilih bintang</p>
                            <div class="flex items-center gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                        @click="selected = {{ $i }}"
                                        @mouseenter="hovered = {{ $i }}"
                                        @mouseleave="hovered = 0"
                                        class="transition-transform hover:scale-125 focus:outline-none">
                                        <svg class="w-10 h-10 transition-colors"
                                            :class="(hovered >= {{ $i }} || selected >= {{ $i }}) ? 'text-amber-400' : 'text-slate-300'"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    </button>
                                @endfor
                            </div>
                            <p class="text-xs font-bold ml-font-gaming" :class="selected > 0 ? 'text-amber-500' : 'text-slate-400'">
                                <span x-show="selected === 0">Belum memilih</span>
                                <span x-show="selected === 1">⭐ Sangat Buruk</span>
                                <span x-show="selected === 2">⭐⭐ Buruk</span>
                                <span x-show="selected === 3">⭐⭐⭐ Cukup</span>
                                <span x-show="selected === 4">⭐⭐⭐⭐ Bagus</span>
                                <span x-show="selected === 5">⭐⭐⭐⭐⭐ Sangat Bagus!</span>
                            </p>
                            <input type="hidden" name="rating" :value="selected">
                        </div>

                        @error('rating')
                            <p class="text-rose-500 text-xs font-semibold text-center mb-4">{{ $message }}</p>
                        @enderror

                        <!-- Comment -->
                        <div class="mb-6">
                            <label for="komentar" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Komentar <span class="text-slate-400 normal-case font-normal">(opsional, maks. 500 karakter)</span></label>
                            <textarea id="komentar" name="komentar" rows="4" maxlength="500"
                                placeholder="Ceritakan pengalaman Anda menggunakan sistem analisis sentimen ini..."
                                class="block w-full ml-input-light rounded-xl text-sm p-3 font-medium placeholder:text-slate-400 resize-none">{{ old('komentar') }}</textarea>
                            @error('komentar')
                                <p class="text-rose-500 text-xs font-semibold mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit"
                                :disabled="selected === 0"
                                :class="selected === 0 ? 'opacity-50 cursor-not-allowed bg-slate-300 text-slate-500' : 'ml-btn-cyan'"
                                class="px-8 py-2.5 text-xs font-black rounded-xl transition-all ml-font-gaming uppercase tracking-wider">
                                Kirim Ulasan
                            </button>
                        </div>
                    </form>
                </div>

            @else
                <!-- LOCKED: User has already rated -->
                <div class="ml-card-light rounded-2xl p-6 sm:p-8 text-center border-t-4 border-amber-400">
                    <div class="flex justify-center mb-3">
                        <div class="p-3 bg-amber-50 rounded-full">
                            <svg class="w-8 h-8 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                    </div>
                    <h2 class="text-base font-black ml-font-gaming uppercase tracking-wider text-slate-700 mb-1">Terima Kasih atas Ulasan Anda!</h2>
                    <p class="text-xs text-slate-400 font-medium mb-5">Anda sudah memberikan penilaian. Ulasan tidak dapat diubah.</p>

                    <!-- Their submitted rating -->
                    <div class="flex justify-center gap-1 mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-7 h-7 {{ $i <= $myRating->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black rounded-full ml-font-gaming uppercase mb-4">{{ $myRating->rating }} / 5 Bintang</span>

                    @if($myRating->komentar)
                        <blockquote class="italic text-sm text-slate-600 max-w-md mx-auto border-l-4 border-[#00BCD4] pl-4 text-left">
                            "{{ $myRating->komentar }}"
                        </blockquote>
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada komentar diberikan.</p>
                    @endif

                    <p class="text-[10px] text-slate-400 font-semibold mt-4 ml-font-gaming">
                        Dikirim pada: {{ $myRating->created_at->format('d M Y') }}
                    </p>
                </div>
            @endif

            <!-- Public Reviews Feed -->
            @if($otherRatings->count() > 0)
            <div class="ml-card-light rounded-2xl p-6">
                <h3 class="text-xs font-black ml-font-gaming uppercase tracking-wider mb-5" style="color: #00BCD4;">Ulasan Pemain Lainnya</h3>
                <div class="space-y-4">
                    @foreach($otherRatings as $review)
                        <div class="flex items-start gap-4 pb-4 border-b border-slate-100 last:border-0 last:pb-0">
                            <!-- Avatar initials -->
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 font-black text-xs text-white ml-font-gaming" style="background: linear-gradient(135deg, #00BCD4, #0097A7);">
                                {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                    <span class="text-xs font-bold text-slate-700">{{ $review->user->name ?? 'Anonim' }}</span>
                                    <div class="flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-semibold ml-font-gaming">{{ $review->created_at->diffForHumans() }}</span>
                                </div>
                                @if($review->komentar)
                                    <p class="text-xs text-slate-600 font-medium leading-relaxed">{{ $review->komentar }}</p>
                                @else
                                    <p class="text-xs text-slate-400 italic">Tidak ada komentar.</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
    <x-footer />
</x-app-layout>
