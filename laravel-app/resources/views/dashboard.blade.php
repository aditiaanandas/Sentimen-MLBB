<x-app-layout>
    <div class="py-6 sm:py-10 min-h-screen ml-bg-light" x-data="dashboardData()">
        <div class="max-w-7xl mx-auto px-4 mb-4 sm:px-6 lg:px-8 space-y-6">
            
            <div class="rounded-2xl overflow-hidden border border-[#00BCD4]/25 ml-hero-banner relative">
                <div class="ml-banner-container">

                    <!-- LEFT SIDE: ML Hero Circle with Concentric Rings -->
                    <div class="ml-banner-left">
                        <!-- Concentric thin rings with fixed sizes to prevent stretching -->
                        <div class="ml-banner-ring-1 animate-pulse"></div>
                        <div class="ml-banner-ring-2 animate-pulse" style="animation-delay: 1s;"></div>
                        <div class="ml-banner-ring-3 animate-pulse" style="animation-delay: 2s;"></div>

                        <!-- Inner circle frame containing the MLBB Logo (without stretching) -->
                        <div class="ml-banner-circle">
                            <img src="{{ asset('images/mlbb.png') }}" class="transform scale-110 hover:scale-125 transition-transform duration-500" alt="Mobile Legends Logo" style="width: 80%; height: 80%; object-fit: contain; image-rendering: -webkit-optimize-contrast;">
                        </div>
                    </div>

                    

                    <!-- RIGHT SIDE: Headline & Badges -->
                    <div class="ml-banner-right">
                        <div class="inline-flex items-center space-x-2 px-4 py-1.5 rounded-full shadow-sm ml-font-gaming mb-4" style="background-color: rgba(255, 255, 255, 0.15) !important; border: 1px solid rgba(255, 255, 255, 0.6) !important; color: #ffffff !important; font-size: 9px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase;">
                            <span>Sistem Analisis Sentimen Ulasan</span>
                        </div>

                        <h1 class="text-2xl sm:text-4xl md:text-5xl font-black tracking-wider uppercase italic drop-shadow-2xl ml-font-gaming leading-tight mb-4" style="color: #ffffff !important;">
                            DASHBOARD<br>
                            <span style="color: #00BCD4 !important;">SENTIMEN</span><br>
                            MOBILE LEGENDS
                        </h1>

                        <p class="text-xs sm:text-sm max-w-md leading-relaxed font-semibold mb-5" style="color: #FFFFFF !important;">
                            Klasifikasi ulasan game berbasis algoritma Random Forest dan K-Nearest Neighbor secara akurat.
                        </p>

                    </div>

                
                </div>

                <!-- LOGO PLACEHOLDER (Bottom Right) -->
                <div class="absolute bottom-4 right-6 hidden lg:flex items-center justify-center w-8 h-8 rounded-full border border-white/20 text-[7px] text-white/40 font-black uppercase tracking-wider">
                    MLBB
                </div>
            </div>

            <!-- ROW 2: Prediksi Input & Preprocessing (Full Width) -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between" style="border-left: 4px solid #00BCD4 !important;">
                <div>
                    <div class="flex items-center justify-between pb-6 mb-8" style="border-bottom: 2.5px solid; border-image: linear-gradient(to right, #00BCD4 0%, #00BCD4 45%, rgba(0, 188, 212, 0.15) 100%) 1;">
                        <div class="flex items-center">
                            <div class="p-3 bg-[#00BCD4]/10 text-[#00BCD4] rounded-xl flex items-center justify-center shadow-sm">
                                <svg style="width: 32px; height: 32px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-wider uppercase ml-font-gaming" style="margin-left: 18px; color: #00BCD4 !important;">
                                Input & Simulator Pengujian
                            </h3>
                        </div>
                        <div class="ml-predictor-badge inline-flex items-center space-x-2 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest ml-font-gaming shadow-sm relative overflow-hidden animate-pulse" style="background-color: rgba(255, 255, 255, 0.15) !important; border: 1px solid rgba(255, 255, 255, 0.6) !important; color: white !important;">
                            <!-- Blinking indicator dot -->
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full" style="background-color: #ffffff; opacity: 0.75;"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2" style="background-color: #ffffff;"></span>
                            </span>
                            <span>PREDICTOR</span>
                        </div>
                    </div>

                    <!-- Text Area -->
                    <div class="mb-4">
                        <label for="sentence" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 ml-font-gaming">Teks Ulasan Pemain</label>
                        <textarea id="sentence" x-model="sentence" rows="3" 
                            @input="sentenceError = ''"
                            class="block w-full ml-input-light rounded-xl text-sm p-3 placeholder:text-slate-400 font-medium transition-colors" 
                            :class="sentenceError ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-200 focus:border-[#00BCD4] focus:ring-[#00BCD4]'"
                            placeholder="Masukkan ulasan game disini"></textarea>
                        <p x-show="sentenceError" x-transition class="text-[11px] text-rose-500 font-bold mt-1.5 ml-font-gaming" x-text="sentenceError" style="display: none;"></p>
                    </div>

                    <!-- Algoritma Selector & Submit -->
                    <div class="mb-1.5">
                        <label for="algorithm" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming">Pilih Algoritma</label>
                    </div>
                    <div style="display: grid; grid-template-columns: 4fr 1fr; gap: 1rem; align-items: start;" class="mb-5">
                        <div>
                            <select id="algorithm" x-model="selectedAlgorithm" 
                                @change="algorithmError = ''"
                                class="block w-full ml-input-light rounded-xl text-sm p-2.5 font-bold text-slate-700 transition-colors"
                                :class="algorithmError ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-200 focus:border-[#00BCD4] focus:ring-[#00BCD4]'">
                                <option value="" class="text-slate-400" disabled>-- Pilih Algoritma --</option>
                                <template x-for="(data, key) in algorithms" :key="key">
                                    <option :value="key" class="text-slate-900" x-text="data.name"></option>
                                </template>
                            </select>
                            <p x-show="algorithmError" x-transition class="text-[11px] text-rose-500 font-bold mt-1.5 ml-font-gaming" x-text="algorithmError" style="display: none;"></p>
                        </div>
                        <button @click="analyze()" :disabled="isAnalyzing" 
                            class="w-full flex justify-center items-center border border-transparent rounded-xl shadow-md ml-font-gaming transition-all duration-200 disabled:opacity-70 disabled:cursor-not-allowed"
                            style="padding: 10px 16px; font-size: 18px; font-weight: 700; height: 44px; background-color: #00BCD4 !important; color: #ffffff !important;" onmouseover="if(!this.disabled) this.style.backgroundColor='#0097A7'" onmouseout="if(!this.disabled) this.style.backgroundColor='#00BCD4'">
                            <span x-show="!isAnalyzing" class="flex items-center justify-center space-x-1.5">
                                <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                <span>Analisis</span>
                            </span>
                            <span x-show="isAnalyzing" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-1.5 text-white" style="width: 14px; height: 14px; flex-shrink: 0;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Proses..</span>
                            </span>
                        </button>
                    </div>

                    <!-- PREPROCESSING & RESULT CONTAINER -->
                    <div x-show="hasAnalyzed" x-transition.opacity class="space-y-5 pt-5" style="border-top: 1px solid #e2e8f0;">
                        
                        <!-- Preprocessing Steps -->
                        <div>
                            <h4 class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2 ml-font-gaming">Tahapan Preprocessing Data</h4>
                            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 text-[11px] space-y-3 font-mono text-slate-700">
                                <div class="flex flex-col sm:flex-row sm:justify-between border-b border-slate-200 pb-2">
                                    <span class="text-cyan-600 font-bold">1. Input Asli:</span>
                                    <span class="text-slate-600 text-left sm:text-right mt-1 sm:mt-0 break-all font-semibold" x-text="preprocessing.original"></span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between border-b border-slate-200 pb-2">
                                    <span class="text-cyan-600 font-bold">2. Case Folding:</span>
                                    <span class="text-slate-600 text-left sm:text-right mt-1 sm:mt-0 break-all font-semibold" x-text="preprocessing.lowercase"></span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between border-b border-slate-200 pb-2">
                                    <span class="text-cyan-600 font-bold">3. Cleansing:</span>
                                    <span class="text-slate-600 text-left sm:text-right mt-1 sm:mt-0 break-all font-semibold" x-text="preprocessing.cleaned"></span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between border-b border-slate-200 pb-2">
                                    <span class="text-cyan-600 font-bold">4. Normalisasi:</span>
                                    <span class="text-slate-600 text-left sm:text-right mt-1 sm:mt-0 break-all font-semibold" x-text="preprocessing.normalized"></span>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:justify-between border-b border-slate-200 pb-2">
                                    <span class="text-emerald-600 font-bold">5. Stemmed (Teks Bersih):</span>
                                    <span class="text-emerald-700 font-bold text-left sm:text-right mt-1 sm:mt-0 break-all bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 font-mono" x-text="preprocessing.stemmed"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Classification Result (Victory / Defeat MLBB Style) -->
                        <div class="p-5 rounded-xl flex items-center justify-between border transition-all duration-300 shadow-sm"
                            :class="{
                                'bg-emerald-50 border-emerald-250 text-emerald-800': analysisResult === 'Positif',
                                'bg-rose-50 border-rose-250 text-rose-800': analysisResult === 'Negatif'
                            }">
                            <div>
                                <p class="text-[9px] font-bold uppercase tracking-widest opacity-60 ml-font-gaming"
                                   :class="analysisResult === 'Positif' ? 'text-emerald-700' : 'text-rose-700'">
                                    HASIL PENGUJIAN
                                </p>
                                
                                <div class="flex items-center space-x-3 mt-1.5">
                                    <!-- VICTORY Banner (Flat green game accent) -->
                                    <div x-show="analysisResult === 'Positif'" class="flex flex-col">
                                        <span class="text-3xl font-black tracking-widest text-emerald-600 italic uppercase ml-font-gaming">
                                            POSITIF
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-500 tracking-wider uppercase mt-0.5">
                                            Klasifikasi: Ulasan Positif
                                        </span>
                                    </div>

                                    <!-- DEFEAT Banner (Flat red game accent) -->
                                    <div x-show="analysisResult === 'Negatif'" class="flex flex-col">
                                        <span class="text-3xl font-black tracking-widest text-rose-600 italic uppercase ml-font-gaming">
                                            NEGATIF
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-500 tracking-wider uppercase mt-0.5">
                                            Klasifikasi: Ulasan Negatif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="shrink-0">
                                <span class="inline-flex px-3 py-1 bg-white rounded-md text-xs font-bold border border-slate-200 text-slate-700 shadow-sm ml-font-gaming" x-text="`Confidence: ${confidenceScore}%`"></span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- FEEDBACK POPUP MODAL -->
                <div x-show="showFeedbackPopup" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     style="display: none;"
                     @keydown.escape.window="skipFeedback()">
                    
                    <!-- Backdrop -->
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="skipFeedback()"></div>
                    
                    <!-- Modal Content -->
                    <div x-show="showFeedbackPopup"
                         x-transition:enter="transition ease-out duration-300 delay-100"
                         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-90"
                         class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                        
                        <!-- Header Accent Bar -->
                        <div class="h-1.5 w-full" style="background: linear-gradient(to right, #00BCD4, #0097A7);"></div>
                        
                        <div class="p-6 sm:p-8">
                            <!-- Icon -->
                            <div class="flex justify-center mb-4">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg" style="background: linear-gradient(135deg, #00BCD4, #0097A7);">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                                </div>
                            </div>

                            <!-- Title -->
                            <h3 class="text-center text-sm font-black uppercase tracking-wider ml-font-gaming mb-2" style="color: #00BCD4;">Feedback Prediksi</h3>
                            <p class="text-center text-xs text-slate-500 font-semibold mb-5 leading-relaxed">
                                Apakah hasil prediksi sentimen ini<br>sudah <strong class="text-slate-700">benar</strong> menurut Anda?
                            </p>

                            <!-- Preview Box -->
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-6">
                                <div class="flex items-start gap-3 mb-2">
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 ml-font-gaming whitespace-nowrap mt-0.5">Ulasan:</span>
                                    <span class="text-xs font-semibold text-slate-700 line-clamp-2" x-text="sentence"></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 ml-font-gaming">Prediksi:</span>
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider ml-font-gaming"
                                          :class="analysisResult === 'Positif' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200'"
                                          x-text="analysisResult"></span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                <button @click="submitFeedback('benar')" 
                                        :disabled="feedbackSubmitting"
                                        class="flex items-center justify-center gap-2 px-4 py-3 bg-emerald-50 hover:bg-emerald-100 border-2 border-emerald-200 hover:border-emerald-300 text-emerald-700 rounded-xl transition-all duration-200 group">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-xs font-black uppercase tracking-wider ml-font-gaming">Benar</span>
                                </button>
                                <button @click="submitFeedback('salah')" 
                                        :disabled="feedbackSubmitting"
                                        class="flex items-center justify-center gap-2 px-4 py-3 bg-rose-50 hover:bg-rose-100 border-2 border-rose-200 hover:border-rose-300 text-rose-700 rounded-xl transition-all duration-200 group">
                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    <span class="text-xs font-black uppercase tracking-wider ml-font-gaming">Salah</span>
                                </button>
                            </div>

                            <!-- Skip Link -->
                            <button @click="skipFeedback()" class="w-full text-center text-[11px] font-bold text-slate-400 hover:text-slate-600 transition-colors py-1">
                                Lewati saja →
                            </button>
                        </div>
                    </div>
                </div>

                <!-- RATING POPUP MODAL -->
                <div x-show="showRatingPopup" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                     style="display: none;"
                     @keydown.escape.window="skipRating()">
                    
                    <!-- Backdrop -->
                    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="skipRating()"></div>
                    
                    <!-- Modal Content -->
                    <div x-show="showRatingPopup"
                         x-transition:enter="transition ease-out duration-300 delay-100"
                         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-90"
                         class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
                        
                        <!-- Header Accent Bar -->
                        <div class="h-1.5 w-full bg-amber-400"></div>
                        
                        <div class="p-6 sm:p-8">
                            <!-- Icon -->
                            <div class="flex justify-center mb-4">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg bg-amber-50 border-2 border-amber-200">
                                    <span class="text-3xl">⭐</span>
                                </div>
                            </div>

                            <!-- Title -->
                            <h3 class="text-center text-sm font-black uppercase tracking-wider ml-font-gaming mb-2 text-amber-600">Beri Rating Aplikasi</h3>
                            <p class="text-center text-xs text-slate-500 font-semibold mb-5 leading-relaxed">
                                Anda sudah mencoba beberapa kali analisis.<br>Bagaimana pengalaman Anda sejauh ini?
                            </p>

                            <!-- Star Rating Input -->
                            <div class="flex justify-center items-center space-x-2 mb-4">
                                <template x-for="i in 5">
                                    <button @click="ratingValue = i" 
                                            class="focus:outline-none transition-transform hover:scale-110"
                                            :class="ratingValue >= i ? 'text-amber-400' : 'text-slate-200'">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    </button>
                                </template>
                            </div>

                            <!-- Comment Input -->
                            <div class="mb-6">
                                <label for="ratingComment" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 ml-font-gaming text-center">Tinggalkan Pesan (Opsional)</label>
                                <textarea id="ratingComment" x-model="ratingComment" rows="2" 
                                    class="block w-full bg-slate-50 border border-slate-200 rounded-xl text-xs p-3 placeholder:text-slate-400 focus:ring-amber-400 focus:border-amber-400 font-medium transition-colors" 
                                    placeholder="Tuliskan pengalaman Anda..."></textarea>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex flex-col gap-3 mb-4">
                                <button @click="submitRating()" 
                                        :disabled="ratingSubmitting || ratingValue === 0"
                                        class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl transition-all duration-200 font-black uppercase tracking-wider ml-font-gaming shadow-md"
                                        :class="(ratingValue > 0 && !ratingSubmitting) ? 'bg-amber-400 hover:bg-amber-500 text-white' : 'bg-slate-200 text-slate-400 cursor-not-allowed'">
                                    <span x-show="!ratingSubmitting">Kirim Rating</span>
                                    <span x-show="ratingSubmitting">Mengirim...</span>
                                </button>
                            </div>

                            <!-- Skip Link -->
                            <button @click="skipRating()" class="w-full text-center text-[11px] font-bold text-slate-400 hover:text-slate-600 transition-colors py-1">
                                Nanti Saja →
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ROW 3: Algoritma Hasil (Kiri RF, Kanan KNN - Side by Side on Desktop) -->
            <div class="ml-algo-grid">
                <template x-for="(data, key) in algorithms" :key="key">
                    <div class="rounded-2xl transition-all duration-300 flex flex-col"
                        :class="key === 'random_forest' ? 'ml-card-rf' : 'ml-card-knn'"
                        style="padding: 1.75rem;">

                        <!-- CARD HEADER: Icon + Title + Badge -->
                        <div class="card-divider flex items-center justify-between border-b pb-4 mb-5" style="border-color: rgba(255,255,255,0.25) !important;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <!-- Icon circle -->
                                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg style="width: 18px; height: 18px; color: white;" fill="none" stroke="white" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" x-show="key === 'random_forest'" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" x-show="key !== 'random_forest'" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p style="color: rgba(255,255,255,0.65) !important; font-size: 9px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 2px;">Algoritma Klasifikasi</p>
                                    <h4 class="ml-font-gaming" style="color: #ffffff !important; font-size: 15px; font-weight: 900; text-transform: uppercase; font-style: italic; letter-spacing: 0.05em; line-height: 1.2;" x-text="data.name"></h4>
                                </div>
                            </div>
                            <span x-show="key === 'random_forest'" class="ml-font-gaming" style="background-color: rgba(255,255,255,0.25); border: 1px solid rgba(255,255,255,0.5); color: #ffffff !important; font-size: 9px; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; padding: 4px 10px; border-radius: 99px; flex-shrink: 0;">
                                ⭐ Terbaik
                            </span>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-5">
                            <p style="color: rgba(255,255,255,0.85); font-size: 11px; line-height: 1.5; font-weight: 500;" x-text="data.desc"></p>
                        </div>

                        <!-- 2x2 Grid Metrics with generous spacing -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; text-align: center;">
                            <div class="metric-sub" style="padding: 14px 8px; border-radius: 12px;">
                                <p class="ml-font-gaming" style="color: rgba(255,255,255,0.65) !important; font-size: 9px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 6px;">Accuracy</p>
                                <p class="ml-font-gaming" style="color: #ffffff !important; font-size: 1.6rem; font-weight: 900; line-height: 1;" x-text="data.accuracy"></p>
                            </div>
                            <div class="metric-sub" style="padding: 14px 8px; border-radius: 12px;">
                                <p class="ml-font-gaming" style="color: rgba(255,255,255,0.65) !important; font-size: 9px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 6px;">Precision</p>
                                <p class="ml-font-gaming" style="color: #ffffff !important; font-size: 1.6rem; font-weight: 900; line-height: 1;" x-text="data.precision"></p>
                            </div>
                            <div class="metric-sub" style="padding: 14px 8px; border-radius: 12px;">
                                <p class="ml-font-gaming" style="color: rgba(255,255,255,0.65) !important; font-size: 9px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 6px;">Recall</p>
                                <p class="ml-font-gaming" style="color: #ffffff !important; font-size: 1.6rem; font-weight: 900; line-height: 1;" x-text="data.recall"></p>
                            </div>
                            <div class="metric-sub" style="padding: 14px 8px; border-radius: 12px;">
                                <p class="ml-font-gaming" style="color: rgba(255,255,255,0.65) !important; font-size: 9px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; margin-bottom: 6px;">F1-Score</p>
                                <p class="ml-font-gaming" style="color: #ffffff !important; font-size: 1.6rem; font-weight: 900; line-height: 1;" x-text="data.f1"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- ROW 4: Riwayat Pengujian Terbaru (Full Width) -->
                <!-- Riwayat Pengujian -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between" style="border-left: 4px solid #00BCD4 !important;">
                    <div>
                        <div class="flex items-center justify-between pb-6 mb-8" style="border-bottom: 2.5px solid; border-image: linear-gradient(to right, #00BCD4 0%, #00BCD4 45%, rgba(0, 188, 212, 0.15) 100%) 1;">
                            <div class="flex items-center">
                                <div class="p-3 bg-[#00BCD4]/10 text-[#00BCD4] rounded-xl flex items-center justify-center shadow-sm">
                                    <svg style="width: 32px; height: 32px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-wider uppercase ml-font-gaming" style="margin-left: 18px; color: #00BCD4 !important;">
                                    Riwayat Pengujian Terbaru
                                </h3>
                            </div>
                        </div>

                        <!-- Log Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-xs text-left text-slate-500 ml-desktop-table-full">
                                <thead class="text-xs uppercase ml-table-header rounded-lg ml-font-gaming">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 ml-desktop-first-col">Ulasan Pemain</th>
                                        <th scope="col" class="px-4 py-3 whitespace-nowrap">Algoritma</th>
                                        <th scope="col" class="px-4 py-3 text-center">Hasil Sentimen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($latestPredictions as $log)
                                        <tr class="bg-transparent border-b border-slate-200 hover:bg-slate-50 transition-colors">
                                            <td class="px-4 py-3 font-semibold text-slate-700 max-w-[280px] truncate ml-desktop-first-col" title="{{ $log->teks_asli }}">
                                                {{ $log->teks_asli }}
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-slate-500 font-medium">
                                                {{ $log->algoritma->nama ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider ml-font-gaming {{ $log->hasil_prediksi === 'positif' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                                    {{ ucfirst($log->hasil_prediksi) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-4 py-8 text-center text-slate-400 font-semibold">
                                                Belum ada riwayat pengujian. Silakan masukkan ulasan di atas.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>

        </div>
    </div>
    <x-footer />

    <!-- Alpine.js Dashboard Controller -->
    <script>
        function dashboardData() {
            return {
                sentence: '',
                sentenceError: '',
                selectedAlgorithm: '',
                algorithmError: '',
                isAnalyzing: false,
                hasAnalyzed: false,
                analysisResult: '',
                confidenceScore: 0,
                activeTab: 'dataset',
                
                // Feedback popup state
                showFeedbackPopup: false,
                feedbackSubmitting: false,
                feedbackSubmitted: false,
                lastPrediksiId: null,

                // Rating popup state
                showRatingPopupPending: false,
                showRatingPopup: false,
                ratingSubmitting: false,
                ratingValue: 0,
                ratingComment: '',
                
                // Preprocessing simulation steps
                preprocessing: {
                    original: '',
                    lowercase: '',
                    cleaned: '',
                    normalized: '',
                    stemmed: ''
                },

                // Metrics from Database
                algorithms: {
                    @foreach($dbAlgorithms as $algo)
                    '{{ strtolower(str_replace(' ', '_', $algo->nama)) === 'random_forest' ? 'random_forest' : 'knn' }}': { 
                        name: '{{ $algo->nama }}', 
                        desc: {!! json_encode($algo->deskripsi) !!},
                        accuracy: '{{ floatval($algo->akurasi) }}%', 
                        precision: '{{ floatval($algo->precision) }}%', 
                        recall: '{{ floatval($algo->recall) }}%', 
                        f1: '{{ floatval($algo->f1_score) }}%' 
                    }{{ $loop->last ? '' : ',' }}
                    @endforeach
                },




                analyze() {
                    this.sentenceError = '';
                    this.algorithmError = '';
                    
                    const text = this.sentence.trim();
                    const wordCount = text ? text.split(/\s+/).filter(word => word.length > 0).length : 0;
                    
                    let hasError = false;
                    
                    if (wordCount < 4) {
                        this.sentenceError = 'Minimal 4 kata diperlukan.';
                        hasError = true;
                    }
                    
                    if (!this.selectedAlgorithm) {
                        this.algorithmError = 'Pilih algoritma terlebih dahulu.';
                        hasError = true;
                    }
                    
                    if (hasError) return;
                    
                    this.isAnalyzing = true;
                    this.hasAnalyzed = false;
                    this.feedbackSubmitted = false;
                    this.lastPrediksiId = null;

                    // Send Real Request to Laravel API
                    fetch('/api/analyze', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            teks: text,
                            algoritma: this.selectedAlgorithm
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            alert(data.message || 'Terjadi kesalahan saat memproses data.');
                            this.isAnalyzing = false;
                            return;
                        }

                        // Simulate processing delay for UI animation
                        setTimeout(() => {
                            this.isAnalyzing = false;
                            this.hasAnalyzed = true;
                            
                            // For UI animation steps
                            const lowercase = text.toLowerCase();
                            const cleaned = lowercase.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trim();
                            
                            // Use the real cleaned text from API as the final step
                            this.preprocessing = {
                                original: text,
                                lowercase: lowercase,
                                cleaned: cleaned,
                                normalized: data.teks_bersih || cleaned,
                                stemmed: data.teks_bersih || cleaned
                            };

                            // SET REAL RESULTS FROM API
                            this.analysisResult = data.hasil;
                            this.confidenceScore = data.confidence || 0;
                            this.lastPrediksiId = data.prediksi_id;
                            this.showRatingPopupPending = data.should_show_rating || false;

                            // Show feedback popup automatically
                            setTimeout(() => {
                                if (this.lastPrediksiId && !this.feedbackSubmitted) {
                                    this.showFeedbackPopup = true;
                                }
                            }, 1500);

                        }, 1200);
                    })
                    .catch(error => {
                        console.error('API Error:', error);
                        alert('Gagal menghubungi server. Pastikan Flask API sudah berjalan.');
                        this.isAnalyzing = false;
                    });
                },

                submitFeedback(status) {
                    if (!this.lastPrediksiId || this.feedbackSubmitting) return;
                    
                    this.feedbackSubmitting = true;
                    
                    fetch('{{ route("feedback.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            prediksi_id: this.lastPrediksiId,
                            status: status
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.feedbackSubmitting = false;
                        this.feedbackSubmitted = true;
                        this.showFeedbackPopup = false;
                        this.checkRatingPopup();
                    })
                    .catch(err => {
                        this.feedbackSubmitting = false;
                        this.showFeedbackPopup = false;
                        console.error('Feedback error:', err);
                        this.checkRatingPopup();
                    });
                },

                skipFeedback() {
                    this.showFeedbackPopup = false;
                    this.checkRatingPopup();
                },

                checkRatingPopup() {
                    if (this.showRatingPopupPending) {
                        setTimeout(() => {
                            this.showRatingPopup = true;
                            this.showRatingPopupPending = false;
                        }, 500); // Wait a bit after feedback modal closes
                    }
                },

                submitRating() {
                    if (this.ratingSubmitting) return;
                    this.ratingSubmitting = true;

                    fetch('{{ route("rating.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            rating: this.ratingValue,
                            komentar: this.ratingComment
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.ratingSubmitting = false;
                        this.showRatingPopup = false;
                    })
                    .catch(err => {
                        this.ratingSubmitting = false;
                        this.showRatingPopup = false;
                        console.error('Rating error:', err);
                    });
                },

                skipRating() {
                    this.showRatingPopup = false;
                }
            }
        }
    </script>
</x-app-layout>
