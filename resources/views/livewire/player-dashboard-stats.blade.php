<div class="space-y-8">
    <!-- Flash message -->
    @if($flashMessage)
        <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-2xl text-emerald-300 text-sm flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <span>{{ $flashMessage }}</span>
            </div>
            <button wire:click="$set('flashMessage', '')" class="text-slate-400 hover:text-white">&times;</button>
        </div>
    @endif

    <!-- Pending Partner Invites Alert Banner -->
    @if($pendingInvites->isNotEmpty())
        <div class="bg-gradient-to-r from-purple-900/40 via-purple-950/60 to-slate-900 border border-purple-500/30 rounded-3xl p-6 shadow-2xl relative overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/30 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-400">Action Required</span>
                        <h3 class="text-lg font-black text-white mt-0.5">Pending Doubles Partner Invitations ({{ $pendingInvites->count() }})</h3>
                        <p class="text-xs text-slate-300 mt-1">Accept invitations to finalize team registration before bracket generation closes.</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 space-y-3">
                @foreach($pendingInvites as $invite)
                    <div class="bg-slate-950/60 border border-purple-500/20 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-white">{{ $invite->player1->name }}</span>
                                <span class="text-xs px-2 py-0.5 rounded bg-purple-500/20 text-purple-300 font-semibold">{{ $invite->category }}</span>
                            </div>
                            <p class="text-xs text-slate-400 mt-1">Tournament: <strong class="text-slate-200">{{ $invite->tournament->name }}</strong></p>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button 
                                wire:click="acceptPartnerInvite({{ $invite->id }})" 
                                type="button"
                                class="flex-1 sm:flex-initial px-5 py-2 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs transition shadow-md shadow-lime-400/20"
                            >
                                Accept Partner Invite
                            </button>
                            <button 
                                wire:click="declinePartnerInvite({{ $invite->id }})" 
                                type="button"
                                class="flex-1 sm:flex-initial px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition"
                            >
                                Decline
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Player KPI Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Performance Rating -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 relative overflow-hidden backdrop-blur-xl">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Performance Rating</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-lime-500/20 text-lime-400 border border-lime-500/30">DUPR / ELO</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-white">{{ number_format($user->performance_rating, 0) }}</span>
                <span class="text-xs text-lime-400 font-bold">pts</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">Dynamic Elo updated automatically per match.</p>
        </div>

        <!-- Card 2: Win Rate -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 relative overflow-hidden backdrop-blur-xl">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Historical Win Rate</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">Overall</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-3xl font-black text-white">{{ $user->win_rate }}%</span>
            </div>
            <div class="w-full bg-slate-800 h-2 rounded-full mt-3 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-lime-400 h-full rounded-full transition-all duration-500" style="width: {{ $user->win_rate }}%;"></div>
            </div>
        </div>

        <!-- Card 3: Matches Won / Lost -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 relative overflow-hidden backdrop-blur-xl">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Match Record</span>
                <span class="text-xs text-slate-500">W / L</span>
            </div>
            <div class="flex items-baseline gap-3">
                <span class="text-3xl font-black text-emerald-400">{{ $user->total_wins }}W</span>
                <span class="text-2xl font-bold text-slate-600">-</span>
                <span class="text-3xl font-black text-red-400">{{ $user->total_losses }}L</span>
            </div>
            <p class="text-xs text-slate-500 mt-2">Total Matches: {{ $user->total_wins + $user->total_losses }}</p>
        </div>

        <!-- Card 4: Player Role & Quick Action -->
        <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 flex flex-col justify-between backdrop-blur-xl">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Player Profile</span>
                <h4 class="text-base font-bold text-white">{{ $user->name }}</h4>
                <span class="text-xs text-lime-400 font-semibold uppercase tracking-wider">{{ $user->role }}</span>
            </div>
            <a href="{{ route('home') }}" class="mt-4 inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl transition">
                <span>Browse Tournaments</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
    </div>

    <!-- My Registered Tournaments Panel -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400"></span>
                <h3 class="text-base sm:text-lg font-black text-white">My Registered Tournaments</h3>
            </div>
            <span class="text-xs text-slate-400">{{ $myTournaments->count() }} active registrations</span>
        </div>

        @if($myTournaments->isEmpty())
            <div class="text-center py-12 text-slate-500 text-xs bg-slate-950/40 rounded-2xl border border-slate-800/50">
                <p>You haven't registered for any tournaments yet.</p>
                <a href="{{ route('home') }}" class="inline-block mt-3 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg transition border border-slate-700">Find a Tournament</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($myTournaments as $registration)
                    <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-4 hover:border-slate-700 transition flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="text-sm font-bold text-white leading-tight">{{ $registration->tournament->name }}</h4>
                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full {{ $registration->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($registration->payment_status === 'waived' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'bg-amber-500/20 text-amber-400 border border-amber-500/30') }}">
                                    {{ $registration->payment_status === 'paid' || $registration->payment_status === 'waived' ? 'Confirmed' : 'Pending' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2 text-xs text-slate-400 mb-4">
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-300 font-medium">{{ $registration->category }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center justify-between text-xs">
                            <span class="text-slate-500">{{ $registration->tournament->start_date ? $registration->tournament->start_date->format('M d, Y') : 'Date TBD' }}</span>
                            <a href="{{ route('tournaments.bracket', $registration->tournament) }}" class="font-bold text-cyan-400 hover:text-cyan-300 flex items-center gap-1 transition">
                                Bracket
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Upcoming Matches & Standings Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Upcoming Matches Panel -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-lime-400"></span>
                    <h3 class="text-base sm:text-lg font-black text-white">Upcoming Scheduled Matches</h3>
                </div>
                <span class="text-xs text-slate-400">{{ $upcomingMatches->count() }} upcoming</span>
            </div>

            @if($upcomingMatches->isEmpty())
                <div class="text-center py-12 text-slate-500 text-xs">
                    <p>No upcoming matches currently scheduled.</p>
                    <p class="mt-1 text-slate-600">Matches appear once brackets are drawn by tournament directors.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($upcomingMatches as $match)
                        <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-4 hover:border-slate-700 transition">
                            <div class="flex items-center justify-between text-[11px] text-slate-400 mb-2">
                                <span class="font-bold text-lime-400">{{ $match->tournament->name }}</span>
                                <span>{{ $match->court_number ?? 'Court TBD' }} • {{ $match->scheduled_time ? $match->scheduled_time->format('M d, g:i A') : 'Time TBD' }}</span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <p class="text-sm font-bold text-white">{{ $match->team1?->team_name ?? 'TBD' }}</p>
                                    <p class="text-xs text-slate-400">vs</p>
                                    <p class="text-sm font-bold text-white">{{ $match->team2?->team_name ?? 'TBD' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $match->status === 'in_progress' ? 'bg-amber-500/20 text-amber-400' : 'bg-slate-800 text-slate-300' }}">
                                        {{ ucfirst($match->status) }}
                                    </span>
                                    <a href="{{ route('tournaments.bracket', $match->tournament) }}" class="block text-[11px] text-lime-400 hover:underline mt-2">
                                        View Bracket →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Category Standings Panel -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-400"></span>
                    <h3 class="text-base sm:text-lg font-black text-white">Your Category Standings</h3>
                </div>
            </div>

            @if($leaderboardEntries->isEmpty())
                <div class="text-center py-12 text-slate-500 text-xs">
                    <p>No leaderboard records yet.</p>
                    <p class="mt-1 text-slate-600">Compete in tournament matches to earn official league rankings.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($leaderboardEntries as $entry)
                        <div class="bg-slate-950/70 border border-slate-800 rounded-2xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-full bg-slate-800 text-lime-400 font-extrabold flex items-center justify-center text-sm border border-slate-700">
                                    #{{ $entry->rank }}
                                </span>
                                <div>
                                    <h4 class="text-sm font-bold text-white">{{ $entry->category }}</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Rating: <strong class="text-lime-400">{{ number_format($entry->rating, 0) }}</strong></p>
                                </div>
                            </div>

                            <div class="text-right text-xs">
                                <span class="text-slate-300 font-semibold">{{ $entry->wins }}W - {{ $entry->losses }}L</span>
                                <span class="text-slate-500 block text-[11px] mt-0.5">Diff: {{ $entry->point_differential > 0 ? "+{$entry->point_differential}" : $entry->point_differential }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Match History Panel -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl">
        <h3 class="text-base sm:text-lg font-black text-white mb-4">Recent Match Results</h3>
        @if($completedMatches->isEmpty())
            <p class="text-xs text-slate-500 py-6 text-center">No completed matches recorded yet.</p>
        @else
            <div class="divide-y divide-slate-800">
                @foreach($completedMatches as $match)
                    @php
                        $userWon = ($match->winner && ($match->winner->player1_id === $user->id || $match->winner->player2_id === $user->id));
                    @endphp
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-black px-2.5 py-1 rounded-full {{ $userWon ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30' }}">
                                {{ $userWon ? 'VICTORY' : 'DEFEAT' }}
                            </span>
                            <div>
                                <h5 class="text-sm font-bold text-white">{{ $match->tournament->name }} • {{ $match->category }}</h5>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $match->team1?->team_name }} vs {{ $match->team2?->team_name }}</p>
                            </div>
                        </div>

                        <div class="text-right font-mono text-sm font-bold text-slate-300">
                            {{ $match->score_display }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
