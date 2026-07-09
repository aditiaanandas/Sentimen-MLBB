<x-app-layout>
    <div class="py-6 sm:py-10 min-h-screen ml-bg-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <!-- Page Header -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between" style="border-left: 4px solid #00BCD4 !important;">
                <div class="flex items-center justify-between pb-6 mb-2" style="border-bottom: 2.5px solid; border-image: linear-gradient(to right, #00BCD4 0%, #00BCD4 45%, rgba(0, 188, 212, 0.15) 100%) 1;">
                    <div class="flex items-center">
                        <div class="p-3 bg-[#00BCD4]/10 text-[#00BCD4] rounded-xl flex items-center justify-center shadow-sm">
                            <svg style="width: 32px; height: 32px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div style="margin-left: 18px;">
                            <p style="color: rgba(71,85,105,0.6) !important; font-size: 10px; font-weight: 750; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 2px;" class="ml-font-gaming">Log Aktivitas Anda</p>
                            <h3 class="text-base sm:text-lg md:text-xl font-extrabold tracking-wider uppercase ml-font-gaming" style="color: #00BCD4 !important; line-height: 1.2;">
                                Riwayat Pengujian Saya
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Info Alert if there are entries -->
                @if(session('success'))
                    <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="mt-4 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        <span>{{ session('warning') }}</span>
                    </div>
                @endif
            </div>

            <!-- FILTER BAR (User) -->
            <div class="ml-card-light rounded-2xl p-5">
                <form action="{{ route('history.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                    <!-- Search Input -->
                    <div class="sm:col-span-6">
                        <label for="search" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Cari Ulasan</label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Masukkan kata kunci..." 
                            class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-medium placeholder:text-slate-400">
                    </div>

                    <!-- Algorithm Dropdown -->
                    <div class="sm:col-span-3">
                        <label for="algorithm" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Algoritma</label>
                        <select id="algorithm" name="algorithm" class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-bold text-slate-700">
                            <option value="">-- Semua --</option>
                            @foreach($algorithms as $algo)
                                <option value="{{ $algo->id }}" {{ request('algorithm') == $algo->id ? 'selected' : '' }}>{{ $algo->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sentiment Dropdown -->
                    <div class="sm:col-span-3">
                        <label for="sentiment" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 ml-font-gaming mb-1.5">Sentimen</label>
                        <select id="sentiment" name="sentiment" class="block w-full ml-input-light rounded-xl text-xs p-2.5 font-bold text-slate-700">
                            <option value="">-- Semua --</option>
                            <option value="positif" {{ request('sentiment') === 'positif' ? 'selected' : '' }}>Positif</option>
                            <option value="negatif" {{ request('sentiment') === 'negatif' ? 'selected' : '' }}>Negatif</option>
                        </select>
                    </div>

                    <!-- Buttons Row -->
                    <div class="sm:col-span-12 flex justify-end gap-3 mt-2">
                        <a href="{{ route('history.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-colors ml-font-gaming flex items-center justify-center border border-slate-200 shadow-sm">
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
                        <thead class="text-xs uppercase ml-table-header rounded-lg ml-font-gaming">
                            <tr>
                                <th scope="col" class="px-5 py-4 ml-desktop-first-col">Ulasan Pemain</th>
                                <th scope="col" class="px-5 py-4 whitespace-nowrap">Algoritma</th>
                                <th scope="col" class="px-5 py-4 text-center">Hasil Sentimen</th>
                                <th scope="col" class="px-5 py-4 text-center">Confidence</th>
                                <th scope="col" class="px-5 py-4 text-center whitespace-nowrap">Tanggal Pengujian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $log)
                                <tr class="bg-transparent border-b border-slate-200 hover:bg-slate-50/50 transition-colors">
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-slate-400 font-semibold text-sm">
                                        Belum ada riwayat pengujian. Silakan masukkan ulasan di <a href="{{ route('dashboard') }}" class="text-[#00BCD4] hover:underline">Halaman Simulator</a>.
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
