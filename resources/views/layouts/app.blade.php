<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'Pickleball League Hub') }}</title>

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
    <body class="bg-slate-950 text-slate-100 min-h-screen antialiased selection:bg-lime-400 selection:text-slate-950 flex flex-col">
        <livewire:layout.navigation />

        <!-- Page Heading (if provided) -->
        @if (isset($header))
            <header class="bg-slate-900/50 border-b border-slate-800 backdrop-blur-md">
                <div class="w-full py-6 px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Main Page Slot -->
        <main class="flex-1">
            {{ $slot }}
        </main>

        <!-- Global Footer -->
        <footer class="bg-slate-950 border-t border-slate-800/80 py-10 mt-20 text-xs text-slate-500">
            <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row items-center gap-2 text-center sm:text-left">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg bg-lime-400 text-slate-950 font-black text-xs flex items-center justify-center">PB</div>
                        <span class="font-bold text-slate-300">Pickleball League Platform</span>
                    </div>
                    <span class="hidden sm:inline text-slate-700">•</span>
                    <span class="text-slate-400 font-medium">Developed by <strong class="text-lime-400 font-bold">Alvin B Berdandino</strong></span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="hover:text-lime-400 transition">Tournament Hub</a>
                    <a href="{{ route('leaderboard') }}" class="hover:text-lime-400 transition">Rankings</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-lime-400 transition">Dashboard</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="text-lime-400 font-bold hover:underline">Director Admin</a>
                        @endif
                    @endauth
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
