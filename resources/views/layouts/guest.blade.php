<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Player & Official Authentication' }} - {{ config('app.name', 'Pickleball League Hub') }}</title>

        <!-- Google Fonts: Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts and Styles via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
        </style>
    </head>
    <body class="bg-slate-950 text-slate-100 min-h-screen antialiased selection:bg-lime-400 selection:text-slate-950 flex flex-col relative overflow-x-hidden">
        <!-- Ambient Glowing Background Accents -->
        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-lime-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/3 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/3 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#1e293b_1px,transparent_1px)] [background-size:24px_24px] opacity-25"></div>
        </div>

        <!-- Top Navigation Header -->
        <header class="relative z-10 border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-xl">
            <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 h-18 flex items-center justify-between py-3.5">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group transition">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-lime-400 via-lime-500 to-emerald-400 flex items-center justify-center text-slate-950 shadow-lg shadow-lime-400/20 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 3a9 9 0 0 0 0 18"/>
                            <circle cx="9" cy="9" r="1" fill="currentColor"/>
                            <circle cx="15" cy="15" r="1" fill="currentColor"/>
                            <circle cx="15" cy="9" r="1" fill="currentColor"/>
                            <circle cx="9" cy="15" r="1" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-black text-lg tracking-tight text-white group-hover:text-lime-400 transition">
                                PICKLE<span class="text-lime-400">LEAGUE</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-lime-400/10 text-lime-400 border border-lime-400/30">
                                Official Arena
                            </span>
                        </div>
                        <p class="text-[10px] text-slate-400">Sanctioned League & Tournament Hub</p>
                    </div>
                </a>

                <!-- Navigation Links -->
                <div class="flex items-center gap-3 text-xs">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900 border border-transparent hover:border-slate-800 transition flex items-center gap-1.5 font-semibold">
                        <svg class="w-4 h-4 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Back to Public Hub</span>
                    </a>
                    <a href="{{ route('leaderboard') }}" class="hidden sm:flex px-3.5 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900 border border-slate-800/60 transition items-center gap-1.5 font-semibold">
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>Rankings & Leaderboard</span>
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Slot -->
        <main class="relative z-10 flex-1 flex items-center justify-center p-4 sm:p-6 lg:p-8">
            {{ $slot }}
        </main>

        <!-- Professional Footer -->
        <footer class="relative z-10 border-t border-slate-800/80 bg-slate-950/80 py-6 text-xs text-slate-500">
            <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-slate-400 font-medium">Sanctioned League System</span>
                    <span>•</span>
                    <span>Developed by <strong class="text-lime-400 font-bold">Alvin B Berdandino</strong></span>
                </div>
                <div class="flex items-center gap-4 text-slate-400">
                    <span>© {{ date('Y') }} Pickleball League Championship. All rights reserved.</span>
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
