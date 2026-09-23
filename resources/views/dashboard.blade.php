<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <!-- Player Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-lime-400 to-emerald-500 text-slate-950 font-black text-xl flex items-center justify-center shadow-lg shadow-lime-400/20">
                    {{ auth()->user()->initials }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl sm:text-3xl font-black text-white">{{ auth()->user()->name }}</h1>
                        <span class="text-xs px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-lime-500/20 text-lime-400 border border-lime-500/30' }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->email }} • Member since {{ auth()->user()->created_at->format('M Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="px-4 py-2.5 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-xs transition shadow-md shadow-lime-400/20">
                    Register for Tournament
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-lime-400 font-bold rounded-xl text-xs transition border border-slate-700">
                        Director Panel
                    </a>
                @endif
            </div>
        </div>

        <!-- Livewire Player Dashboard Component -->
        <livewire:player-dashboard-stats />
    </div>
</x-app-layout>
