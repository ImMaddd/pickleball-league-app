<div class="space-y-6">
    <!-- Category Filter Tabs & Search -->
    <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 bg-slate-900/90 border border-slate-800 p-4 sm:p-5 rounded-2xl backdrop-blur-xl">
        <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-thin">
            @foreach($categories as $catKey => $catName)
                <button 
                    wire:click="setCategory('{{ $catKey }}')"
                    type="button"
                    class="whitespace-nowrap px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all {{ $selectedCategory === $catKey ? 'bg-lime-400 text-slate-950 shadow-md shadow-lime-400/20' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700 hover:text-white' }}"
                >
                    {{ $catName }}
                </button>
            @endforeach
        </div>

        <div class="relative w-full md:w-64">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Search player name..." 
                class="w-full pl-9 pr-4 py-2 bg-slate-950 border border-slate-700 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-lime-400"
            >
        </div>
    </div>

    <!-- Leaderboard Standings Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl backdrop-blur-xl">
        @if($standings->isEmpty())
            <div class="py-16 text-center text-slate-500">
                <svg class="w-12 h-12 mx-auto text-slate-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                <p class="text-sm font-semibold text-slate-400">No standings data recorded for this category yet.</p>
                <p class="text-xs text-slate-600 mt-1">Player ranks generate as matches conclude.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-800">
                        <tr>
                            <th class="py-4 px-4 sm:px-6">Rank</th>
                            <th class="py-4 px-4 sm:px-6">Player</th>
                            <th class="py-4 px-4 sm:px-6">Performance Rating</th>
                            <th class="py-4 px-4 sm:px-6">Record (W-L)</th>
                            <th class="py-4 px-4 sm:px-6">Win Rate</th>
                            <th class="py-4 px-4 sm:px-6 text-right">Point Diff</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @foreach($standings as $entry)
                            <tr class="hover:bg-slate-800/30 transition {{ $entry->rank <= 3 ? 'bg-slate-950/40' : '' }}">
                                <td class="py-4 px-4 sm:px-6">
                                    @if($entry->rank === 1)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-400 text-slate-950 font-black text-xs shadow-md shadow-amber-400/30">1</span>
                                    @elseif($entry->rank === 2)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-300 text-slate-950 font-black text-xs shadow">2</span>
                                    @elseif($entry->rank === 3)
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-700 text-white font-black text-xs">3</span>
                                    @else
                                        <span class="text-slate-500 font-bold px-2">#{{ $entry->rank }}</span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-lime-400 to-emerald-500 text-slate-950 font-black flex items-center justify-center text-xs shadow-sm shrink-0">
                                            {{ $entry->user->initials }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-white block">{{ $entry->user->name }}</span>
                                            <span class="text-[11px] text-slate-500 capitalize">{{ $entry->user->role }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 sm:px-6">
                                    <span class="text-sm font-black text-lime-400">{{ number_format($entry->rating, 0) }}</span>
                                    <span class="text-[10px] text-slate-500 block">ELO</span>
                                </td>

                                <td class="py-4 px-4 sm:px-6">
                                    <span class="text-emerald-400 font-bold">{{ $entry->wins }}W</span>
                                    <span class="text-slate-600">-</span>
                                    <span class="text-red-400 font-bold">{{ $entry->losses }}L</span>
                                </td>

                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-white text-xs">{{ $entry->win_ratio }}%</span>
                                        <div class="w-16 bg-slate-800 h-1.5 rounded-full overflow-hidden hidden sm:block">
                                            <div class="bg-lime-400 h-full rounded-full" style="width: {{ $entry->win_ratio }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 sm:px-6 text-right font-mono font-bold">
                                    <span class="{{ $entry->point_differential > 0 ? 'text-emerald-400' : ($entry->point_differential < 0 ? 'text-red-400' : 'text-slate-500') }}">
                                        {{ $entry->point_differential > 0 ? "+{$entry->point_differential}" : $entry->point_differential }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
