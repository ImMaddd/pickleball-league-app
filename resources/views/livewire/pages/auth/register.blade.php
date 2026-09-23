<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $agreeTerms = true;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'player';
        $validated['performance_rating'] = 1200.00;

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full max-w-4xl mx-auto my-6 animate-fadeIn" x-data="{ showPass: false, showConf: false }">
    <!-- Main Card Container with Glassmorphism -->
    <div class="bg-slate-900/95 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl grid grid-cols-1 lg:grid-cols-12">
        
        <!-- LEFT COLUMN: Brand Showcase & Athlete Benefits (Hidden on mobile, 5 cols on lg) -->
        <div class="hidden lg:flex lg:col-span-5 flex-col justify-between p-8 bg-gradient-to-b from-slate-950/90 via-slate-900 to-slate-950 border-r border-slate-800/80 relative overflow-hidden">
            <!-- Ambient Glow -->
            <div class="absolute -top-20 -left-20 w-48 h-48 bg-emerald-500/15 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 space-y-6">
                <!-- Registration Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-400/10 border border-emerald-400/30 text-emerald-400 text-xs font-black uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Athlete Registration</span>
                </div>

                <div>
                    <h2 class="text-2xl font-black text-white leading-tight">
                        Start Your Sanctioned <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-lime-400 via-emerald-400 to-cyan-400">Pickleball Career</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                        Join hundreds of rated players, enter premier tournaments, and claim your place on the official leaderboard.
                    </p>
                </div>

                <!-- Athlete Perks List -->
                <div class="space-y-3.5 pt-2">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-lime-400/10 text-lime-400 flex items-center justify-center shrink-0 mt-0.5 border border-lime-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Baseline 1200 Rating</h4>
                            <p class="text-[11px] text-slate-400">Start with a certified starting rating and climb the division standings.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-emerald-400/10 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Partner Team Invites</h4>
                            <p class="text-[11px] text-slate-400">Invite and link doubles partners seamlessly by email address.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-cyan-400/10 text-cyan-400 flex items-center justify-center shrink-0 mt-0.5 border border-cyan-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Verified Event Entries</h4>
                            <p class="text-[11px] text-slate-400">1-click GCash/Maya QR checkouts with receipt tracking.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Badge -->
            <div class="relative z-10 mt-8 p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-lime-400/20 text-lime-400 flex items-center justify-center font-black text-sm">
                    ✓
                </div>
                <div>
                    <h5 class="text-xs font-bold text-white">Official Sanctioned Guarantee</h5>
                    <p class="text-[10px] text-slate-400">Fair seeding, transparent brackets, and certified results.</p>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Registration Form (7 cols on lg) -->
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <!-- Top Tabs Switcher -->
                <div class="flex items-center justify-between border-b border-slate-800/80 pb-4 mb-6">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" wire:navigate class="px-3.5 py-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 text-xs font-semibold transition">
                            Sign In
                        </a>
                        <span class="px-3.5 py-1.5 rounded-xl bg-lime-400 text-slate-950 font-bold text-xs shadow-sm shadow-lime-400/20">
                            Create Account
                        </span>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium">Free Player Profile</span>
                </div>

                <!-- Form Header -->
                <div class="mb-6">
                    <h3 class="text-xl sm:text-2xl font-black text-white">Create Your Athlete Profile</h3>
                    <p class="text-xs text-slate-400 mt-1">Enter your details to register for tournaments and view live brackets.</p>
                </div>

                <!-- Registration Form -->
                <form wire:submit="register" class="space-y-4">
                    <!-- Full Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-300 mb-1.5">
                            Full Name <span class="text-lime-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </div>
                            <input 
                                wire:model="name" 
                                id="name" 
                                type="text" 
                                name="name" 
                                required 
                                autofocus 
                                autocomplete="name"
                                placeholder="e.g. Alex Morgan"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-300 mb-1.5">
                            Email Address <span class="text-lime-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                            </div>
                            <input 
                                wire:model="email" 
                                id="email" 
                                type="email" 
                                name="email" 
                                required 
                                autocomplete="username"
                                placeholder="alex@example.com"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- Password & Confirmation Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-300 mb-1.5">
                                Password <span class="text-lime-400">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                </div>
                                <input 
                                    wire:model="password" 
                                    id="password" 
                                    :type="showPass ? 'text' : 'password'" 
                                    name="password" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="Min. 8 chars"
                                    class="w-full pl-10 pr-10 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                                >
                                <button 
                                    type="button" 
                                    @click="showPass = !showPass" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-300 transition"
                                >
                                    <svg x-show="!showPass" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-show="showPass" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-400" />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-300 mb-1.5">
                                Confirm Password <span class="text-lime-400">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </div>
                                <input 
                                    wire:model="password_confirmation" 
                                    id="password_confirmation" 
                                    :type="showConf ? 'text' : 'password'" 
                                    name="password_confirmation" 
                                    required 
                                    autocomplete="new-password"
                                    placeholder="Repeat password"
                                    class="w-full pl-10 pr-10 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                                >
                                <button 
                                    type="button" 
                                    @click="showConf = !showConf" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-300 transition"
                                >
                                    <svg x-show="!showConf" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg x-show="showConf" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-400" />
                        </div>
                    </div>

                    <!-- Terms Agreement Checkbox -->
                    <div class="pt-1">
                        <label class="inline-flex items-start cursor-pointer">
                            <input 
                                type="checkbox" 
                                wire:model="agreeTerms" 
                                required
                                checked
                                class="w-4 h-4 mt-0.5 rounded bg-slate-950 border-slate-700 text-lime-400 focus:ring-lime-400 focus:ring-offset-slate-900"
                            >
                            <span class="ms-2 text-[11px] text-slate-400 leading-snug">
                                I agree to the <strong class="text-slate-200">Official Tournament Rules</strong>, League Code of Conduct, and Fair Play seeding standards.
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            class="w-full py-3 px-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black text-xs uppercase tracking-wider rounded-xl transition shadow-lg shadow-lime-400/25 flex items-center justify-center gap-2 group"
                        >
                            <span wire:loading.remove wire:target="register">Create Player Profile & Enter Arena</span>
                            <span wire:loading wire:target="register">Creating Account...</span>
                            <svg wire:loading.remove wire:target="register" class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer / Login Switcher -->
            <div class="mt-6 pt-4 border-t border-slate-800 text-center">
                <p class="text-xs text-slate-400">
                    Already have an account? 
                    <a href="{{ route('login') }}" wire:navigate class="font-bold text-lime-400 hover:underline">
                        Sign In Here
                    </a>
                </p>
            </div>
        </div>

    </div>
</div>
