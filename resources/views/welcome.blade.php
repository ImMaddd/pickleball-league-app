<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pickleball League Championship - Premier Tournament Arena</title>

        <!-- Google Fonts: Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Styles & Scripts via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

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

        <!-- Top Navigation -->
        <nav class="relative z-10 border-b border-slate-800/80 bg-slate-950/70 backdrop-blur-xl">
            <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 h-20 flex items-center justify-between">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group transition">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-lime-400 via-lime-500 to-emerald-400 flex items-center justify-center text-slate-950 shadow-lg shadow-lime-400/20 group-hover:scale-105 transition-transform">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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
                            <span class="font-black text-xl tracking-tight text-white group-hover:text-lime-400 transition">
                                PICKLE<span class="text-lime-400">LEAGUE</span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-lime-400/10 text-lime-400 border border-lime-400/30">
                                National Arena
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400">Sanctioned League & Championship Tour</p>
                    </div>
                </a>

                <!-- Navigation Links & Auth -->
                <div class="flex items-center gap-4 text-xs font-bold">
                    <a href="{{ route('home') }}" class="hidden md:inline-flex px-3.5 py-2 text-slate-300 hover:text-white transition">
                        Tournaments
                    </a>
                    <a href="{{ route('leaderboard') }}" class="hidden md:inline-flex px-3.5 py-2 text-slate-300 hover:text-white transition">
                        Rankings & Standings
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-white hover:border-slate-500 transition">
                            Player Dashboard
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="px-4 py-2.5 rounded-xl bg-lime-400 text-slate-950 font-black hover:bg-lime-300 transition shadow-md shadow-lime-400/20">
                                Director Console
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl text-slate-300 hover:text-white hover:bg-slate-900 transition">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-lime-400 text-slate-950 font-black hover:bg-lime-300 transition shadow-lg shadow-lime-400/20">
                            Join League
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Main Hero Section -->
        <main class="relative z-10 flex-1 flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
            <div class="max-w-4xl mx-auto space-y-8">
                <!-- Sanctioned Pill -->
                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-slate-900/90 border border-slate-700 text-xs text-slate-300 backdrop-blur-xl shadow-xl">
                    <span class="w-2.5 h-2.5 rounded-full bg-lime-400 animate-ping"></span>
                    <span class="font-bold text-lime-400 uppercase tracking-wider text-[11px]">Official Sanctioned Circuit</span>
                    <span class="text-slate-600">•</span>
                    <span>Season 2026 Invitational Open</span>
                </div>

                <!-- Headline -->
                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.1]">
                        The Premier League & <br class="hidden sm:inline">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-lime-400 via-emerald-400 to-cyan-400">
                            Championship Arena
                        </span>
                    </h1>
                    <p class="max-w-2xl mx-auto text-base sm:text-lg text-slate-400 leading-relaxed font-normal">
                        Experience professional tournament brackets, instant QR registration check-ins, automated seed progression, and official certified player performance ratings.
                    </p>
                </div>

                <!-- Primary Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    <a href="{{ route('home') }}" class="w-full sm:w-auto px-8 py-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-2xl transition shadow-xl shadow-lime-400/25 text-sm flex items-center justify-center gap-2 group">
                        <span>Enter Tournament Arena</span>
                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a href="{{ route('leaderboard') }}" class="w-full sm:w-auto px-8 py-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-2xl transition border border-slate-700 text-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                        <span>View League Standings</span>
                    </a>
                </div>

                <!-- Feature Pillars Grid -->
                <div class="pt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-left">
                    <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 backdrop-blur-xl hover:border-slate-700 transition space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-lime-400/10 text-lime-400 flex items-center justify-center font-black">
                            🏆
                        </div>
                        <h3 class="text-sm font-bold text-white">Automated Brackets</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Single & double elimination brackets with live court assignments and scoreboards.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 backdrop-blur-xl hover:border-slate-700 transition space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-emerald-400/10 text-emerald-400 flex items-center justify-center font-black">
                            ⚡
                        </div>
                        <h3 class="text-sm font-bold text-white">Performance Ratings</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Certified Elo calculation algorithm updating skill metrics match-by-match.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 backdrop-blur-xl hover:border-slate-700 transition space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-cyan-400/10 text-cyan-400 flex items-center justify-center font-black">
                            💳
                        </div>
                        <h3 class="text-sm font-bold text-white">QR Code Payments</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Scan GCash & Maya QR codes with instant receipt verification and roster check-in.
                        </p>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 backdrop-blur-xl hover:border-slate-700 transition space-y-2">
                        <div class="w-9 h-9 rounded-xl bg-amber-400/10 text-amber-400 flex items-center justify-center font-black">
                            👥
                        </div>
                        <h3 class="text-sm font-bold text-white">Doubles Partnerships</h3>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Invite teammates directly by email for Men's, Women's, and Mixed doubles events.
                        </p>
                    </div>
                </div>

                <!-- League Statistics Highlights -->
                <div class="p-6 rounded-3xl bg-slate-900/50 border border-slate-800/80 backdrop-blur-xl grid grid-cols-2 sm:grid-cols-4 gap-6 text-center">
                    <div>
                        <span class="text-xs text-slate-400 uppercase font-semibold block">Sanctioned Divs</span>
                        <span class="text-2xl font-black text-white font-mono mt-1 block">5 Categories</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 uppercase font-semibold block">Rating Baseline</span>
                        <span class="text-2xl font-black text-lime-400 font-mono mt-1 block">1200 Elo</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 uppercase font-semibold block">Seeding System</span>
                        <span class="text-2xl font-black text-white font-mono mt-1 block">Fair Play</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 uppercase font-semibold block">Live Polling</span>
                        <span class="text-2xl font-black text-white font-mono mt-1 block">Instant</span>
                    </div>
                </div>
            </div>
        </main>

        <!-- Professional Footer -->
        <footer class="relative z-10 border-t border-slate-800/80 bg-slate-950/90 py-10 text-xs text-slate-500">
            <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 flex flex-col sm:flex-row items-center justify-between gap-6">
                <!-- Branding & Author Attribution -->
                <div class="flex flex-col sm:flex-row items-center gap-2 text-center sm:text-left">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg bg-lime-400 text-slate-950 font-black text-xs flex items-center justify-center">
                            PB
                        </div>
                        <span class="font-bold text-slate-300">Pickleball League Championship</span>
                    </div>
                    <span class="hidden sm:inline text-slate-700">•</span>
                    <span class="text-slate-400 font-medium">
                        Designed & Developed by <strong class="text-lime-400 font-bold">Alvin B Berdandino</strong>
                    </span>
                </div>

                <!-- Footer Quick Links -->
                <div class="flex items-center gap-6 text-slate-400">
                    <a href="{{ route('home') }}" class="hover:text-lime-400 transition">Tournament Hub</a>
                    <a href="{{ route('leaderboard') }}" class="hover:text-lime-400 transition">Leaderboard</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-lime-400 transition">Dashboard</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="text-lime-400 font-bold hover:underline">Director Admin</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="hover:text-white transition">Sign In</a>
                        <a href="{{ route('register') }}" class="text-lime-400 font-bold hover:underline">Register</a>
                    @endauth
                </div>
            </div>
        </footer>

    </body>
</html>
