<div wire:poll.5s class="space-y-6">
    <!-- Admin Live Feedback Message Banner -->
    @if($adminFeedbackMessage)
        <div class="bg-lime-500/10 border border-lime-500/30 text-lime-300 px-5 py-3 rounded-2xl flex items-center justify-between text-xs animate-fadeIn shadow-lg shadow-lime-500/5">
            <div class="flex items-center gap-2.5">
                <div class="w-5 h-5 rounded-full bg-lime-400 text-slate-950 flex items-center justify-center font-black text-xs shrink-0">
                    ✓
                </div>
                <span class="font-bold">{{ $adminFeedbackMessage }}</span>
            </div>
            <button wire:click="$set('adminFeedbackMessage', '')" type="button" class="text-lime-400 hover:text-white p-1">
                ✕
            </button>
        </div>
    @endif

    <!-- Division Category Tabs & Director Live Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-slate-900/90 border border-slate-800 p-4 rounded-2xl backdrop-blur-xl">
        <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0 scrollbar-thin">
            @foreach($categories as $cat)
                <button 
                    wire:click="setCategory('{{ $cat }}')"
                    type="button"
                    class="whitespace-nowrap px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 {{ $selectedCategory === $cat ? 'bg-lime-400 text-slate-950 shadow-md shadow-lime-400/20 scale-[1.02]' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700 hover:text-white' }}"
                >
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-3 shrink-0 self-end sm:self-center">
            @if(auth()->check() && auth()->user()->isAdmin())
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                    <span>Director Score and Resolve Active</span>
                </span>
            @endif

            <div class="flex items-center gap-2">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-lime-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-lime-500"></span>
                </span>
                <span class="text-xs font-semibold text-slate-400">Live Auto-Sync (5s)</span>
            </div>
        </div>
    </div>

    <!-- Bracket Arena Container (Horizontally Scrollable) -->
    <div class="relative bg-slate-950 border border-slate-800/80 rounded-3xl p-6 sm:p-8 overflow-x-auto shadow-2xl min-h-[520px]">
        @if($rounds->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-16 h-16 rounded-full bg-slate-900 border border-slate-800 flex items-center justify-center text-slate-500 mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-1">No Brackets Generated Yet</h3>
                <p class="text-xs sm:text-sm text-slate-400 max-w-md">
                    Tournament registration for <span class="text-lime-400 font-semibold">{{ $selectedCategory }}</span> is underway. The Tournament Director will trigger bracket generation once seeding is locked.
                </p>
            </div>
        @else
            <!-- Horizontally Structured Rounds Grid -->
            <div class="flex items-stretch gap-12 sm:gap-16 min-w-max pb-6">
                @foreach($rounds as $roundNum => $matches)
                    @php
                        $roundTitle = match($roundNum) {
                            1 => count($rounds) > 2 ? 'Quarterfinals' : (count($rounds) === 2 ? 'Semifinals' : 'Final'),
                            2 => count($rounds) > 2 ? 'Semifinals' : 'Championship Final',
                            3 => 'Championship Final',
                            default => "Round {$roundNum}",
                        };
                    @endphp

                    <!-- Single Round Column -->
                    <div class="w-72 sm:w-84 flex flex-col">
                        <!-- Round Header -->
                        <div class="mb-6 pb-3 border-b border-slate-800 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-lime-400">Round {{ $roundNum }}</span>
                                <h4 class="text-lg font-black text-white">{{ $roundTitle }}</h4>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-900 border border-slate-800 text-slate-400 font-medium">
                                {{ count($matches) }} {{ count($matches) === 1 ? 'Match' : 'Matches' }}
                            </span>
                        </div>

                        <!-- Match Cards List (evenly spaced for bracket tree illusion) -->
                        <div class="flex flex-col justify-around flex-1 gap-8 py-2">
                            @foreach($matches as $match)
                                <div 
                                    class="group relative bg-slate-900/90 border rounded-3xl p-5 transition-all duration-200 shadow-xl {{ $match->status === 'completed' ? 'border-slate-800 hover:border-lime-500/50' : ($match->status === 'disputed' ? 'border-red-500/60 shadow-red-500/10' : ($match->status === 'in_progress' ? 'border-amber-500/50 shadow-amber-500/5' : 'border-slate-800/80 hover:border-slate-700')) }}"
                                >
                                    <!-- Match Meta Bar -->
                                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3 pb-2 border-b border-slate-800/60">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-slate-300">#{{ $match->match_number }}</span>
                                            @if($match->court_number)
                                                <span class="text-slate-400">• {{ $match->court_number }}</span>
                                            @endif
                                        </div>

                                        <!-- Status Badge -->
                                        @if($match->status === 'completed')
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Final</span>
                                        @elseif($match->status === 'in_progress')
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 animate-pulse">Live</span>
                                        @elseif($match->status === 'disputed')
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-red-500/20 text-red-400 border border-red-500/40 animate-pulse">⚠️ Disputed</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-800 text-slate-400">Scheduled</span>
                                        @endif
                                    </div>

                                    <!-- Team 1 Row -->
                                    @php
                                        $team1Won = $match->winner_id && $match->winner_id === $match->team1_id;
                                        $team2Won = $match->winner_id && $match->winner_id === $match->team2_id;
                                    @endphp
                                    <div class="flex items-center justify-between p-2.5 rounded-xl transition {{ $team1Won ? 'bg-lime-500/10 text-lime-400 font-bold' : ($match->team1_id ? 'text-white' : 'text-slate-500') }}">
                                        <div class="flex items-center gap-2.5 truncate pr-2">
                                            @if($match->team1 && $match->team1->seed)
                                                <span class="text-xs w-5 h-5 rounded bg-slate-800 text-slate-400 flex items-center justify-center font-mono font-bold">{{ $match->team1->seed }}</span>
                                            @endif
                                            <span class="text-sm truncate">{{ $match->team1 ? $match->team1->team_name : 'TBD' }}</span>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0 font-mono text-sm">
                                            @if($match->status === 'completed' && !empty($match->set_scores))
                                                @foreach($match->set_scores as $set)
                                                    <span class="px-2 py-0.5 rounded {{ ($set['team1'] ?? 0) > ($set['team2'] ?? 0) ? 'bg-lime-400/20 text-lime-300 font-bold' : 'text-slate-500' }}">
                                                        {{ $set['team1'] ?? 0 }}
                                                    </span>
                                                @endforeach
                                            @elseif($team1Won)
                                                <span class="text-lime-400 text-sm font-bold">W</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Divider vs -->
                                    <div class="h-px bg-slate-800/80 my-1 mx-2"></div>

                                    <!-- Team 2 Row -->
                                    <div class="flex items-center justify-between p-2.5 rounded-xl transition {{ $team2Won ? 'bg-lime-500/10 text-lime-400 font-bold' : ($match->team2_id ? 'text-white' : 'text-slate-500') }}">
                                        <div class="flex items-center gap-2.5 truncate pr-2">
                                            @if($match->team2 && $match->team2->seed)
                                                <span class="text-xs w-5 h-5 rounded bg-slate-800 text-slate-400 flex items-center justify-center font-mono font-bold">{{ $match->team2->seed }}</span>
                                            @endif
                                            <span class="text-sm truncate">{{ $match->team2 ? $match->team2->team_name : 'TBD' }}</span>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0 font-mono text-sm">
                                            @if($match->status === 'completed' && !empty($match->set_scores))
                                                @foreach($match->set_scores as $set)
                                                    <span class="px-2 py-0.5 rounded {{ ($set['team2'] ?? 0) > ($set['team1'] ?? 0) ? 'bg-lime-400/20 text-lime-300 font-bold' : 'text-slate-500' }}">
                                                        {{ $set['team2'] ?? 0 }}
                                                    </span>
                                                @endforeach
                                            @elseif($team2Won)
                                                <span class="text-lime-400 text-sm font-bold">W</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Action Bar: View Details & Admin Input Score / Resolve -->
                                    <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between gap-2">
                                        <button 
                                            type="button" 
                                            wire:click="viewMatch({{ $match->id }})" 
                                            class="text-xs font-semibold text-slate-400 hover:text-white transition flex items-center gap-1 group/btn"
                                        >
                                            <span>View Details</span>
                                            <svg class="w-4 h-4 text-lime-400 group-hover/btn:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                        </button>

                                        @if(auth()->check() && auth()->user()->isAdmin())
                                            @if($match->team1_id && $match->team2_id)
                                                <button 
                                                    type="button" 
                                                    wire:click="openScoreModal({{ $match->id }})" 
                                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-sm {{ $match->status === 'disputed' ? 'bg-red-500 hover:bg-red-400 text-slate-950 font-black animate-pulse' : ($match->status === 'completed' ? 'bg-slate-800 hover:bg-slate-700 text-lime-400 border border-slate-700' : 'bg-lime-400 hover:bg-lime-300 text-slate-950 shadow-lime-400/20 font-extrabold') }}"
                                                >
                                                    @if($match->status === 'disputed')
                                                        <svg class="w-3.5 h-3.5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                        <span>Resolve Dispute</span>
                                                    @elseif($match->status === 'completed')
                                                        <svg class="w-3.5 h-3.5 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        <span>Score / Resolve</span>
                                                    @else
                                                        <svg class="w-3.5 h-3.5 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                                        <span>Input Score / Resolve</span>
                                                    @endif
                                                </button>
                                            @else
                                                <span class="text-[10px] text-slate-600 font-mono italic">Awaiting Round</span>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Match Details Modal -->
    @if($activeModalMatch)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button wire:click="closeModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-bold text-lime-400 uppercase tracking-wider block">Match #{{ $activeModalMatch->match_number }} • {{ $activeModalMatch->round_name }}</span>
                        @if($activeModalMatch->status === 'completed')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Final Score</span>
                        @elseif($activeModalMatch->status === 'disputed')
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-red-500/20 text-red-400 border border-red-500/30 animate-pulse">⚠️ Disputed</span>
                        @endif
                    </div>
                    <h3 class="text-xl font-black text-white">{{ $activeModalMatch->category }}</h3>
                    <p class="text-xs text-slate-400 mt-1">{{ $activeModalMatch->court_number ?? 'Court TBD' }} • {{ $activeModalMatch->scheduled_time ? $activeModalMatch->scheduled_time->format('M d, g:i A') : 'Time TBD' }}</p>
                </div>

                <!-- Match Teams Comparison Card -->
                <div class="bg-slate-950/80 border border-slate-800 rounded-2xl p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Team 1</span>
                            <h4 class="text-base font-bold text-white">{{ $activeModalMatch->team1 ? $activeModalMatch->team1->team_name : 'TBD' }}</h4>
                            @if($activeModalMatch->team1)
                                <span class="text-xs text-lime-400 font-medium">Rating: {{ number_format($activeModalMatch->team1->average_rating, 0) }}</span>
                            @endif
                        </div>
                        @if($activeModalMatch->winner_id === $activeModalMatch->team1_id)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-lime-400/20 text-lime-400 border border-lime-400/30">Winner</span>
                        @endif
                    </div>

                    <div class="h-px bg-slate-800"></div>

                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Team 2</span>
                            <h4 class="text-base font-bold text-white">{{ $activeModalMatch->team2 ? $activeModalMatch->team2->team_name : 'TBD' }}</h4>
                            @if($activeModalMatch->team2)
                                <span class="text-xs text-lime-400 font-medium">Rating: {{ number_format($activeModalMatch->team2->average_rating, 0) }}</span>
                            @endif
                        </div>
                        @if($activeModalMatch->winner_id === $activeModalMatch->team2_id)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-lime-400/20 text-lime-400 border border-lime-400/30">Winner</span>
                        @endif
                    </div>
                </div>

                <!-- Set Scores Breakdown -->
                <div class="mt-6">
                    <h5 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Set By Set Breakdown</h5>
                    @if(!empty($activeModalMatch->set_scores))
                        <div class="grid grid-cols-3 gap-3 text-center">
                            @foreach($activeModalMatch->set_scores as $idx => $set)
                                <div class="bg-slate-950 p-3 rounded-xl border border-slate-800">
                                    <span class="text-[10px] text-slate-500 font-bold block mb-1">Set {{ $idx + 1 }}</span>
                                    <span class="text-base font-mono font-extrabold text-white">
                                        <span class="{{ ($set['team1'] ?? 0) > ($set['team2'] ?? 0) ? 'text-lime-400' : '' }}">{{ $set['team1'] ?? 0 }}</span>
                                        <span class="text-slate-600">-</span>
                                        <span class="{{ ($set['team2'] ?? 0) > ($set['team1'] ?? 0) ? 'text-lime-400' : '' }}">{{ $set['team2'] ?? 0 }}</span>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-500 italic bg-slate-950/60 p-4 rounded-xl border border-slate-800/80">No official set scores entered yet for this match.</p>
                    @endif
                </div>

                <!-- Modal Actions (Close + Admin Quick Score Button) -->
                <div class="mt-8 flex items-center gap-3">
                    <button wire:click="closeModal" type="button" class="flex-1 py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl text-xs sm:text-sm transition">
                        Close
                    </button>

                    @if(auth()->check() && auth()->user()->isAdmin() && $activeModalMatch->team1_id && $activeModalMatch->team2_id)
                        <button 
                            wire:click="openScoreModal({{ $activeModalMatch->id }})" 
                            type="button" 
                            class="flex-1 py-2.5 px-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs sm:text-sm transition shadow-lg shadow-lime-400/20 flex items-center justify-center gap-1.5"
                        >
                            <svg class="w-4 h-4 text-slate-950" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                            <span>Input Score / Resolve</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Admin Score Entry & Dispute Resolution Modal -->
    @if($showScoreModal && $editingMatch)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md animate-fadeIn overflow-y-auto">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-xl rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button wire:click="closeScoreModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <!-- Modal Header -->
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-lime-400/10 text-lime-400 border border-lime-400/30">
                            Tournament Director Official Score Console
                        </span>
                        <span class="text-xs text-slate-400 font-mono">Match #{{ $editingMatch->match_number }}</span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black text-white">Input Match Score & Resolve</h3>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $editingMatch->round_name }} • <span class="text-white font-bold">{{ $editingMatch->category }}</span>
                    </p>
                </div>

                <div class="space-y-5 text-xs max-h-[70vh] overflow-y-auto pr-1 scrollbar-thin">
                    <!-- Teams Matchup Card -->
                    <div class="p-4 rounded-2xl bg-slate-950 border border-slate-800 grid grid-cols-2 gap-4 text-center">
                        <div class="p-2 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-500 block">Team 1</span>
                            <strong class="text-sm font-black text-white block mt-0.5">{{ $editingMatch->team1->team_name }}</strong>
                            <span class="text-[11px] text-lime-400 font-mono font-medium">Rating: {{ number_format($editingMatch->team1->average_rating, 0) }}</span>
                        </div>
                        <div class="p-2 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="text-[10px] uppercase font-bold text-slate-500 block">Team 2</span>
                            <strong class="text-sm font-black text-white block mt-0.5">{{ $editingMatch->team2->team_name }}</strong>
                            <span class="text-[11px] text-lime-400 font-mono font-medium">Rating: {{ number_format($editingMatch->team2->average_rating, 0) }}</span>
                        </div>
                    </div>

                    <!-- Court & Status Settings Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Court Assignment</label>
                            <input 
                                type="text" 
                                wire:model="courtNumber" 
                                placeholder="e.g. Court 1, Center Court" 
                                class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Match Official Status</label>
                            <select wire:model="matchStatus" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                                <option value="completed">Completed (Final Result)</option>
                                <option value="in_progress">In Progress (Live Court)</option>
                                <option value="disputed">Disputed / Flagged</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dispute Resolution Quick Action Box (if disputed) -->
                    @if($editingMatch->status === 'disputed' || $matchStatus === 'disputed')
                        <div class="p-4 rounded-2xl bg-red-500/10 border border-red-500/30 space-y-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-400 animate-ping"></span>
                                <strong class="text-xs font-black text-red-300 uppercase tracking-wider">Dispute Resolution Console</strong>
                            </div>
                            <p class="text-[11px] text-slate-300 leading-relaxed">
                                A dispute has been lodged regarding this match. As Tournament Director, you can formally rule and award the match immediately:
                            </p>
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button 
                                    type="button" 
                                    wire:click="resolveDispute({{ $editingMatch->id }}, {{ $editingMatch->team1_id }})" 
                                    class="p-2.5 rounded-xl bg-slate-900 hover:bg-emerald-500/20 border border-slate-700 hover:border-emerald-500/40 text-emerald-300 font-bold text-[11px] transition text-center"
                                >
                                    Award Win to {{ $editingMatch->team1->team_name }}
                                </button>
                                <button 
                                    type="button" 
                                    wire:click="resolveDispute({{ $editingMatch->id }}, {{ $editingMatch->team2_id }})" 
                                    class="p-2.5 rounded-xl bg-slate-900 hover:bg-emerald-500/20 border border-slate-700 hover:border-emerald-500/40 text-emerald-300 font-bold text-[11px] transition text-center"
                                >
                                    Award Win to {{ $editingMatch->team2->team_name }}
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Best of 3 Sets Score Inputs -->
                    <div class="p-4 rounded-2xl bg-slate-950/90 border border-slate-800 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block font-black text-white text-xs uppercase tracking-wider">
                                Set Scores (Best of 3 Format)
                            </label>
                            <span class="text-[11px] text-slate-500 font-mono">11 Points (Win by 2)</span>
                        </div>

                        <!-- Set 1 -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="w-14 text-xs font-bold text-slate-400">Set 1:</span>
                            <div class="flex-1 flex items-center gap-2">
                                <input 
                                    type="number" 
                                    wire:model="team1Set1" 
                                    min="0" 
                                    max="50" 
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                                <span class="text-slate-600 font-bold">-</span>
                                <input 
                                    type="number" 
                                    wire:model="team2Set1" 
                                    min="0" 
                                    max="50" 
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                            </div>
                        </div>

                        <!-- Set 2 -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="w-14 text-xs font-bold text-slate-400">Set 2:</span>
                            <div class="flex-1 flex items-center gap-2">
                                <input 
                                    type="number" 
                                    wire:model="team1Set2" 
                                    min="0" 
                                    max="50" 
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                                <span class="text-slate-600 font-bold">-</span>
                                <input 
                                    type="number" 
                                    wire:model="team2Set2" 
                                    min="0" 
                                    max="50" 
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                            </div>
                        </div>

                        <!-- Set 3 (Tiebreaker) -->
                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-900 border border-slate-800">
                            <span class="w-14 text-xs font-bold text-slate-400">Set 3:</span>
                            <div class="flex-1 flex items-center gap-2">
                                <input 
                                    type="number" 
                                    wire:model="team1Set3" 
                                    min="0" 
                                    max="50" 
                                    placeholder="0"
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                                <span class="text-slate-600 font-bold">-</span>
                                <input 
                                    type="number" 
                                    wire:model="team2Set3" 
                                    min="0" 
                                    max="50" 
                                    placeholder="0"
                                    class="w-full text-center py-2 bg-slate-950 border border-slate-700 rounded-lg text-white font-mono text-sm font-bold focus:border-lime-400 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Winner Override Selector -->
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">
                            Winner Determination (Default: Auto-Calculate)
                        </label>
                        <select wire:model="overrideWinnerId" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                            <option value="">Auto-Calculate based on Sets Won</option>
                            <option value="{{ $editingMatch->team1_id }}">{{ $editingMatch->team1->team_name }} (Force Winner)</option>
                            <option value="{{ $editingMatch->team2_id }}">{{ $editingMatch->team2->team_name }} (Force Winner)</option>
                        </select>
                        <p class="text-[10px] text-slate-500 mt-1">Leave on Auto-Calculate for standard matches; use Force Winner for forfeits or manual rulings.</p>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                    <button wire:click="closeScoreModal" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition">
                        Cancel
                    </button>
                    <button 
                        wire:click="saveMatchScore" 
                        type="button" 
                        class="px-6 py-2.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-xl text-xs transition shadow-lg shadow-lime-400/20 flex items-center gap-2"
                    >
                        <span wire:loading.remove wire:target="saveMatchScore">Save Score & Advance Bracket</span>
                        <span wire:loading wire:target="saveMatchScore">Advancing Progression...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
