<div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl relative overflow-hidden backdrop-blur-xl">
    <!-- Ambient glow behind header -->
    <div class="absolute -top-24 -right-24 w-64 h-64 bg-lime-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Wizard Header & Progress Bar -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-lime-400 bg-lime-500/10 px-3 py-1 rounded-full border border-lime-500/20">
                    Step {{ $currentStep }} of 4
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">
                    @if($currentStep === 1) Select Tournament Division
                    @elseif($currentStep === 2) Player & Partner Details
                    @elseif($currentStep === 3) Registration & Entry Fee
                    @else Registration Confirmed!
                    @endif
                </h2>
            </div>
            <div class="text-right hidden sm:block">
                <p class="text-xs text-slate-400">Tournament</p>
                <p class="text-sm font-bold text-white">{{ $tournament->name }}</p>
            </div>
        </div>

        <!-- Progress Steps -->
        <div class="grid grid-cols-4 gap-2 sm:gap-4 mt-6">
            @foreach(['Division', 'Players', 'Payment', 'Confirmation'] as $idx => $stepName)
                @php $stepNum = $idx + 1; @endphp
                <div class="flex flex-col gap-1">
                    <div class="h-2 rounded-full transition-all duration-300 {{ $currentStep >= $stepNum ? 'bg-gradient-to-r from-lime-500 to-emerald-400 shadow-sm shadow-lime-500/40' : 'bg-slate-800' }}"></div>
                    <span class="text-[11px] font-medium {{ $currentStep >= $stepNum ? 'text-lime-400' : 'text-slate-500' }}">
                        {{ $stepNum }}. {{ $stepName }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- STEP 1: Category Selection -->
    @if($currentStep === 1)
        <div class="space-y-4">
            <p class="text-sm text-slate-400 mb-2">
                Choose the bracket division you wish to compete in. You can register for Singles or invite a partner for Doubles.
            </p>

            @error('category')
                <div class="p-3 bg-red-500/10 border border-red-500/30 rounded-xl text-red-400 text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($availableCategories as $catKey => $catData)
                    <label class="relative flex flex-col p-5 rounded-xl border-2 cursor-pointer transition-all duration-200 {{ $category === $catKey ? 'border-lime-400 bg-lime-500/5 shadow-lg shadow-lime-500/10' : 'border-slate-800 bg-slate-900/60 hover:border-slate-700 hover:bg-slate-800/40' }}">
                        <input type="radio" wire:model.live="category" value="{{ $catKey }}" class="sr-only">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-base font-bold text-white">{{ $catData['label'] }}</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $catData['type'] === 'Doubles' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-blue-500/20 text-blue-300 border border-blue-500/30' }}">
                                {{ $catData['type'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">{{ $catData['desc'] }}</p>
                        <div class="mt-4 flex items-center justify-between pt-3 border-t border-slate-800/80 text-xs">
                            <span class="text-slate-400">Match Format: Best of 3 (11 pts)</span>
                            <span class="text-lime-400 font-semibold">{{ $category === $catKey ? 'Selected' : 'Select' }}</span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="mt-8 flex justify-end">
                <button wire:click="nextStep" type="button" class="inline-flex items-center gap-2 px-6 py-3 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl transition shadow-lg shadow-lime-400/20 hover:scale-[1.02] active:scale-[0.98]">
                    <span>Continue to Players</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- STEP 2: Player & Partner Details -->
    @if($currentStep === 2)
        <div class="space-y-6">
            <!-- Player 1 Card (Current User) -->
            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-5">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-3">Player 1 (Team Captain)</span>
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-lime-400 to-emerald-500 flex items-center justify-center font-black text-slate-950 text-lg shadow-md">
                        {{ auth()->user()->initials }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-bold text-white">{{ auth()->user()->name }}</h4>
                            <span class="text-xs px-2 py-0.5 rounded bg-lime-500/20 text-lime-400 border border-lime-500/30">Verified</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Performance Rating</span>
                        <span class="text-base font-extrabold text-lime-400">{{ number_format(auth()->user()->performance_rating, 0) }}</span>
                    </div>
                </div>
            </div>

            <!-- If Doubles: Partner Section -->
            @if($this->isDoubles())
                <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-purple-400 uppercase tracking-wider block">Player 2 (Doubles Partner)</span>
                            <h4 class="text-sm font-bold text-white mt-1">Invite Your Partner</h4>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full bg-purple-500/10 text-purple-300 border border-purple-500/20">Required for Doubles</span>
                    </div>

                    <p class="text-xs text-slate-400">
                        Enter your partner's email address. If your partner doesn't have an account, enter their name and email, and we will invite them.
                    </p>

                    <div>
                        <label for="partnerEmail" class="block text-xs font-medium text-slate-300 mb-1">Partner's Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                            </div>
                            <input 
                                wire:model.live.debounce.400ms="partnerEmail" 
                                type="email" 
                                id="partnerEmail" 
                                placeholder="partner@pickleball.com" 
                                class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white text-sm focus:outline-none focus:border-lime-400 focus:ring-1 focus:ring-lime-400 transition"
                            >
                        </div>
                        @error('partnerEmail')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    @if($foundPartner)
                        <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl flex items-center justify-between animate-fadeIn">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center font-bold text-sm">
                                    {{ $foundPartner->initials }}
                                </div>
                                <div>
                                    <span class="text-xs text-emerald-400 font-semibold block">Player Profile Found</span>
                                    <h5 class="text-sm font-bold text-white">{{ $foundPartner->name }}</h5>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-[11px] text-slate-400 block">Rating</span>
                                <span class="text-sm font-bold text-lime-400">{{ number_format($foundPartner->performance_rating, 0) }}</span>
                            </div>
                        </div>
                    @elseif(strlen($partnerEmail) > 5 && !$errors->has('partnerEmail'))
                        <div class="p-3 bg-slate-900 border border-slate-800 rounded-xl space-y-3">
                            <p class="text-xs text-slate-400">
                                This email isn't in our directory yet. If your partner doesn't have an account, enter their name and email, and we will invite them.
                            </p>
                            <div>
                                <label class="block text-xs font-medium text-slate-300 mb-1">Partner's Full Name</label>
                                <input wire:model="partnerName" type="text" placeholder="e.g. Alex Morgan" class="w-full px-3 py-2 bg-slate-950 border border-slate-700 rounded-lg text-white text-sm focus:border-lime-400 focus:outline-none">
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl text-xs text-blue-300 flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Singles category selected. You will be seeded directly into the {{ $availableCategories[$category]['label'] }} single-elimination bracket.</span>
                </div>
            @endif

            <div class="mt-8 flex items-center justify-between">
                <button wire:click="previousStep" type="button" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-sm transition">
                    Back
                </button>
                <button wire:click="nextStep" type="button" class="inline-flex items-center gap-2 px-6 py-3 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl transition shadow-lg shadow-lime-400/20 hover:scale-[1.02]">
                    <span>Continue to Payment</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </button>
            </div>
        </div>
    @endif

    <!-- STEP 3: Payment via Admin QR Code & Reference Entry -->
    @if($currentStep === 3)
        <div class="space-y-6">
            <!-- Order Summary Card -->
            <div class="bg-slate-950/70 border border-slate-800 rounded-xl p-5">
                <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Registration Summary</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-slate-300">
                        <span>Tournament:</span>
                        <span class="font-semibold text-white">{{ $tournament->name }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Category:</span>
                        <span class="font-semibold text-lime-400">{{ $availableCategories[$category]['label'] }}</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Participant(s):</span>
                        <span class="font-semibold text-white">
                            {{ auth()->user()->name }}
                            @if($this->isDoubles())
                                & {{ $partnerName ?: $partnerEmail }}
                            @endif
                        </span>
                    </div>
                    <div class="pt-3 border-t border-slate-800 flex justify-between text-base">
                        <span class="font-bold text-white">Entry Fee</span>
                        <span class="font-black text-lime-400 text-xl">{{ $tournament->formatted_entry_fee }}</span>
                    </div>
                </div>
            </div>

            <!-- Admin Uploaded QR Code Payment Box -->
            <div class="bg-slate-950/90 border border-slate-800 rounded-2xl p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-base font-black text-white">Scan Admin QR Code to Pay</h4>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-blue-500/20 text-blue-400 border border-blue-500/30">QRPh / GCash / Maya</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Scan the official tournament director's QR code below using your preferred e-wallet or banking app.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-slate-400 block">Amount Due</span>
                        <span class="text-xl font-black text-lime-400 font-mono">{{ $tournament->formatted_entry_fee }}</span>
                    </div>
                </div>

                <!-- QR Code Display Frame -->
                <div class="flex flex-col sm:flex-row items-center gap-6 justify-center bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80">
                    <div class="p-3 bg-white rounded-2xl shadow-xl shadow-black/40 border border-slate-200">
                        <img 
                            src="{{ $tournament->payment_qr_url }}" 
                            alt="Tournament Payment QR Code" 
                            class="w-52 h-52 object-contain rounded-xl"
                        >
                    </div>

                    <div class="space-y-3 max-w-xs text-xs text-slate-300">
                        <div class="p-3 bg-slate-950/80 rounded-xl border border-slate-800 space-y-1">
                            <span class="font-bold text-lime-400 block uppercase tracking-wider text-[10px]">Payment Instructions</span>
                            <p class="text-slate-300 leading-relaxed">
                                {{ $tournament->payment_instructions ?: 'Open GCash, Maya, or any QRPh banking app, scan this QR code, and send the exact entry fee amount.' }}
                            </p>
                        </div>

                        <ul class="space-y-1.5 text-slate-400 text-[11px]">
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-lime-400"></span>
                                <span>1. Scan QR with GCash / Maya / Bank app</span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-lime-400"></span>
                                <span>2. Pay exact entry fee: <strong class="text-white">{{ $tournament->formatted_entry_fee }}</strong></span>
                            </li>
                            <li class="flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-lime-400"></span>
                                <span>3. Copy the Reference No. and paste below</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Reference Number Input Field & Receipt Upload -->
                <div class="space-y-4 pt-2">
                    <div>
                        <label for="paymentReference" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                            Transaction / Reference Number <span class="text-lime-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <input 
                                wire:model="paymentReference" 
                                type="text" 
                                id="paymentReference" 
                                placeholder="e.g. 1002 4920 1842 or MP20260920..." 
                                class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-slate-700 rounded-xl text-white font-mono text-sm focus:outline-none focus:border-lime-400 focus:ring-1 focus:ring-lime-400 transition"
                            >
                        </div>
                        @error('paymentReference')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1">
                            Upload Payment Screenshot / Receipt (Optional)
                        </label>
                        <input 
                            wire:model="receiptUpload" 
                            type="file" 
                            accept="image/*" 
                            class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-slate-200 hover:file:bg-slate-700 cursor-pointer"
                        >
                        @error('receiptUpload')
                            <span class="text-xs text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <button wire:click="previousStep" type="button" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-semibold rounded-xl text-sm transition">
                    Back
                </button>
                <button wire:click="submitRegistration" type="button" class="inline-flex items-center gap-2 px-7 py-3 bg-gradient-to-r from-lime-400 to-emerald-400 hover:from-lime-300 hover:to-emerald-300 text-slate-950 font-extrabold rounded-xl transition shadow-lg shadow-lime-400/25 hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    <span>Submit Registration & Payment ({{ $tournament->formatted_entry_fee }})</span>
                </button>
            </div>
        </div>
    @endif

    <!-- STEP 4: Success Screen -->
    @if($currentStep === 4)
        <div class="text-center py-6 space-y-5">
            <div class="w-16 h-16 bg-lime-500/20 text-lime-400 border border-lime-500/30 rounded-full flex items-center justify-center mx-auto shadow-xl shadow-lime-500/20 animate-bounce">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            </div>

            <div>
                <h3 class="text-2xl font-black text-white">Registration Submitted!</h3>
                <p class="text-sm text-slate-400 max-w-md mx-auto mt-2">
                    Your registration for <span class="text-lime-400 font-bold">{{ $tournament->name }}</span> has been received.
                </p>
            </div>

            <!-- Payment Verification Status Callout -->
            @if($completedRegistration)
                <div class="p-4 bg-slate-950 border border-slate-800 rounded-2xl max-w-md mx-auto text-left space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400">Payment Status:</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            <span>Pending Admin Verification</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs pt-1 border-t border-slate-800/80">
                        <span class="text-slate-400">Reference No.:</span>
                        <span class="font-mono font-bold text-white">{{ $completedRegistration->payment_reference }}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-400">Amount:</span>
                        <span class="font-bold text-lime-400">{{ $tournament->formatted_entry_fee }}</span>
                    </div>
                    <p class="text-[11px] text-slate-500 pt-1">
                        The tournament director will review your transaction details and confirm your seeding status.
                    </p>
                </div>
            @endif

            @if($this->isDoubles())
                <div class="p-4 bg-purple-500/10 border border-purple-500/20 rounded-xl text-left max-w-md mx-auto text-xs text-purple-300 space-y-1">
                    <span class="font-bold uppercase tracking-wider block text-purple-400">Team Partner Notification Dispatched</span>
                    <p>
                        A team invite notification has been generated for <strong class="text-white">{{ $partnerEmail }}</strong>. Once they accept via their dashboard, your team will be confirmed for bracket seeding!
                    </p>
                </div>
            @endif

            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-3 bg-lime-400 hover:bg-lime-300 text-slate-950 font-bold rounded-xl text-sm transition shadow-lg shadow-lime-400/20">
                    Go to Player Dashboard
                </a>
                <a href="{{ route('tournaments.bracket', $tournament) }}" class="w-full sm:w-auto px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-semibold rounded-xl text-sm transition">
                    View Live Bracket
                </a>
            </div>
        </div>
    @endif
</div>
