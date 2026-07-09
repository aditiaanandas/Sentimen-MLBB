<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Analisis Sentimen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 35vh;
            min-height: 200px;
            max-height: 350px;
        }
        .parallax > use {
            animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
        }
        .parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; }
        .parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; }
        .parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; }
        .parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; }
        @keyframes move-forever {
            0% { transform: translate3d(-90px,0,0); }
            100% { transform: translate3d(85px,0,0); }
        }
    </style>
</head>
<body class="bg-[#F9FAFB] antialiased text-slate-800">

<div class="min-h-screen flex">
    
    <!-- Left Section - Blue Background -->
    <div class="hidden lg:flex lg:w-1/2 bg-[#00BCD4] flex-col justify-between p-12 text-white relative overflow-hidden">
        <!-- Background Glow -->
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-[#26C6DA] to-[#00ACC1] opacity-90 z-0"></div>
        
        <!-- Animated Waves -->
        <svg class="waves z-0" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.1)" />
                <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.15)" />
                <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.2)" />
                <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(255,255,255,0.3)" />
            </g>
        </svg>
        
        <div class="relative z-10 flex flex-col items-center justify-center flex-1 w-full max-w-md mx-auto text-center">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 mb-6">

                <span class="font-extrabold tracking-wide text-lg">Sentimen <span style="color: white;">MLBB</span></span>
            </div>
            
            <h1 class="text-3xl font-extrabold mb-6 leading-tight drop-shadow-md">
                Analisis Sentimen Mobile Legends.
            </h1>
            
            <p class="text-cyan-100 text-[15px] mb-10 leading-relaxed max-w-sm">
                Random Forest & KNN
            </p>
        </div>
       
    </div>

    <!-- Right Section - Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-white">
        <div class="w-full max-w-[400px]">
            
            <!-- Header Logo -->
            <div class="mb-8 flex justify-center w-full">
                <img src="{{ asset('images/BIRU.png') }}" alt="Logo" class="h-24 w-auto object-contain drop-shadow-sm hover:scale-105 transition-transform">
            </div>
            
            <!-- Tabs -->
            <div class="flex p-1 bg-[#F1F5F9] rounded-lg mb-8 shadow-inner">
                <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-md text-slate-500 hover:text-slate-700 font-semibold text-sm transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-md bg-white text-[#00BCD4] font-bold shadow-sm text-sm border border-slate-200/50">
                    Daftar
                </a>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                        class="block w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#00BCD4]/50 focus:border-[#00BCD4] outline-none transition-all shadow-sm bg-white text-sm" 
                        placeholder="nama">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                        class="block w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#00BCD4]/50 focus:border-[#00BCD4] outline-none transition-all shadow-sm bg-white text-sm" 
                        placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password" 
                            class="block w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#00BCD4]/50 focus:border-[#00BCD4] outline-none transition-all shadow-sm bg-white text-sm pr-10" 
                            placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                            <!-- Eye icon -->
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                            class="block w-full px-4 py-3 rounded-lg border border-slate-200 focus:ring-2 focus:ring-[#00BCD4]/50 focus:border-[#00BCD4] outline-none transition-all shadow-sm bg-white text-sm pr-10" 
                            placeholder="••••••••">
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                            <!-- Eye icon -->
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 rounded-lg shadow-md text-sm font-bold text-white bg-[#00BCD4] hover:bg-[#00ACC1] focus:outline-none focus:ring-4 focus:ring-[#00BCD4]/30 transition-all hover:-translate-y-0.5 active:translate-y-0">
                        Buat Akun
                    </button>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-sm text-slate-500">Sudah punya akun? 
                        <a href="{{ route('login') }}" class="font-bold text-[#00BCD4] hover:text-[#0097A7] transition-colors">Masuk sekarang</a>
                    </p>
                </div>
            </form>
            
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }
</script>

</body>
</html>
