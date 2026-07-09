<x-app-layout>
    <div class="py-6 sm:py-10 min-h-screen ml-bg-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Page Header -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between" style="border-left: 4px solid #00BCD4 !important;">
                <div class="flex items-center justify-between pb-6 mb-2" style="border-bottom: 2.5px solid; border-image: linear-gradient(to right, #00BCD4 0%, #00BCD4 45%, rgba(0, 188, 212, 0.15) 100%) 1;">
                    <div class="flex items-center">
                        <div class="p-3 bg-[#00BCD4]/10 text-[#00BCD4] rounded-xl flex items-center justify-center shadow-sm">
                            <svg style="width: 32px; height: 32px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                        <div style="margin-left: 18px;">
                            <p style="color: rgba(71,85,105,0.6) !important; font-size: 10px; font-weight: 750; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 2px;" class="ml-font-gaming">Panel Administrator</p>
                            <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-wider uppercase ml-font-gaming" style="color: #00BCD4 !important; line-height: 1.2;">
                                Kelola Riwayat Global
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Session Feedback Alerts -->
                @if(session('success'))
                    <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
            </div>

            <!-- SUMMARY STATS CARDS (Admin Only) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1: Total Pengujian -->
                <div class="ml-card-light rounded-xl flex items-center justify-between border-l-4 border-[#00BCD4] p-5 shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-1">Total Pengujian</p>
                        <h4 class="text-2xl font-black text-slate-800 ml-font-gaming leading-none">{{ $totalPengujian }}</h4>
                    </div>
                    <div class="p-3 bg-[#00BCD4]/10 text-[#00BCD4] rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                </div>

                <!-- Card 2: Sentimen Positif -->
                <div class="ml-card-light rounded-xl flex items-center justify-between border-l-4 border-emerald-500 p-5 shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-1">Sentimen Positif</p>
                        <h4 class="text-2xl font-black text-emerald-600 ml-font-gaming leading-none">{{ $totalPositif }}</h4>
                    </div>
                    <div class="p-3 bg-emerald-50 text-emerald-650 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <!-- Card 3: Sentimen Negatif -->
                <div class="ml-card-light rounded-xl flex items-center justify-between border-l-4 border-rose-500 p-5 shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-1">Sentimen Negatif</p>
                        <h4 class="text-2xl font-black text-rose-600 ml-font-gaming leading-none">{{ $totalNegatif }}</h4>
                    </div>
                    <div class="p-3 bg-rose-50 text-rose-650 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <!-- Card 4: Algoritma Terpopuler -->
                <div class="ml-card-light rounded-xl flex items-center justify-between border-l-4 border-amber-500 p-5 shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-1">Algoritma Terpopuler</p>
                        <h4 class="text-lg font-black text-amber-600 ml-font-gaming leading-none truncate max-w-[130px] uppercase" title="{{ $popularAlgo }}">{{ $popularAlgo }}</h4>
                    </div>
                    <div class="p-3 bg-amber-50 text-amber-650 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
            </div>

            <!-- FILTER BAR (Admin) -->
            <div class="ml-card-light rounded-2xl p-5">
                <form action="{{ route('admin.history.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    <!-- Search Input (User/Ulasan) -->
                    <div class="sm:col-span-4">
                        <label for="search" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Cari User / Ulasan</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau ulasan..." 
                            class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-medium placeholder:text-slate-400">
                    </div>

                    <!-- Algorithm Dropdown -->
                    <div class="sm:col-span-2">
                        <label for="algorithm" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Algoritma</label>
                        <select id="algorithm" name="algorithm" class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-bold text-slate-700">
                            <option value="">-- Semua --</option>
                            @foreach($algorithms as $algo)
                                <option value="{{ $algo->id }}" {{ request('algorithm') == $algo->id ? 'selected' : '' }}>{{ $algo->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sentiment Dropdown -->
                    <div class="sm:col-span-2">
                        <label for="sentiment" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Sentimen</label>
                        <select id="sentiment" name="sentiment" class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-bold text-slate-700">
                            <option value="">-- Semua --</option>
                            <option value="positif" {{ request('sentiment') === 'positif' ? 'selected' : '' }}>Positif</option>
                            <option value="negatif" {{ request('sentiment') === 'negatif' ? 'selected' : '' }}>Negatif</option>
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div class="sm:col-span-2">
                        <label for="start_date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Dari Tanggal</label>
                        <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" 
                            class="block w-full ml-input-light rounded-xl text-xs p-2 font-bold text-slate-750">
                    </div>

                    <!-- End Date -->
                    <div class="sm:col-span-2">
                        <label for="end_date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Sampai Tanggal</label>
                        <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" 
                            class="block w-full ml-input-light rounded-xl text-xs p-2 font-bold text-slate-750">
                    </div>

                    <!-- Buttons Row -->
                    <div class="sm:col-span-12 flex justify-end gap-3 mt-2">
                        <a href="{{ route('admin.history.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors ml-font-gaming flex items-center justify-center border border-slate-200 shadow-sm">
                            Reset
                        </a>
                        <button type="submit" class="px-6 py-2 ml-btn-cyan text-xs font-bold rounded-xl transition-all shadow-sm ml-font-gaming flex items-center justify-center border border-transparent">
                            Cari & Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Main History Card Table -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs text-left text-slate-500 ml-desktop-table-full">
                        <thead class="text-xs uppercase ml-table-header rounded-lg ml-font-gaming" style="background-color: #00BCD4 !important;">
                             <tr>
                                <th scope="col" class="px-5 py-4 whitespace-nowrap">User</th>
                                <th scope="col" class="px-5 py-4 ml-desktop-first-col">Ulasan</th>
                                <th scope="col" class="px-5 py-4 whitespace-nowrap">Algoritma</th>
                                <th scope="col" class="px-5 py-4 text-center">Sentimen</th>
                                <th scope="col" class="px-5 py-4 text-center">Confidence</th>
                                <th scope="col" class="px-5 py-4 text-center whitespace-nowrap">Tanggal</th>
                                <th scope="col" class="px-5 py-4 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $log)
                                <tr class="bg-transparent border-b border-slate-200 hover:bg-slate-50/50 transition-colors">
                                    
                                    <!-- User Name -->
                                    <td class="px-5 py-4 whitespace-nowrap font-bold text-slate-800">
                                        {{ $log->user->name ?? 'Tamu' }}
                                        <p class="text-[9px] text-slate-450 font-semibold">{{ $log->user->email ?? '-' }}</p>
                                    </td>

                                    <!-- Review text -->
                                    <td class="px-5 py-4 font-semibold text-slate-700 max-w-[280px] truncate ml-desktop-first-col" title="{{ $log->teks_asli }}">
                                        {{ $log->teks_asli }}
                                    </td>
                                    
                                    <!-- Algorithm Name -->
                                    <td class="px-5 py-4 whitespace-nowrap font-medium text-slate-500">
                                        {{ $log->algoritma->nama ?? '-' }}
                                    </td>
                                    
                                    <!-- Sentiment Outcome -->
                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider ml-font-gaming {{ $log->hasil_prediksi === 'positif' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                            {{ ucfirst($log->hasil_prediksi) }}
                                        </span>
                                    </td>
                                    
                                    <!-- Confidence Score -->
                                    <td class="px-5 py-4 text-center font-bold text-slate-650 ml-font-gaming">
                                        {{ $log->confidence ? number_format($log->confidence * 100, 1) . '%' : '-' }}
                                    </td>
                                    
                                    <!-- Created At Date -->
                                    <td class="px-5 py-4 text-center text-slate-400 font-medium whitespace-nowrap">
                                        {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    </td>

                                    <!-- Action: Delete -->
                                    <td class="px-5 py-4 text-center whitespace-nowrap">
                                        <button type="button" x-data @click="$dispatch('open-confirm-modal', {
                                                title: 'Hapus Riwayat',
                                                message: 'Apakah Anda yakin ingin menghapus data riwayat pengujian ini?',
                                                action: '{{ route('admin.history.destroy', $log->id) }}',
                                                method: 'DELETE'
                                            })"
                                            class="p-2 text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors border border-rose-200/50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center text-slate-400 font-semibold text-sm">
                                        Belum ada riwayat pengujian global yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                @if($riwayat->hasPages())
                    <div class="p-5 border-t border-slate-100">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
    <x-footer />
</x-app-layout>
