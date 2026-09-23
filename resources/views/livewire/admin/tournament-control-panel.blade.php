<div class="space-y-8">
    <!-- Admin Alert / Flash Message -->
    @if($adminMessage)
        <div class="p-4 bg-lime-500/10 border border-lime-500/30 rounded-2xl text-lime-400 text-sm flex items-center justify-between shadow-lg shadow-lime-500/10 animate-fadeIn">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-lime-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="font-medium">{{ $adminMessage }}</span>
            </div>
            <button wire:click="$set('adminMessage', '')" class="text-slate-400 hover:text-white">&times;</button>
        </div>
    @endif

    <!-- Control Header & Tournament Selector -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-2xl">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-lime-500/20 text-lime-400 border border-lime-500/30">
                        Tournament Director Console
                    </span>
                    <span class="text-xs text-slate-500">Official Sanctioned Console</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">League Administration & Bracket Engine</h1>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Manage brackets, override seeding, input match scores, and monitor automatic real-time rating updates.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Tournament Selector -->
                <div class="w-full sm:w-auto">
                    <select wire:model.live="selectedTournamentId" class="w-full sm:w-64 px-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-sm focus:border-lime-400 focus:outline-none">
                        @foreach($tournaments as $t)
                            <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->status_label }})</option>
                        @endforeach
                    </select>
                </div>

                <button wire:click="$set('showCreateTournamentModal', true)" type="button" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs rounded-xl transition border border-slate-700 flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    <span>New Tournament</span>
                </button>
            </div>
        </div>

        <!-- Tournament Status Switcher & Quick Actions -->
        @if($tournament)
            <div class="mt-6 pt-6 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-400 font-semibold">Tournament Status:</span>
                    <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800">
                        <button 
                            wire:click="setTournamentStatus('registration_open')" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $tournament->status === 'registration_open' ? 'bg-emerald-500 text-slate-950 shadow' : 'text-slate-400 hover:text-white' }}"
                        >
                            Registration Open
                        </button>
                        <button 
                            wire:click="setTournamentStatus('active')" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $tournament->status === 'active' ? 'bg-amber-500 text-slate-950 shadow' : 'text-slate-400 hover:text-white' }}"
                        >
                            Active Matches
                        </button>
                        <button 
                            wire:click="setTournamentStatus('completed')" 
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $tournament->status === 'completed' ? 'bg-slate-700 text-white shadow' : 'text-slate-400 hover:text-white' }}"
                        >
                            Completed
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="openAllPaymentsModal" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-xs font-bold text-amber-400 rounded-xl transition border border-slate-700 flex items-center gap-1.5 shadow-sm">
                        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        <span>Review Payments</span>
                        @if($pendingPaymentsCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 font-black text-[10px] animate-pulse">
                                {{ $pendingPaymentsCount }} PENDING
                            </span>
                        @endif
                    </button>
                    <button wire:click="openEditCategoriesModal" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-xs font-bold text-cyan-400 rounded-xl transition border border-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        <span>Categories ({{ count($tournament->categories_list) }})</span>
                    </button>
                    <button wire:click="$set('showPaymentModal', true)" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-xs font-bold text-lime-400 rounded-xl transition border border-slate-700 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                        <span>Payment & QR ({{ $tournament->formatted_entry_fee }})</span>
                    </button>
                    <button wire:click="openAddPlayerModal" type="button" class="px-4 py-2 bg-lime-500 hover:bg-lime-400 text-slate-950 font-bold text-xs rounded-xl transition flex items-center gap-1.5 shadow-md shadow-lime-500/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        <span>Add Player / Team</span>
                    </button>
                    <div class="px-3.5 py-2 bg-slate-950 border border-slate-800 rounded-xl text-xs flex items-center gap-2">
                        <span class="text-slate-400 font-medium">Capacity:</span>
                        <span class="font-bold text-white font-mono">{{ $tournament->registrations->count() }} / {{ $tournament->max_participants }}</span>
                        <span class="text-[10px] uppercase font-bold text-lime-400">Teams</span>
                    </div>
                    <a href="{{ route('tournaments.bracket', $tournament) }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-xs font-bold text-slate-200 rounded-xl transition flex items-center gap-1">
                        <span>Public Bracket</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    </a>
                </div>
            </div>
        @endif
    </div>

    @if($tournament)
        <!-- Division Category Selector & Bracket Generator Toolbar -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 backdrop-blur-xl shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-2 sm:pb-0 scrollbar-thin">
                    @foreach($categories as $cat)
                        <button 
                            wire:click="$set('selectedCategory', '{{ $cat }}')"
                            type="button"
                            class="whitespace-nowrap px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $selectedCategory === $cat ? 'bg-lime-400 text-slate-950 shadow-md shadow-lime-400/20' : 'bg-slate-800/80 text-slate-300 hover:bg-slate-700' }}"
                        >
                            <span>{{ $allAvailableCategories[$cat]['label'] ?? $cat }}</span>
                            <span class="text-[9px] px-1.5 py-0.5 rounded-md uppercase tracking-wider {{ $selectedCategory === $cat ? 'bg-slate-950/20 text-slate-950 font-black' : 'bg-slate-900 text-slate-400' }}">
                                {{ $allAvailableCategories[$cat]['short'] ?? substr($cat, 0, 2) }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <!-- Bracket Generation Bar -->
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto justify-end">
                    <div class="flex items-center gap-2">
                        <label class="text-xs text-slate-400 font-semibold">Seeding:</label>
                        <select wire:model="seedingStrategy" class="px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                            <option value="rank">By Rating / Rank</option>
                            <option value="random">Random Draw</option>
                        </select>
                    </div>

                    <button 
                        wire:click="triggerBracketGeneration" 
                        wire:loading.attr="disabled"
                        type="button" 
                        class="px-5 py-2.5 bg-gradient-to-r from-lime-400 to-emerald-400 hover:from-lime-300 hover:to-emerald-300 text-slate-950 font-extrabold text-xs rounded-xl transition shadow-lg shadow-lime-400/20 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        <span wire:loading.remove wire:target="triggerBracketGeneration">Generate Single-Elimination Bracket</span>
                        <span wire:loading wire:target="triggerBracketGeneration">Processing Generation...</span>
                    </button>

                    @if($registrations->isNotEmpty())
                        <button wire:click="openSeedModal" type="button" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-semibold text-xs rounded-xl transition border border-slate-700">
                            Override Seeds
                        </button>
                    @endif
                </div>
            </div>

            <!-- Stats Bar for Active Category & Tournament Payments -->
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4 pt-4">
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 shadow-md hover:border-slate-700 transition">
                    <span class="text-xs text-slate-500 font-bold block uppercase tracking-wider mb-1">Registered Teams</span>
                    <span class="text-2xl font-extrabold text-white">{{ $registrations->count() }}</span>
                </div>
                <div wire:click="openAllPaymentsModal" class="bg-slate-950 p-5 rounded-2xl shadow-md border {{ $pendingPaymentsCount > 0 ? 'border-amber-500/40 bg-amber-500/5' : 'border-slate-800/80' }} cursor-pointer hover:border-amber-400 transition group">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-bold block uppercase tracking-wider {{ $pendingPaymentsCount > 0 ? 'text-amber-400' : 'text-slate-500 group-hover:text-amber-400' }} transition">
                            Review Payments
                        </span>
                        @if($pendingPaymentsCount > 0)
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping"></span>
                        @endif
                    </div>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <span class="text-2xl font-extrabold {{ $pendingPaymentsCount > 0 ? 'text-amber-400' : 'text-slate-400' }}">{{ $pendingPaymentsCount }}</span>
                        <span class="text-xs text-slate-500 font-semibold">Pending</span>
                    </div>
                </div>
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 shadow-md hover:border-slate-700 transition">
                    <span class="text-xs text-slate-500 font-bold block uppercase tracking-wider mb-1">Generated Matches</span>
                    <span class="text-2xl font-extrabold text-white">{{ $matches->count() }}</span>
                </div>
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 shadow-md hover:border-slate-700 transition">
                    <span class="text-xs text-slate-500 font-bold block uppercase tracking-wider mb-1">Completed Matches</span>
                    <span class="text-2xl font-extrabold text-emerald-400">{{ $matches->where('status', 'completed')->count() }}</span>
                </div>
                <div class="bg-slate-950 p-5 rounded-2xl border border-slate-800/80 shadow-md hover:border-slate-700 transition">
                    <span class="text-xs text-slate-500 font-bold block uppercase tracking-wider mb-1">Disputes / Scheduled</span>
                    <span class="text-2xl font-extrabold text-slate-300">{{ $matches->where('status', 'scheduled')->count() }}</span>
                </div>
            </div>
        </div>

        <!-- Registered Teams & Seed Overview -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl">
            <h3 class="text-base font-bold text-white mb-4 flex items-center justify-between">
                <span>{{ $selectedCategory }} • Team Seeding Roster</span>
                <span class="text-xs text-slate-400 font-normal">Ranked by performance rating</span>
            </h3>

            @if($registrations->isEmpty())
                <p class="text-xs text-slate-500 py-6 text-center">No participants registered for {{ $selectedCategory }} yet.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4 gap-5">
                    @foreach($registrations as $reg)
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-lg hover:border-slate-700 transition">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3 truncate">
                                    <span class="w-10 h-10 rounded-xl bg-slate-800 text-lime-400 font-mono font-bold text-sm flex items-center justify-center border border-slate-700 shrink-0">
                                        {{ $reg->seed ? "#{$reg->seed}" : '-' }}
                                    </span>
                                    <div class="truncate">
                                        <h5 class="text-sm font-bold text-white truncate">{{ $reg->team_name }}</h5>
                                        <span class="text-xs text-slate-400">Rating: <strong class="text-lime-400">{{ number_format($reg->average_rating, 0) }}</strong></span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-800/80 flex flex-col gap-3">
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $reg->payment_status_badge_color }}">
                                            {{ $reg->payment_status === 'paid' ? 'PAID' : ($reg->payment_status === 'rejected' ? 'REJECTED' : 'PENDING') }}
                                        </span>
                                        @if($reg->payment_receipt)
                                            <span class="text-[10px] text-lime-400 font-bold flex items-center gap-1" title="Proof of Payment Attached">
                                                <svg class="w-3.5 h-3.5 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                <span>Receipt</span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button 
                                            wire:click="openReviewModal({{ $reg->id }})" 
                                            type="button" 
                                            class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-lime-400 hover:text-white font-bold rounded-lg text-xs transition border border-slate-700 flex items-center gap-1"
                                            title="View Payment Details & Receipt"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            <span>Review</span>
                                        </button>

                                        @if($reg->payment_status !== 'paid')
                                            <button wire:click="approveRegistration({{ $reg->id }})" type="button" class="px-3 py-1.5 bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 font-bold rounded-lg border border-emerald-500/30 text-xs transition">
                                                Approve
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                @if($reg->payment_reference)
                                    <div class="flex items-center justify-between text-xs bg-slate-900/90 px-3 py-1.5 rounded-lg border border-slate-800">
                                        <span class="text-slate-500 font-medium">Ref No:</span>
                                        <span class="font-mono text-slate-200 font-bold truncate max-w-[150px]" title="{{ $reg->payment_reference }}">{{ $reg->payment_reference }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Matches & Real-Time Score Entry Panel -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-white">Bracket Matches & Live Score Entry</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Entering scores automatically updates player ratings, standings, and winner round advancement.</p>
                </div>
                <span class="text-xs text-slate-400">{{ $matches->count() }} Matches</span>
            </div>

            @if($matches->isEmpty())
                <div class="text-center py-12 text-slate-500 text-xs">
                    <p>No matches generated yet for {{ $selectedCategory }}.</p>
                    <p class="mt-1 text-slate-600">Click "Generate Single-Elimination Bracket" above to create the tournament match tree.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-slate-950 text-slate-400 uppercase text-xs tracking-wider border-b border-slate-800">
                            <tr>
                                <th class="p-4 font-bold">Match #</th>
                                <th class="p-4 font-bold">Round</th>
                                <th class="p-4 font-bold">Team 1</th>
                                <th class="p-4 font-bold">Team 2</th>
                                <th class="p-4 font-bold">Score Sets</th>
                                <th class="p-4 font-bold">Court / Time</th>
                                <th class="p-4 font-bold">Status</th>
                                <th class="p-4 font-bold text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/80">
                            @foreach($matches as $match)
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="p-4 font-bold text-white">#{{ $match->match_number }}</td>
                                    <td class="p-4 text-slate-400">{{ $match->round_name }}</td>
                                    <td class="p-4 font-semibold {{ $match->winner_id === $match->team1_id ? 'text-lime-400 font-black' : 'text-white' }}">
                                        {{ $match->team1?->team_name ?? 'TBD' }}
                                    </td>
                                    <td class="p-4 font-semibold {{ $match->winner_id === $match->team2_id ? 'text-lime-400 font-black' : 'text-white' }}">
                                        {{ $match->team2?->team_name ?? 'TBD' }}
                                    </td>
                                    <td class="p-4 font-mono font-bold text-slate-200">
                                        {{ $match->score_display }}
                                    </td>
                                    <td class="p-4 text-slate-400">
                                        {{ $match->court_number ?? 'Court TBD' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $match->status === 'completed' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : ($match->status === 'disputed' ? 'bg-red-500/20 text-red-400' : 'bg-slate-800 text-slate-300') }}">
                                            {{ ucfirst($match->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right flex items-center justify-end gap-2">
                                        <button 
                                            wire:click="openEditMatchModal({{ $match->id }})" 
                                            type="button" 
                                            class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white font-bold rounded-xl text-xs transition border border-slate-700"
                                            title="Edit Court & Schedule"
                                        >
                                            Edit
                                        </button>
                                        <button 
                                            wire:click="openScoreModal({{ $match->id }})" 
                                            type="button" 
                                            class="px-4 py-2 bg-slate-800 hover:bg-lime-400 hover:text-slate-950 text-white font-bold rounded-xl text-xs transition"
                                        >
                                            Input Score / Resolve
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    <!-- Score Entry & Dispute Resolution Modal -->
    @if($showScoreModal && $editingMatch)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl relative">
                <button wire:click="closeScoreModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-5">
                    <span class="text-xs font-bold text-lime-400 uppercase tracking-wider block">Match Score Entry & Dispute Resolution</span>
                    <h3 class="text-xl font-black text-white mt-1">Match #{{ $editingMatch->match_number }} • {{ $editingMatch->round_name }}</h3>
                    <p class="text-xs text-slate-400">{{ $editingMatch->category }}</p>
                </div>

                <!-- Teams Display -->
                <div class="bg-slate-950 p-4 rounded-2xl border border-slate-800 mb-6 flex items-center justify-between text-xs">
                    <div>
                        <span class="text-slate-500 block uppercase tracking-wider text-[10px]">Team 1</span>
                        <span class="text-sm font-bold text-white">{{ $editingMatch->team1?->team_name ?? 'TBD' }}</span>
                    </div>
                    <span class="text-slate-600 font-bold">vs</span>
                    <div class="text-right">
                        <span class="text-slate-500 block uppercase tracking-wider text-[10px]">Team 2</span>
                        <span class="text-sm font-bold text-white">{{ $editingMatch->team2?->team_name ?? 'TBD' }}</span>
                    </div>
                </div>

                <!-- Set Scores Inputs -->
                <div class="space-y-3 mb-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400">Match Sets (Best of 3 to 11)</label>
                    
                    <!-- Set 1 -->
                    <div class="grid grid-cols-2 gap-3 items-center bg-slate-950 p-3 rounded-xl border border-slate-800">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 1 - Team 1 Pts</label>
                            <input type="number" wire:model="team1Set1" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 1 - Team 2 Pts</label>
                            <input type="number" wire:model="team2Set1" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                    </div>

                    <!-- Set 2 -->
                    <div class="grid grid-cols-2 gap-3 items-center bg-slate-950 p-3 rounded-xl border border-slate-800">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 2 - Team 1 Pts</label>
                            <input type="number" wire:model="team1Set2" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 2 - Team 2 Pts</label>
                            <input type="number" wire:model="team2Set2" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                    </div>

                    <!-- Set 3 (Tiebreaker) -->
                    <div class="grid grid-cols-2 gap-3 items-center bg-slate-950 p-3 rounded-xl border border-slate-800">
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 3 (Tiebreaker) - Team 1</label>
                            <input type="number" wire:model="team1Set3" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Set 3 (Tiebreaker) - Team 2</label>
                            <input type="number" wire:model="team2Set3" min="0" max="30" class="w-full px-3 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white font-mono text-center text-sm focus:border-lime-400 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- Match Status Selection -->
                <div class="mb-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Match Status</label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer text-xs font-bold {{ $matchStatus === 'completed' ? 'border-lime-400 bg-lime-500/10 text-lime-400' : 'border-slate-800 bg-slate-950 text-slate-400' }}">
                            <input type="radio" wire:model="matchStatus" value="completed" class="sr-only">
                            Completed
                        </label>
                        <label class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer text-xs font-bold {{ $matchStatus === 'in_progress' ? 'border-amber-400 bg-amber-500/10 text-amber-400' : 'border-slate-800 bg-slate-950 text-slate-400' }}">
                            <input type="radio" wire:model="matchStatus" value="in_progress" class="sr-only">
                            In Progress
                        </label>
                        <label class="flex items-center justify-center p-2.5 rounded-xl border cursor-pointer text-xs font-bold {{ $matchStatus === 'disputed' ? 'border-red-400 bg-red-500/10 text-red-400' : 'border-slate-800 bg-slate-950 text-slate-400' }}">
                            <input type="radio" wire:model="matchStatus" value="disputed" class="sr-only">
                            Disputed
                        </label>
                    </div>
                </div>

                <!-- Winner Override (Optional) -->
                <div class="mb-6">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Designate Official Winner</label>
                    <select wire:model="overrideWinnerId" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                        <option value="">Auto-calculate from Set Scores</option>
                        @if($editingMatch->team1)
                            <option value="{{ $editingMatch->team1->id }}">{{ $editingMatch->team1->team_name }}</option>
                        @endif
                        @if($editingMatch->team2)
                            <option value="{{ $editingMatch->team2->id }}">{{ $editingMatch->team2->team_name }}</option>
                        @endif
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
                    <button wire:click="closeScoreModal" type="button" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition">
                        Cancel
                    </button>
                    <button wire:click="saveMatchScore" type="button" class="px-6 py-2.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs transition shadow-lg shadow-lime-400/20">
                        Save Scores & Advance Round
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Seed Override Modal -->
    @if($showSeedModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-md rounded-3xl p-6 shadow-2xl relative">
                <button wire:click="closeSeedModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <h3 class="text-lg font-bold text-white mb-1">Director Seed Override Tool</h3>
                <p class="text-xs text-slate-400 mb-5">Select two teams in {{ $selectedCategory }} to swap their tournament bracket seed positions.</p>

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">First Team to Swap</label>
                        <select wire:model="swapTeam1Id" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs">
                            <option value="">Select Team...</option>
                            @foreach($registrations as $reg)
                                <option value="{{ $reg->id }}">Seed #{{ $reg->seed }}: {{ $reg->team_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">Second Team to Swap</label>
                        <select wire:model="swapTeam2Id" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs">
                            <option value="">Select Team...</option>
                            @foreach($registrations as $reg)
                                <option value="{{ $reg->id }}">Seed #{{ $reg->seed }}: {{ $reg->team_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button wire:click="closeSeedModal" type="button" class="px-4 py-2 bg-slate-800 text-slate-300 font-semibold rounded-xl text-xs">Cancel</button>
                    <button wire:click="swapSeeds" type="button" class="px-5 py-2 bg-lime-400 text-slate-950 font-bold rounded-xl text-xs">Swap Seeds Now</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Create Tournament Event Modal with Category Picker -->
    @if($showCreateTournamentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md animate-fadeIn overflow-y-auto">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-xl rounded-3xl p-6 sm:p-7 shadow-2xl relative my-8">
                <button wire:click="$set('showCreateTournamentModal', false)" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-4">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-lime-400 block mb-1">New Event Setup</span>
                    <h3 class="text-xl font-black text-white">Create Tournament Event</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Configure schedule, divisions to play, and open registration.</p>
                </div>

                <div class="space-y-4 mb-6 text-xs max-h-[70vh] overflow-y-auto pr-1 scrollbar-thin">
                    <!-- Tournament Name -->
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Tournament Event Name <span class="text-lime-400">*</span></label>
                        <input type="text" wire:model="newTournamentName" placeholder="e.g. 2026 National Summer Smash Invitational" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-sm focus:border-lime-400 focus:outline-none">
                        @error('newTournamentName') <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Event Description</label>
                        <textarea wire:model="newTournamentDesc" rows="2" placeholder="Sanctioned tournament rules, format details, and event highlights..." class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none"></textarea>
                    </div>

                    <!-- Location & Entry Fee Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Venue / Courts Location</label>
                            <input type="text" wire:model="newTournamentLocation" class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Entry Fee (in Philippine Peso ₱) <span class="text-lime-400">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center font-bold text-lime-400 text-sm">₱</span>
                                <input type="number" wire:model="newTournamentEntryFee" min="0" step="50" class="w-full pl-8 pr-3 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white font-mono text-xs focus:border-lime-400 focus:outline-none">
                            </div>
                            @error('newTournamentEntryFee') <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Dates Grid -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">Start Date <span class="text-lime-400">*</span></label>
                            <input type="date" wire:model="newTournamentStartDate" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                            @error('newTournamentStartDate') <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">End Date <span class="text-lime-400">*</span></label>
                            <input type="date" wire:model="newTournamentEndDate" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                            @error('newTournamentEndDate') <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Maximum Players or Teams (Capacity) -->
                    <div class="p-4 bg-slate-950/80 rounded-2xl border border-slate-800 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="block font-black text-white text-xs uppercase tracking-wider">
                                    Maximum Players / Teams Limit <span class="text-lime-400">*</span>
                                </label>
                                <p class="text-[11px] text-slate-400">Total tournament participant capacity (e.g. 24 teams/players) before registration locks.</p>
                            </div>
                            <span class="px-2.5 py-1 bg-lime-400/10 border border-lime-400/30 text-lime-300 font-mono font-bold text-xs rounded-lg">
                                {{ $newTournamentMaxParticipants }} Max
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center pt-1">
                            <div>
                                <div class="relative">
                                    <input 
                                        type="number" 
                                        wire:model.live="newTournamentMaxParticipants" 
                                        min="2" 
                                        max="512" 
                                        placeholder="e.g. 24"
                                        class="w-full px-3.5 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono text-xs focus:border-lime-400 focus:outline-none"
                                    >
                                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs text-slate-400 pointer-events-none">
                                        teams
                                    </span>
                                </div>
                                @error('newTournamentMaxParticipants') <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <div class="text-[10px] uppercase font-bold text-slate-400 mb-1.5">Quick Select Presets:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach([8, 16, 24, 32, 48, 64] as $presetCap)
                                        <button 
                                            type="button" 
                                            wire:click="$set('newTournamentMaxParticipants', {{ $presetCap }})"
                                            class="px-2.5 py-1 text-xs font-mono font-bold rounded-lg border transition {{ $newTournamentMaxParticipants == $presetCap ? 'bg-lime-400 text-slate-950 border-lime-400 shadow-sm' : 'bg-slate-900 text-slate-300 border-slate-700 hover:border-slate-500' }}"
                                        >
                                            {{ $presetCap }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- EVENT CATEGORIES / DIVISIONS SELECTION -->
                    <div class="p-4 bg-slate-950/80 rounded-2xl border border-slate-800 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="block font-black text-white text-xs uppercase tracking-wider">
                                    Event Categories To Play <span class="text-lime-400">*</span>
                                </label>
                                <p class="text-[11px] text-slate-400">Choose which divisions will be held so players know exactly what to register for.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="selectAllNewCategories" class="text-[10px] font-bold text-lime-400 hover:underline">Select All</button>
                                <span class="text-slate-600">•</span>
                                <button type="button" wire:click="clearAllNewCategories" class="text-[10px] font-bold text-slate-400 hover:text-white">Clear</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                            @foreach($allAvailableCategories as $catKey => $catInfo)
                                @php
                                    $isSelected = in_array($catKey, $newTournamentCategories);
                                @endphp
                                <div 
                                    wire:click="toggleNewCategory('{{ $catKey }}')"
                                    class="cursor-pointer p-3 rounded-xl border transition flex items-center justify-between {{ $isSelected ? 'bg-lime-500/10 border-lime-500/40 text-white shadow-sm' : 'bg-slate-900 border-slate-800 text-slate-400 hover:border-slate-700' }}"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-5 h-5 rounded-md flex items-center justify-center transition {{ $isSelected ? 'bg-lime-400 text-slate-950 font-bold' : 'border border-slate-600 bg-slate-950' }}">
                                            @if($isSelected)
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="font-bold text-xs block text-white">{{ $catInfo['label'] }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $catInfo['type'] }} Division</span>
                                        </div>
                                    </div>

                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-black tracking-wider uppercase {{ $catInfo['color'] }}">
                                        {{ $catInfo['short'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        @error('newTournamentCategories') 
                            <span class="text-red-400 text-[11px] block mt-1">{{ $message }}</span> 
                        @enderror

                        <!-- Selected Categories preview pill bar -->
                        <div class="pt-2 border-t border-slate-800/80 flex items-center gap-1.5 flex-wrap">
                            <span class="text-[11px] text-slate-400 font-semibold">Active:</span>
                            @forelse($newTournamentCategories as $selCat)
                                <span class="px-2 py-0.5 bg-slate-800 text-lime-400 font-bold rounded-lg text-[10px]">
                                    {{ $allAvailableCategories[$selCat]['label'] ?? $selCat }}
                                </span>
                            @empty
                                <span class="text-[11px] text-red-400 font-bold">No categories selected! At least 1 required.</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button wire:click="$set('showCreateTournamentModal', false)" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition">
                        Cancel
                    </button>
                    <button wire:click="createTournament" type="button" class="px-6 py-2.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-xl text-xs shadow-lg shadow-lime-400/20 transition hover:scale-[1.02]">
                        Launch Tournament Event
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Edit Tournament Categories Modal -->
    @if($showEditCategoriesModal && $tournament)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-lg rounded-3xl p-6 sm:p-7 shadow-2xl relative">
                <button wire:click="$set('showEditCategoriesModal', false)" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-5">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-cyan-400 block mb-1">Division Management</span>
                    <h3 class="text-xl font-black text-white">Manage Event Categories</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Toggle active divisions for <strong class="text-white">{{ $tournament->name }}</strong>.</p>
                </div>

                <div class="space-y-3 mb-6">
                    @foreach($allAvailableCategories as $catKey => $catInfo)
                        @php
                            $isEditSelected = in_array($catKey, $editingCategories);
                        @endphp
                        <div 
                            wire:click="toggleEditCategory('{{ $catKey }}')"
                            class="cursor-pointer p-3.5 rounded-xl border transition flex items-center justify-between {{ $isEditSelected ? 'bg-cyan-500/10 border-cyan-500/40 text-white shadow-sm' : 'bg-slate-950 border-slate-800 text-slate-400 hover:border-slate-700' }}"
                        >
                            <div class="flex items-center gap-3">
                                <div class="w-5 h-5 rounded-md flex items-center justify-center transition {{ $isEditSelected ? 'bg-cyan-400 text-slate-950 font-bold' : 'border border-slate-600 bg-slate-900' }}">
                                    @if($isEditSelected)
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    @endif
                                </div>
                                <div>
                                    <span class="font-bold text-xs block text-white">{{ $catInfo['label'] }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $catInfo['type'] }} Division</span>
                                </div>
                            </div>

                            <span class="px-2 py-0.5 rounded-full text-[9px] font-black tracking-wider uppercase {{ $catInfo['color'] }}">
                                {{ $catInfo['short'] }}
                            </span>
                        </div>
                    @endforeach

                    @error('editingCategories')
                        <span class="text-red-400 text-xs block mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button wire:click="$set('showEditCategoriesModal', false)" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition">
                        Cancel
                    </button>
                    <button wire:click="saveTournamentCategories" type="button" class="px-6 py-2.5 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-black rounded-xl text-xs shadow-lg shadow-cyan-400/20 transition hover:scale-[1.02]">
                        Update Categories
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Payment & QR Code Management Modal -->
    @if($showPaymentModal && $tournament)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-lg rounded-3xl p-6 sm:p-7 shadow-2xl relative">
                <button wire:click="$set('showPaymentModal', false)" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-5">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-lime-400 uppercase tracking-wider block">Admin Payment Config</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-500/20 text-blue-300 font-bold">QRPh / GCash / Maya</span>
                    </div>
                    <h3 class="text-xl font-black text-white mt-1">Payment QR Code & Entry Fee</h3>
                    <p class="text-xs text-slate-400">{{ $tournament->name }}</p>
                </div>

                <div class="space-y-4 mb-6 text-xs">
                    <!-- Current QR Code Preview -->
                    <div class="flex items-center gap-4 p-3.5 bg-slate-950 rounded-2xl border border-slate-800">
                        <div class="p-2 bg-white rounded-xl shadow shrink-0">
                            @if($qrCodeUpload)
                                <img src="{{ $qrCodeUpload->temporaryUrl() }}" class="w-20 h-20 object-contain rounded-lg">
                            @else
                                <img src="{{ $tournament->payment_qr_url }}" class="w-20 h-20 object-contain rounded-lg">
                            @endif
                        </div>
                        <div class="space-y-1">
                            <span class="text-[11px] font-bold text-white block">Active Payment QR Code</span>
                            <p class="text-[11px] text-slate-400">Players scan this QR code during checkout to send their tournament entry fee.</p>
                            <label class="inline-block mt-1 px-3 py-1.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-lg cursor-pointer transition">
                                <span>Upload New QR Image</span>
                                <input wire:model="qrCodeUpload" type="file" accept="image/*" class="sr-only">
                            </label>
                            @error('qrCodeUpload') <span class="text-red-400 text-[11px] block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Entry Fee & Max Capacity Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-300 mb-1">
                                Entry Fee (Philippine Peso ₱) <span class="text-lime-400">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-lime-400 font-bold text-sm">
                                    ₱
                                </div>
                                <input 
                                    type="number" 
                                    wire:model="entryFee" 
                                    step="50" 
                                    min="0" 
                                    class="w-full pl-8 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white font-mono text-sm focus:border-lime-400 focus:outline-none"
                                >
                            </div>
                            @error('entryFee') <span class="text-red-400 text-[11px]">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block font-bold text-slate-300 mb-1">
                                Maximum Capacity (Teams / Players) <span class="text-lime-400">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="number" 
                                    wire:model="maxParticipants" 
                                    min="2" 
                                    max="512" 
                                    placeholder="e.g. 24"
                                    class="w-full px-3.5 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white font-mono text-sm focus:border-lime-400 focus:outline-none"
                                >
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs text-slate-400 pointer-events-none">
                                    teams
                                </span>
                            </div>
                            @error('maxParticipants') <span class="text-red-400 text-[11px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Preset Badges for Capacity -->
                    <div class="flex items-center gap-1.5 pt-0.5">
                        <span class="text-[10px] uppercase font-bold text-slate-400 mr-1">Capacity Presets:</span>
                        @foreach([8, 16, 24, 32, 48, 64] as $presetCap)
                            <button 
                                type="button" 
                                wire:click="$set('maxParticipants', {{ $presetCap }})"
                                class="px-2 py-0.5 text-[11px] font-mono font-bold rounded-md border transition {{ $maxParticipants == $presetCap ? 'bg-lime-400 text-slate-950 border-lime-400 font-bold' : 'bg-slate-950 text-slate-300 border-slate-800 hover:border-slate-700' }}"
                            >
                                {{ $presetCap }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Payment Instructions -->
                    <div>
                        <label class="block font-bold text-slate-300 mb-1">Director Payment Instructions & Account Info</label>
                        <textarea 
                            wire:model="paymentInstructions" 
                            rows="3" 
                            placeholder="e.g. Scan GCash QR. Account Name: Dave Director (0917-888-9999). Input reference number after paying." 
                            class="w-full p-3 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none"
                        ></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button wire:click="$set('showPaymentModal', false)" type="button" class="px-4 py-2 bg-slate-800 text-slate-300 font-semibold rounded-xl text-xs">
                        Cancel
                    </button>
                    <button wire:click="savePaymentSettings" type="button" class="px-6 py-2 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs shadow-md shadow-lime-400/20">
                        Save Settings & Capacity
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- ALL TOURNAMENT PAYMENTS REVIEW HUB MODAL -->
    @if($showAllPaymentsModal && $tournament)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md animate-fadeIn overflow-y-auto">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-5xl rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button wire:click="closeAllPaymentsModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-800">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                Payment Verification Console
                            </span>
                            <span class="text-xs text-slate-400">• {{ $tournament->name }}</span>
                        </div>
                        <h2 class="text-2xl font-black text-white">Player Payment Submissions & Review</h2>
                        <p class="text-xs text-slate-400 mt-0.5">
                            Verify QR transfer reference numbers and uploaded payment receipts before approving player entry into brackets.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="px-4 py-2 bg-slate-950 rounded-xl border border-slate-800 text-right">
                            <span class="text-[10px] text-slate-500 block uppercase font-bold">Total Registrations</span>
                            <span class="text-lg font-black text-white">{{ $tournament->registrations->count() }}</span>
                        </div>
                        <div class="px-4 py-2 bg-amber-500/10 rounded-xl border border-amber-500/30 text-right">
                            <span class="text-[10px] text-amber-400 block uppercase font-bold">Pending Review</span>
                            <span class="text-lg font-black text-amber-400">{{ $pendingPaymentsCount }}</span>
                        </div>
                    </div>
                </div>

                <!-- Filter Controls Bar -->
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-5">
                    <!-- Status Filter Tabs -->
                    <div class="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-xs font-bold">
                        <button 
                            wire:click="$set('paymentFilter', 'all')" 
                            class="px-3 py-1.5 rounded-lg transition {{ $paymentFilter === 'all' ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white' }}"
                        >
                            All Submissions ({{ $tournament->registrations->count() }})
                        </button>
                        <button 
                            wire:click="$set('paymentFilter', 'pending')" 
                            class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 {{ $paymentFilter === 'pending' ? 'bg-amber-500 text-slate-950' : 'text-slate-400 hover:text-white' }}"
                        >
                            <span>Pending Review</span>
                            @if($pendingPaymentsCount > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $paymentFilter === 'pending' ? 'bg-slate-950 text-amber-400' : 'bg-amber-500/20 text-amber-400' }}">
                                    {{ $pendingPaymentsCount }}
                                </span>
                            @endif
                        </button>
                        <button 
                            wire:click="$set('paymentFilter', 'paid')" 
                            class="px-3 py-1.5 rounded-lg transition {{ $paymentFilter === 'paid' ? 'bg-emerald-500 text-slate-950' : 'text-slate-400 hover:text-white' }}"
                        >
                            Approved / Paid
                        </button>
                        <button 
                            wire:click="$set('paymentFilter', 'rejected')" 
                            class="px-3 py-1.5 rounded-lg transition {{ $paymentFilter === 'rejected' ? 'bg-red-500 text-white' : 'text-slate-400 hover:text-white' }}"
                        >
                            Rejected
                        </button>
                    </div>

                    <!-- Category Filter Dropdown -->
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-400 font-semibold">Division:</span>
                        <select wire:model.live="paymentCategoryFilter" class="px-3 py-1.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs focus:border-lime-400 focus:outline-none">
                            <option value="all">All Divisions</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $allAvailableCategories[$cat]['label'] ?? $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Submissions Table -->
                <div class="overflow-x-auto max-h-[55vh] overflow-y-auto scrollbar-thin border border-slate-800 rounded-2xl">
                    <table class="w-full text-left text-xs text-slate-300">
                        <thead class="bg-slate-950 text-slate-400 uppercase text-[10px] tracking-wider border-b border-slate-800 sticky top-0 z-10">
                            <tr>
                                <th class="p-3.5">Player / Team</th>
                                <th class="p-3.5">Division</th>
                                <th class="p-3.5">Transaction Ref</th>
                                <th class="p-3.5 text-center">Receipt Proof</th>
                                <th class="p-3.5">Fee (₱)</th>
                                <th class="p-3.5">Submitted</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/60 bg-slate-950/40">
                            @forelse($allTournamentRegistrations as $reg)
                                <tr class="hover:bg-slate-800/40 transition">
                                    <!-- Player / Team -->
                                    <td class="p-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-slate-800 text-lime-400 font-bold flex items-center justify-center shrink-0 text-xs border border-slate-700">
                                                {{ substr($reg->player1->name ?? 'P', 0, 1) }}
                                            </div>
                                            <div>
                                                <h5 class="font-bold text-white text-xs">{{ $reg->team_name }}</h5>
                                                <span class="text-[10px] text-slate-400 block">{{ $reg->player1->email ?? '' }}</span>
                                                @if($reg->isDoubles() && $reg->player2)
                                                    <span class="text-[10px] text-slate-500 block">Partner: {{ $reg->player2->email }} ({{ ucfirst($reg->partner_status) }})</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Division -->
                                    <td class="p-3.5 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $allAvailableCategories[$reg->category]['color'] ?? 'bg-slate-800 text-slate-300' }}">
                                            {{ $allAvailableCategories[$reg->category]['label'] ?? $reg->category }}
                                        </span>
                                    </td>

                                    <!-- Reference Number -->
                                    <td class="p-3.5 whitespace-nowrap">
                                        @if($reg->payment_reference)
                                            <div class="flex items-center gap-1.5 font-mono text-xs font-bold text-lime-400 bg-slate-900 px-2 py-1 rounded border border-slate-800 inline-block">
                                                <span>{{ $reg->payment_reference }}</span>
                                            </div>
                                        @else
                                            <span class="text-slate-500 italic text-[11px]">No reference</span>
                                        @endif
                                    </td>

                                    <!-- Proof Receipt -->
                                    <td class="p-3.5 text-center whitespace-nowrap">
                                        @if($reg->payment_receipt)
                                            <button 
                                                wire:click="openReviewModal({{ $reg->id }})" 
                                                type="button" 
                                                class="group relative inline-block rounded-lg overflow-hidden border border-lime-500/40 p-0.5 hover:border-lime-400 transition"
                                                title="Click to view full receipt"
                                            >
                                                <img src="{{ $reg->payment_receipt_url }}" class="w-10 h-10 object-cover rounded" alt="Receipt">
                                                <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white">
                                                    <svg class="w-4 h-4 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                </div>
                                            </button>
                                        @else
                                            <span class="text-[10px] text-slate-500 italic">None attached</span>
                                        @endif
                                    </td>

                                    <!-- Fee -->
                                    <td class="p-3.5 font-bold text-white whitespace-nowrap">
                                        {{ $tournament->formatted_entry_fee }}
                                    </td>

                                    <!-- Date -->
                                    <td class="p-3.5 text-[11px] text-slate-400 whitespace-nowrap">
                                        {{ $reg->created_at ? $reg->created_at->format('M d, Y • h:i A') : 'N/A' }}
                                    </td>

                                    <!-- Status -->
                                    <td class="p-3.5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $reg->payment_status_badge_color }}">
                                            {{ $reg->payment_status === 'paid' ? 'APPROVED / PAID' : ($reg->payment_status === 'rejected' ? 'REJECTED' : 'PENDING REVIEW') }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="p-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button 
                                                wire:click="openReviewModal({{ $reg->id }})" 
                                                type="button" 
                                                class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-lime-400 hover:text-white font-bold rounded-lg text-xs transition border border-slate-700 flex items-center gap-1"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                <span>Review Details</span>
                                            </button>

                                            @if($reg->payment_status !== 'paid')
                                                <button 
                                                    wire:click="approveRegistration({{ $reg->id }})" 
                                                    type="button" 
                                                    class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black rounded-lg text-xs transition shadow-sm"
                                                >
                                                    Approve
                                                </button>
                                            @else
                                                <button 
                                                    wire:click="markPaymentPending({{ $reg->id }})" 
                                                    type="button" 
                                                    class="px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-slate-400 font-medium rounded-lg text-xs transition"
                                                >
                                                    Reset
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-8 text-center text-slate-500 text-xs">
                                        No player registrations match the selected status filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                    <span>Showing {{ $allTournamentRegistrations->count() }} player registrations.</span>
                    <button wire:click="closeAllPaymentsModal" type="button" class="px-5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold rounded-xl transition">
                        Close Console
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- DETAILED PAYMENT REVIEW MODAL FOR A SPECIFIC REGISTRATION -->
    @if($showPaymentReviewModal && $reviewingRegistration)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md animate-fadeIn overflow-y-auto">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-2xl rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button wire:click="closeReviewModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-5 pb-3 border-b border-slate-800">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-widest border {{ $reviewingRegistration->payment_status_badge_color }}">
                            Payment Status: {{ strtoupper($reviewingRegistration->payment_status) }}
                        </span>
                        <span class="text-xs text-slate-400">• {{ $tournament->name }}</span>
                    </div>
                    <h3 class="text-xl font-black text-white">Review Payment Details</h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Registration #{{ $reviewingRegistration->id }} • {{ $allAvailableCategories[$reviewingRegistration->category]['label'] ?? $reviewingRegistration->category }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6 text-xs">
                    <!-- Left: Player & Transaction Info -->
                    <div class="space-y-4">
                        <!-- Player / Team Box -->
                        <div class="p-4 bg-slate-950 rounded-2xl border border-slate-800 space-y-2.5">
                            <span class="font-bold text-lime-400 uppercase tracking-wider text-[10px] block">Participant Information</span>
                            
                            <div>
                                <span class="text-slate-400 block text-[11px]">Primary Player:</span>
                                <h5 class="font-bold text-white text-sm">{{ $reviewingRegistration->player1->name ?? 'N/A' }}</h5>
                                <span class="text-slate-400 block font-mono text-[11px]">{{ $reviewingRegistration->player1->email ?? '' }}</span>
                                <span class="text-[10px] text-lime-400">Rating: {{ number_format($reviewingRegistration->player1->performance_rating ?? 1200, 0) }}</span>
                            </div>

                            @if($reviewingRegistration->isDoubles())
                                <div class="pt-2 border-t border-slate-800/80">
                                    <span class="text-slate-400 block text-[11px]">Doubles Partner:</span>
                                    <h5 class="font-bold text-white text-sm">{{ $reviewingRegistration->player2->name ?? 'Invited Partner' }}</h5>
                                    <span class="text-slate-400 block font-mono text-[11px]">{{ $reviewingRegistration->player2->email ?? '' }}</span>
                                    <span class="text-[10px] text-slate-400">
                                        Invite Status: <strong class="text-white">{{ ucfirst($reviewingRegistration->partner_status) }}</strong>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Payment Reference & Amount Box -->
                        <div class="p-4 bg-slate-950 rounded-2xl border border-slate-800 space-y-3">
                            <span class="font-bold text-lime-400 uppercase tracking-wider text-[10px] block">Transaction Verification</span>

                            <div>
                                <span class="text-slate-400 block text-[11px] mb-1">Transaction / Reference Number:</span>
                                @if($reviewingRegistration->payment_reference)
                                    <div class="p-3 bg-slate-900 rounded-xl border border-lime-500/30 flex items-center justify-between">
                                        <span class="font-mono text-base font-black text-lime-400 select-all tracking-wider">
                                            {{ $reviewingRegistration->payment_reference }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-red-400 italic text-[11px]">No reference number was submitted.</span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-xs">
                                <span class="text-slate-400">Required Entry Fee:</span>
                                <span class="font-bold text-lime-400 font-mono text-sm">{{ $tournament->formatted_entry_fee }}</span>
                            </div>

                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Submission Timestamp:</span>
                                <span class="text-slate-300 font-semibold">{{ $reviewingRegistration->created_at ? $reviewingRegistration->created_at->format('M d, Y • h:i A') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Proof of Payment Screenshot -->
                    <div class="p-4 bg-slate-950 rounded-2xl border border-slate-800 flex flex-col justify-between">
                        <div>
                            <span class="font-bold text-lime-400 uppercase tracking-wider text-[10px] block mb-2">Uploaded Proof of Payment</span>

                            @if($reviewingRegistration->payment_receipt)
                                <div class="bg-slate-900 p-2 rounded-xl border border-slate-800 flex items-center justify-center">
                                    <a href="{{ $reviewingRegistration->payment_receipt_url }}" target="_blank" class="block group relative overflow-hidden rounded-lg">
                                        <img 
                                            src="{{ $reviewingRegistration->payment_receipt_url }}" 
                                            alt="Payment Receipt" 
                                            class="w-full max-h-64 object-contain rounded-lg shadow-lg group-hover:scale-105 transition duration-200"
                                        >
                                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white text-xs font-bold gap-1">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                            <span>Open Original Image</span>
                                        </div>
                                    </a>
                                </div>
                                <p class="text-[10px] text-slate-400 mt-2 text-center">Click image to inspect or download full-size screenshot.</p>
                            @else
                                <div class="py-12 text-center text-slate-500 bg-slate-900/60 rounded-xl border border-slate-800/80 p-4 space-y-2">
                                    <svg class="w-8 h-8 text-slate-600 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <p class="text-xs">No screenshot receipt uploaded.</p>
                                    <p class="text-[10px] text-slate-500">Player verified using Reference No: <strong class="text-slate-300 font-mono">{{ $reviewingRegistration->payment_reference ?: 'None' }}</strong></p>
                                </div>
                            @endif
                        </div>

                        <!-- Director Verification Instructions -->
                        <div class="mt-4 p-3 bg-slate-900/80 rounded-xl border border-slate-800 text-[11px] text-slate-400 space-y-1">
                            <span class="font-bold text-white block">Verification Guide:</span>
                            <p>1. Check the Reference Number against your GCash/Maya or bank account incoming transactions.</p>
                            <p>2. Verify the transfer amount matches <strong class="text-white">{{ $tournament->formatted_entry_fee }}</strong>.</p>
                        </div>
                    </div>
                </div>

                <!-- Action Approval Buttons -->
                <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-800">
                    <div class="flex items-center gap-2">
                        @if($reviewingRegistration->payment_status !== 'pending')
                            <button 
                                wire:click="markPaymentPending({{ $reviewingRegistration->id }})" 
                                type="button" 
                                class="px-3.5 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition"
                            >
                                Set to Pending
                            </button>
                        @endif

                        @if($reviewingRegistration->payment_status !== 'rejected')
                            <button 
                                wire:click="rejectRegistration({{ $reviewingRegistration->id }})" 
                                type="button" 
                                class="px-4 py-2 bg-red-500/20 hover:bg-red-500/30 text-red-300 font-bold rounded-xl text-xs transition border border-red-500/30"
                            >
                                Reject Payment
                            </button>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <button wire:click="closeReviewModal" type="button" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-xs transition">
                            Close
                        </button>

                        @if($reviewingRegistration->payment_status !== 'paid')
                            <button 
                                wire:click="approveRegistration({{ $reviewingRegistration->id }})" 
                                type="button" 
                                class="px-6 py-2.5 bg-gradient-to-r from-emerald-400 to-lime-400 hover:from-emerald-300 hover:to-lime-300 text-slate-950 font-black rounded-xl text-xs transition shadow-lg shadow-emerald-400/20 hover:scale-[1.02]"
                            >
                                Approve Registration (Confirm Entry)
                            </button>
                        @else
                            <span class="text-xs font-bold text-emerald-400 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span>Registration Already Approved</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Admin Add Player / Override Modal -->
    @if($showAddPlayerModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 rounded-3xl w-full max-w-2xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
                <div class="p-6 border-b border-slate-800 flex items-center justify-between bg-slate-950/50">
                    <h3 class="text-lg font-black text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-lime-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Admin Add Player (Override)
                    </h3>
                    <button wire:click="$set('showAddPlayerModal', false)" class="text-slate-400 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Category / Division</label>
                        <select wire:model.live="addPlayerCategory" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                        @error('addPlayerCategory') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Player 1 Name</label>
                            <input type="text" wire:model="addPlayer1Name" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none" placeholder="Juan Dela Cruz">
                            @error('addPlayer1Name') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Player 1 Email</label>
                            <input type="email" wire:model="addPlayer1Email" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none" placeholder="juan@example.com">
                            @error('addPlayer1Email') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                            <p class="text-[10px] text-slate-500 mt-1">If this email doesn't exist, a Guest account is created.</p>
                        </div>
                    </div>

                    @if($this->isDoublesCategory($addPlayerCategory))
                        <div class="p-4 bg-slate-800/30 border border-slate-700/50 rounded-2xl grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Player 2 Name</label>
                                <input type="text" wire:model="addPlayer2Name" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none" placeholder="Maria Clara">
                                @error('addPlayer2Name') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Player 2 Email</label>
                                <input type="email" wire:model="addPlayer2Email" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none" placeholder="maria@example.com">
                                @error('addPlayer2Email') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Payment Status</label>
                            <select wire:model="addPlayerPaymentStatus" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none">
                                <option value="waived">Waived (Comped)</option>
                                <option value="paid">Paid (Cash/Direct)</option>
                                <option value="pending">Pending</option>
                            </select>
                            @error('addPlayerPaymentStatus') <span class="text-red-400 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="flex items-center pt-8">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" wire:model="addPlayerBypassCapacity" class="w-5 h-5 rounded border-slate-600 bg-slate-900 text-lime-400 focus:ring-lime-400 focus:ring-offset-slate-900">
                                <span class="text-sm font-bold text-slate-300">Bypass Capacity Limit</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-800 bg-slate-950/50 flex justify-end gap-3">
                    <button wire:click="$set('showAddPlayerModal', false)" type="button" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-sm transition">
                        Cancel
                    </button>
                    <button wire:click="adminAddPlayer" type="button" class="px-6 py-2.5 bg-lime-500 hover:bg-lime-400 text-slate-950 font-black rounded-xl text-sm transition shadow-lg shadow-lime-500/20">
                        Confirm & Add to Roster
                    </button>
                </div>
            </div>
        </div>
    @endif
    @if($showEditMatchModal && $editingMatch)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md animate-fadeIn">
            <div class="bg-slate-900 border border-slate-700 w-full max-w-md rounded-3xl p-6 sm:p-8 shadow-2xl relative">
                <button wire:click="closeEditMatchModal" type="button" class="absolute top-5 right-5 text-slate-400 hover:text-white p-2 rounded-full hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>

                <div class="mb-5">
                    <span class="text-xs font-bold text-lime-400 uppercase tracking-wider block">Edit Match Details</span>
                    <h3 class="text-xl font-black text-white mt-1">Match #{{ $editingMatch->match_number }} • {{ $editingMatch->round_name }}</h3>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Court Assignment</label>
                        <input type="text" wire:model="courtNumber" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none" placeholder="e.g. Court 1">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Scheduled Time</label>
                        <input type="datetime-local" wire:model="scheduledTime" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Match Status</label>
                        <select wire:model="matchStatus" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:border-lime-400 focus:outline-none">
                            <option value="scheduled">Scheduled</option>
                            <option value="in_progress">In Progress</option>
                            <option value="disputed">Disputed</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3 pt-6 border-t border-slate-800">
                    <button wire:click="closeEditMatchModal" type="button" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl text-xs transition">Cancel</button>
                    <button wire:click="saveMatchDetails" type="button" class="px-6 py-2.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black rounded-xl text-xs transition shadow-lg shadow-lime-400/20">Save Details</button>
                </div>
            </div>
        </div>
    @endif
</div>
