<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-lime-400 transition mb-3">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                <span>Back to Tournaments</span>
            </a>
            <h1 class="text-3xl font-black text-white">Tournament Registration Engine</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">
                Select your category and register as a single player or invite your doubles partner.
            </p>
        </div>

        <!-- Multi-Step Livewire Registration Wizard -->
        <livewire:tournament-registration-wizard :tournament="$tournament" />
    </div>
</x-app-layout>
