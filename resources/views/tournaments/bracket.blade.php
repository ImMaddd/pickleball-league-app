<x-app-layout>
    <div class="w-full mx-auto px-4 sm:px-6 xl:px-12 2xl:px-20 py-10 space-y-8">
        <!-- Tournament Header & Back Button -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-lime-400 transition mb-3">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    <span>Back to Tournaments</span>
                </a>
                <div class="flex items-center gap-3">
                    <h1 class="text-3xl font-black text-white">{{ $tournament->name }}</h1>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $tournament->status_badge_color }}">
                        {{ $tournament->status_label }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    {{ $tournament->location ?: 'Center Courts' }} • {{ $tournament->start_date->format('M d') }} - {{ $tournament->end_date->format('M d, Y') }}
                </p>
            </div>

            @if($tournament->isRegistrationOpen())
                <a href="{{ route('tournaments.register', $tournament) }}" class="px-6 py-3 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs sm:text-sm transition shadow-lg shadow-lime-400/20">
                    Register for Division
                </a>
            @endif
        </div>

        <!-- Interactive Bracket Livewire Component -->
        <livewire:interactive-bracket :tournament="$tournament" />
    </div>
</x-app-layout>
