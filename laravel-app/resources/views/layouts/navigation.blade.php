<nav x-data="{ open: false }" class="bg-white border-b border-slate-100 sticky top-0 z-50 shadow-[0_4px_30px_rgba(0,0,0,0.02)]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <!-- Left Side: Logo & Links -->
            <div class="flex items-center gap-10">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <img src="{{ asset('images/BIRU.png') }}" alt="Logo" class="h-9 w-auto object-contain drop-shadow-md group-hover:scale-105 transition-transform">
                        <span class="font-extrabold text-lg tracking-wide text-slate-800 uppercase italic">Sentimen <span style="color: #00BCD4;">MLBB</span></span>
                    </a>
                </div>
 
                <!-- Navigation Links (Desktop) -->
                <div class="hidden sm:flex items-center gap-8 ml-4">
                    <a href="{{ route('dashboard') }}" class="relative py-2 text-xs font-bold uppercase tracking-wider transition-colors {{ request()->routeIs('dashboard') ? 'text-[#00BCD4]' : 'text-slate-500 hover:text-slate-800' }}">
                        Home
                        @if (request()->routeIs('dashboard'))
                            <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-[#00BCD4]"></span>
                        @endif
                    </a>
                    
                    <a href="{{ Auth::user() && Auth::user()->role === 'admin' ? route('admin.history.index') : route('history.index') }}" class="relative py-2 text-xs font-bold uppercase tracking-wider transition-colors {{ request()->is('*history*') ? 'text-[#00BCD4]' : 'text-slate-500 hover:text-slate-800' }}">
                        History
                        @if (request()->is('*history*'))
                            <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-[#00BCD4]"></span>
                        @endif
                    </a>

                    <a href="{{ Auth::user() && Auth::user()->role === 'admin' ? route('admin.rating.index') : route('rating.index') }}" class="relative py-2 text-xs font-bold uppercase tracking-wider transition-colors {{ request()->is('*rating*') ? 'text-[#00BCD4]' : 'text-slate-500 hover:text-slate-800' }}">
                        Rating
                        @if (request()->is('*rating*'))
                            <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-[#00BCD4]"></span>
                        @endif
                    </a>

                    @if(Auth::user() && Auth::user()->role === 'admin')
                    <a href="{{ route('admin.feedback.index') }}" class="relative py-2 text-xs font-bold uppercase tracking-wider transition-colors {{ request()->is('*feedback*') ? 'text-[#00BCD4]' : 'text-slate-500 hover:text-slate-800' }}">
                        Feedback
                        @if (request()->is('*feedback*'))
                            <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 w-1.5 h-1.5 rounded-full bg-[#00BCD4]"></span>
                        @endif
                    </a>
                    @endif
                </div>
            </div>
 
            <!-- Right Side: Settings Dropdown -->
            <div class="hidden sm:flex items-center gap-4">

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2 p-1 pr-2 rounded-full hover:bg-slate-50 transition-colors focus:outline-none border border-transparent">
                            <!-- Avatar Initial -->
                            <div class="w-7 h-7 rounded-full bg-[#00BCD4]/10 border border-[#00BCD4]/20 flex items-center justify-center text-[#00BCD4] font-bold text-xs shadow-inner">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            
                            <div class="text-left hidden md:block">
                                <div class="text-xs font-bold text-slate-700 leading-none mb-0.5">{{ Auth::user()->name }}</div>
                                <div class="text-[9px] font-semibold text-slate-400 leading-none uppercase">{{ ucfirst(Auth::user()->role) }}</div>
                            </div>
 
                            <svg class="w-3.5 h-3.5 text-slate-400 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </x-slot>
 
                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-slate-100 md:hidden bg-slate-50/50 rounded-t-md">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-medium text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        
                        <x-dropdown-link :href="route('profile.edit')" class="text-xs font-bold text-slate-600 hover:text-[#00BCD4] hover:bg-cyan-50 flex items-center gap-2 py-2">
                            <svg style="width: 14px; height: 14px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Pengaturan Profil
                        </x-dropdown-link>
 
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-xs font-bold text-red-650 hover:text-red-700 hover:bg-red-50 flex items-center gap-2 py-2">
                                <svg style="width: 14px; height: 14px; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
 
            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden gap-3">
                
                <button class="p-2 text-slate-400 hover:text-[#00BCD4] bg-slate-50 rounded-full">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </button>
 
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-[#00BCD4] hover:bg-cyan-50 focus:outline-none transition duration-150 ease-in-out border border-slate-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
 
    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100 shadow-xl absolute w-full left-0">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-6 py-3 {{ request()->routeIs('dashboard') ? 'bg-cyan-50/50 text-[#00BCD4] font-bold border-l-4 border-[#00BCD4]' : 'text-slate-650 font-bold hover:bg-slate-50 border-l-4 border-transparent' }}">
                Home
            </a>
            <a href="{{ Auth::user() && Auth::user()->role === 'admin' ? route('admin.history.index') : route('history.index') }}" class="block px-6 py-3 {{ request()->is('*history*') ? 'bg-cyan-50/50 text-[#00BCD4] font-bold border-l-4 border-[#00BCD4]' : 'text-slate-650 font-bold hover:bg-slate-50 border-l-4 border-transparent' }}">
                History
            </a>
            <a href="{{ Auth::user() && Auth::user()->role === 'admin' ? route('admin.rating.index') : route('rating.index') }}" class="block px-6 py-3 {{ request()->is('*rating*') ? 'bg-cyan-50/50 text-[#00BCD4] font-bold border-l-4 border-[#00BCD4]' : 'text-slate-650 font-bold hover:bg-slate-50 border-l-4 border-transparent' }}">
                Rating
            </a>
            @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.feedback.index') }}" class="block px-6 py-3 {{ request()->is('*feedback*') ? 'bg-cyan-50/50 text-[#00BCD4] font-bold border-l-4 border-[#00BCD4]' : 'text-slate-650 font-bold hover:bg-slate-50 border-l-4 border-transparent' }}">
                Feedback
            </a>
            @endif
        </div>
 
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-4 border-t border-slate-100 bg-slate-50/50">
            <div class="px-6 flex items-center gap-4 mb-4">
                <div class="w-10 h-10 rounded-full bg-[#00BCD4]/10 border border-[#00BCD4]/20 flex items-center justify-center text-[#00BCD4] font-bold text-sm shadow-inner">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-base text-slate-800 leading-tight">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-slate-500 leading-tight mt-1">{{ Auth::user()->email }}</div>
                </div>
            </div>
 
            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-6 py-3 text-slate-650 font-bold hover:bg-slate-50 hover:text-[#00BCD4] flex items-center gap-3 transition-colors">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Pengaturan Profil
                </a>
 
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block px-6 py-3 text-red-600 font-bold hover:bg-red-50 flex items-center gap-3 transition-colors">
                        <svg class="w-5 h-5 text-red-405" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </a>
                </form>
            </div>
        </div>
    </div>
</nav>
