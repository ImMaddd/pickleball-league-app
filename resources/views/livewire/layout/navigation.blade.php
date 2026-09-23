<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-slate-900/90 border-b border-slate-800 backdrop-blur-xl sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group" wire:navigate>
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-lime-400 to-emerald-500 flex items-center justify-center font-black text-slate-950 text-base shadow-lg shadow-lime-400/20 group-hover:scale-105 transition">
                            PB
                        </div>
                        <div class="leading-none">
                            <span class="text-base font-black tracking-tight text-white block">PICKLE<span class="text-lime-400">LEAGUE</span></span>
                            <span class="text-[10px] tracking-widest text-slate-400 font-bold uppercase">Tournaments</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center px-1 pt-1 text-xs sm:text-sm font-bold transition {{ request()->routeIs('home') ? 'text-lime-400 border-b-2 border-lime-400' : 'text-slate-300 hover:text-white' }}" wire:navigate>
                        Tournaments
                    </a>
                    <a href="{{ route('leaderboard') }}" class="inline-flex items-center px-1 pt-1 text-xs sm:text-sm font-bold transition {{ request()->routeIs('leaderboard') ? 'text-lime-400 border-b-2 border-lime-400' : 'text-slate-300 hover:text-white' }}" wire:navigate>
                        Leaderboard
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 text-xs sm:text-sm font-bold transition {{ request()->routeIs('dashboard') ? 'text-lime-400 border-b-2 border-lime-400' : 'text-slate-300 hover:text-white' }}" wire:navigate>
                            Dashboard
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-1 px-3 py-1 bg-lime-400/10 text-lime-400 border border-lime-400/20 rounded-lg text-xs font-extrabold hover:bg-lime-400 hover:text-slate-950 transition" wire:navigate>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /></svg>
                                <span>Director Panel</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings / User Area -->
            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-950 text-xs font-bold text-slate-200 hover:border-slate-600 transition">
                                <span class="w-6 h-6 rounded-full bg-lime-400 text-slate-950 text-[10px] flex items-center justify-center font-black">
                                    {{ auth()->user()->initials }}
                                </span>
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('dashboard')" wire:navigate class="text-xs">
                                Player Dashboard
                            </x-dropdown-link>
                            @if(auth()->user()->isAdmin())
                                <x-dropdown-link :href="route('admin.index')" wire:navigate class="text-xs font-bold text-lime-400">
                                    Director Console
                                </x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('profile')" wire:navigate class="text-xs">
                                Profile Settings
                            </x-dropdown-link>

                            <button wire:click="logout" class="w-full text-start px-4 py-2 text-xs text-red-400 hover:bg-slate-800 transition">
                                Log Out
                            </button>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-bold text-slate-300 hover:text-white transition" wire:navigate>
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-lime-400 hover:bg-lime-300 text-slate-950 font-extrabold text-xs rounded-xl shadow-md shadow-lime-400/20 transition" wire:navigate>
                        Get Started
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-950 border-b border-slate-800 px-4 pt-2 pb-4 space-y-2">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-white hover:bg-slate-900" wire:navigate>
            Tournaments
        </a>
        <a href="{{ route('leaderboard') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-white hover:bg-slate-900" wire:navigate>
            Leaderboard
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-white hover:bg-slate-900" wire:navigate>
                Dashboard
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.index') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-lime-400 bg-lime-500/10" wire:navigate>
                    Director Panel
                </a>
            @endif
            <button wire:click="logout" class="w-full text-left px-3 py-2 rounded-lg text-sm font-bold text-red-400 hover:bg-slate-900">
                Log Out
            </button>
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-white" wire:navigate>
                Sign In
            </a>
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-bold text-lime-400" wire:navigate>
                Create Player Account
            </a>
        @endauth
    </div>
</nav>
