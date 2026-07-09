<x-app-layout>
    <div class="py-6 sm:py-10 min-h-screen ml-bg-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Page Header -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between" style="border-left: 4px solid #00BCD4 !important;">
                <div class="flex items-center justify-between pb-6 mb-2" style="border-bottom: 2.5px solid; border-image: linear-gradient(to right, #00BCD4 0%, #00BCD4 45%, rgba(0, 188, 212, 0.15) 100%) 1;">
                    <div class="flex items-center gap-4">
                        <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, #00BCD4, #0097A7);">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                        <div>
                            <h1 class="text-base sm:text-lg font-extrabold tracking-wider uppercase ml-font-gaming" style="color: #00BCD4;">Manajemen Rating Aplikasi</h1>
                            <p class="text-xs text-slate-400 font-medium">Panel admin untuk memantau dan memoderasi ulasan rating.</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-block px-3 py-1 bg-[#00BCD4]/10 text-[#00BCD4] text-[10px] font-black rounded-full ml-font-gaming uppercase tracking-wider border border-[#00BCD4]/20">
                        Admin Panel
                    </span>
                </div>

                <!-- Session Alert -->
                @if(session('success'))
                    <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
            </div>

            <!-- ANALYTICS PANEL -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left: Big Average Score -->
                <div class="ml-card-light rounded-2xl p-6 flex flex-col items-center justify-center text-center border-t-4 border-amber-400 shadow-sm">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-2">Rata-rata Rating</p>
                    <span class="text-7xl font-black ml-font-gaming leading-none" style="color: #00BCD4;">
                        {{ number_format($averageRating, 1) }}
                    </span>
                    <span class="text-base text-slate-400 font-bold ml-font-gaming mb-3">/ 5.0</span>
                    <div class="flex items-center gap-1 mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-6 h-6 {{ $i <= round($averageRating) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs font-bold text-slate-500 ml-font-gaming">Total: <span class="text-slate-700">{{ $totalRatings }}</span> Ulasan</p>
                </div>

                <!-- Right: Star Distribution Bars -->
                <div class="lg:col-span-2 ml-card-light rounded-2xl p-6 shadow-sm">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-font-gaming mb-5">Distribusi Bintang</p>
                    <div class="space-y-3">
                        @foreach($distribution as $star => $data)
                        <div class="flex items-center gap-3">
                            <!-- Star Label -->
                            <div class="flex items-center gap-1 w-16 shrink-0">
                                <span class="text-xs font-black ml-font-gaming text-slate-600">{{ $star }}</span>
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <!-- Progress Bar -->
                            <div class="flex-1 bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                <div class="h-2.5 rounded-full transition-all duration-500"
                                    style="width: {{ $data['percentage'] }}%; background: {{ $star >= 4 ? 'linear-gradient(90deg, #f59e0b, #fbbf24)' : ($star == 3 ? 'linear-gradient(90deg, #00BCD4, #0097A7)' : 'linear-gradient(90deg, #f87171, #fb923c)') }};">
                                </div>
                            </div>
                            <!-- Count and Percentage -->
                            <div class="flex items-center gap-1.5 w-20 shrink-0 justify-end">
                                <span class="text-xs font-black text-slate-700">{{ $data['count'] }}</span>
                                <span class="text-[10px] text-slate-400 font-semibold">({{ $data['percentage'] }}%)</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- REVIEW TABLE -->
            <div class="ml-card-light rounded-2xl flex flex-col justify-between">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs text-left text-slate-500 ml-desktop-table-full">
                        <thead class="text-xs uppercase ml-table-header rounded-lg ml-font-gaming" style="background-color: #00BCD4 !important;">
                            <tr>
                                <th scope="col" class="px-5 py-4 whitespace-nowrap">User</th>
                                <th scope="col" class="px-5 py-4 text-center">Rating</th>
                                <th scope="col" class="px-5 py-4 ml-desktop-first-col">Komentar</th>
                                <th scope="col" class="px-5 py-4 text-center whitespace-nowrap">Tanggal</th>
                                <th scope="col" class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $item)
                                <tr class="bg-transparent border-b border-slate-100 hover:bg-slate-50 transition-colors align-top">
                                    <!-- User -->
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 font-black text-[10px] text-white ml-font-gaming" style="background: linear-gradient(135deg, #00BCD4, #0097A7);">
                                                {{ strtoupper(substr($item->user->name ?? '?', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-700 text-xs">{{ $item->user->name ?? '-' }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $item->user->email ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Stars -->
                                    <td class="px-5 py-4 text-center">
                                        <div class="flex items-center justify-center gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <svg class="w-3.5 h-3.5 {{ $i <= $item->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                        <span class="text-[10px] font-black text-slate-500 ml-font-gaming">{{ $item->rating }}/5</span>
                                    </td>
                                    <!-- Komentar -->
                                    <td class="px-5 py-4 ml-desktop-first-col text-slate-600 font-medium italic max-w-xs">
                                        @if($item->komentar)
                                            "{{ $item->komentar }}"
                                        @else
                                            <span class="text-slate-300 not-italic">Tidak ada komentar</span>
                                        @endif
                                    </td>
                                    <!-- Date -->
                                    <td class="px-5 py-4 text-center whitespace-nowrap text-slate-400 font-semibold ml-font-gaming text-[10px]">
                                        {{ $item->created_at->format('d M Y') }}
                                    </td>
                                    <!-- Delete -->
                                    <td class="px-5 py-4 text-center">
                                        <button type="button" x-data @click="$dispatch('open-confirm-modal', {
                                                title: 'Hapus Ulasan',
                                                message: 'Hapus ulasan dari {{ addslashes($item->user->name ?? 'user ini') }}?',
                                                action: '{{ route('admin.rating.destroy', $item->id) }}',
                                                method: 'DELETE'
                                            })"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 text-[10px] font-black rounded-lg transition-colors ml-font-gaming uppercase">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-400 font-semibold">
                                        Belum ada ulasan rating dari pemain.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($riwayat->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
    <x-footer />
</x-app-layout>
