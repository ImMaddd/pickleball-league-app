<x-app-layout>
    <!-- HERO SECTION -->
    <div class="relative overflow-hidden bg-gradient-to-b from-slate-900 via-slate-950 to-slate-950 pt-12 pb-20 sm:pt-20 sm:pb-28 border-b border-slate-800/80">
        <!-- Ambient Background Glows -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[350px] bg-gradient-to-tr from-lime-500/15 to-emerald-500/10 blur-[120px] rounded-full pointer-events-none"></div>

        <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 relative z-10">
            <div class="text-center max-w-3xl mx-auto space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-lime-500/10 border border-lime-500/30 text-lime-400 text-xs font-black uppercase tracking-widest shadow-lg shadow-lime-500/10 animate-fadeIn">
                    <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
                    Official Pickleball League & Tournaments
                </div>

                <h1 class="text-4xl sm:text-6xl font-black text-white tracking-tight leading-[1.1]">
                    Compete. Dominate. <br class="hidden sm:inline">
                    <span class="bg-gradient-to-r from-lime-400 via-emerald-300 to-teal-300 bg-clip-text text-transparent">
                        Rise In The Rankings.
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-400 leading-relaxed font-normal">
                    Real-time single-elimination brackets, dynamic DUPR / Elo rating adjustments, seamless doubles partner matchmaking, and instant tournament director controls.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                    @if($activeTournament)
                        <a href="{{ route('tournaments.bracket', $activeTournament) }}" class="w-full sm:w-auto px-8 py-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-2xl transition shadow-xl shadow-lime-400/25 hover:scale-[1.02] text-sm flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                            <span>View Live {{ $activeTournament->name }} Bracket</span>
                        </a>
                        <a href="{{ route('tournaments.register', $activeTournament) }}" class="w-full sm:w-auto px-8 py-4 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-2xl transition border border-slate-700 text-sm flex items-center justify-center gap-2">
                            <span>Register for Division</span>
                            <svg class="w-4 h-4 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-2xl transition shadow-xl shadow-lime-400/25 text-sm">
                            Create Player Account
                        </a>
                    @endif
                </div>

                <!-- KPI Metric Tickers -->
                <div class="pt-10 grid grid-cols-2 sm:grid-cols-4 gap-4 text-left">
                    <div class="bg-slate-900/60 border border-slate-800/80 p-4 rounded-2xl backdrop-blur-md">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Sanctioned League</span>
                        <p class="text-xl font-black text-white mt-1">National Tour</p>
                    </div>
                    <div class="bg-slate-900/60 border border-slate-800/80 p-4 rounded-2xl backdrop-blur-md">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Brackets</span>
                        <p class="text-xl font-black text-lime-400 mt-1">Auto-Seeded</p>
                    </div>
                    <div class="bg-slate-900/60 border border-slate-800/80 p-4 rounded-2xl backdrop-blur-md">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Rating Engine</span>
                        <p class="text-xl font-black text-white mt-1">Real-Time Elo</p>
                    </div>
                    <div class="bg-slate-900/60 border border-slate-800/80 p-4 rounded-2xl backdrop-blur-md">
                        <span class="text-xs text-slate-400 uppercase font-semibold">Fair Play Standards</span>
                        <p class="text-xl font-black text-white mt-1">100% Certified</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN BODY SECTIONS -->
    <div class="w-full px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-20 py-16 space-y-20">
        
        <!-- SECTION 1: UPCOMING SANCTIONED EVENTS SCHEDULE -->
        <section class="space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-black uppercase tracking-wider text-lime-400 block mb-1">Upcoming Events</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white">Tournament Schedule & Registration</h2>
                    <p class="text-xs sm:text-sm text-slate-400 mt-1">Sign up for singles or invite your partner to doubles before registrations lock.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs px-3 py-1 rounded-full bg-slate-900 border border-slate-800 text-slate-400 font-semibold">
                        {{ $upcomingTournaments->count() }} Open for Registration
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-6 gap-6">
                @forelse($upcomingTournaments as $t)
                    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 flex flex-col justify-between hover:border-slate-700 transition shadow-xl group">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $t->status_badge_color }}">
                                    {{ $t->status_label }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400">{{ $t->location ?: 'Center Courts' }}</span>
                            </div>

                            <div>
                                <h3 class="text-xl font-black text-white group-hover:text-lime-400 transition">{{ $t->name }}</h3>
                                <p class="text-xs text-slate-400 mt-1.5 line-clamp-2">{{ $t->description ?: 'Sanctioned single-elimination tournament across Singles & Doubles.' }}</p>
                            </div>

                            <div class="space-y-2 pt-2 text-xs border-t border-slate-800/80">
                                <div class="flex justify-between text-slate-400">
                                    <span>Event Dates:</span>
                                    <span class="font-bold text-slate-200">{{ $t->start_date->format('M d') }} - {{ $t->end_date->format('M d, Y') }}</span>
                                </div>
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex justify-between text-slate-400">
                                        <span>Divisions Playing ({{ count($t->categories_list) }}):</span>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($t->category_details as $catKey => $catMeta)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $catMeta['color'] }}">
                                                {{ $catMeta['label'] }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex justify-between text-slate-400">
                                    <span>Capacity:</span>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold font-mono {{ $t->max_participants > 0 && $t->registrations->count() >= $t->max_participants ? 'text-red-400' : 'text-slate-200' }}">
                                            {{ $t->registrations->count() }} / {{ $t->max_participants }} Teams
                                        </span>
                                        @if($t->max_participants > 0 && $t->registrations->count() >= $t->max_participants)
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase bg-red-500/20 text-red-400 border border-red-500/30">Capped</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex justify-between text-slate-400">
                                    <span>Entry Fee:</span>
                                    <span class="font-bold text-lime-400">{{ $t->formatted_entry_fee }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-800/60 flex items-center gap-3">
                            @if($t->max_participants > 0 && $t->registrations->count() >= $t->max_participants)
                                <div class="flex-1 py-3 px-4 bg-slate-800 border border-slate-700 text-slate-400 font-bold rounded-xl text-xs text-center flex items-center justify-center gap-1.5 cursor-not-allowed">
                                    <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    <span>Event Full ({{ $t->max_participants }} Teams)</span>
                                </div>
                            @else
                                <a href="{{ route('tournaments.register', $t) }}" class="flex-1 py-3 px-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs text-center transition shadow-md shadow-lime-400/20">
                                    Register Team
                                </a>
                            @endif
                            <a href="{{ route('tournaments.bracket', $t) }}" class="py-3 px-4 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-semibold rounded-xl text-xs transition">
                                View Bracket
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-500 bg-slate-900/40 rounded-3xl border border-slate-800">
                        <p>No upcoming tournaments currently open for registration.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- SECTION 2: LIVE INTERACTIVE BRACKET SPOTLIGHT -->
        @if($activeTournament)
            <section class="space-y-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-black uppercase tracking-wider text-lime-400 block mb-1">Live Arena</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white">Interactive Bracket Viewer</h2>
                        <p class="text-xs sm:text-sm text-slate-400 mt-1">
                            Live bracket progression for <strong class="text-white">{{ $activeTournament->name }}</strong>. Polling automatically every 5s without page reloads.
                        </p>
                    </div>

                    <a href="{{ route('tournaments.bracket', $activeTournament) }}" class="text-xs font-bold text-lime-400 hover:underline flex items-center gap-1">
                        <span>Full Screen Bracket</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                </div>

                <livewire:interactive-bracket :tournament="$activeTournament" />
            </section>
        @endif

        <!-- SECTION 3: GLOBAL LEADERBOARDS & RANKINGS -->
        <section class="space-y-6">
            <div>
                <span class="text-xs font-black uppercase tracking-wider text-lime-400 block mb-1">Official Standings</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white">Global Player Leaderboards</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">Recalculated dynamically after every official match via Elo observers.</p>
            </div>

            <livewire:leaderboard-table />
        </section>
    </div>
</x-app-layout>
