<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div>
            <span class="text-xs font-black uppercase tracking-wider text-lime-400 block mb-1">Official League Standings</span>
            <h1 class="text-3xl font-black text-white">Global Player Leaderboards</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">
                Dynamically tracking global rankings, Win/Loss ratios, and point differentials filtered by category.
            </p>
        </div>

        <livewire:leaderboard-table />
    </div>
</x-app-layout>
