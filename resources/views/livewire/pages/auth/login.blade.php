<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function fillDemoCredentials(string $role): void
    {
        if ($role === 'admin') {
            $this->form->email = 'admin@pickleball.test';
            $this->form->password = 'password123';
        } else {
            $this->form->email = 'marcus@pickleball.test';
            $this->form->password = 'password123';
        }
    }

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = auth()->user();
        if ($user && $user->isAdmin()) {
            $this->redirectIntended(default: route('admin.index', absolute: false), navigate: true);
            return;
        }

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full max-w-4xl mx-auto my-6 animate-fadeIn" x-data="{ showPassword: false }">
    <!-- Main Card Container with Glassmorphism -->
    <div class="bg-slate-900/95 border border-slate-800 rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl grid grid-cols-1 lg:grid-cols-12">
        
        <!-- LEFT COLUMN: Brand Showcase & Athlete Arena (Hidden on mobile, 5 cols on lg) -->
        <div class="hidden lg:flex lg:col-span-5 flex-col justify-between p-8 bg-gradient-to-b from-slate-950/90 via-slate-900 to-slate-950 border-r border-slate-800/80 relative overflow-hidden">
            <!-- Glow effect -->
            <div class="absolute -top-20 -left-20 w-48 h-48 bg-lime-500/15 rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10 space-y-6">
                <!-- Portal Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-lime-400/10 border border-lime-400/30 text-lime-400 text-xs font-black uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-lime-400 animate-ping"></span>
                    <span>Athlete & Director Access</span>
                </div>

                <div>
                    <h2 class="text-2xl font-black text-white leading-tight">
                        Powering Championship <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-lime-400 to-emerald-400">Pickleball Excellence</span>
                    </h2>
                    <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                        Access real-time tournament brackets, live court scoreboards, and official performance ratings.
                    </p>
                </div>

                <!-- Feature Points -->
                <div class="space-y-3.5 pt-2">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-lime-400/10 text-lime-400 flex items-center justify-center shrink-0 mt-0.5 border border-lime-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Live Real-Time Progression</h4>
                            <p class="text-[11px] text-slate-400">Interactive bracket boards update instantly as sets conclude.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-cyan-400/10 text-cyan-400 flex items-center justify-center shrink-0 mt-0.5 border border-cyan-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Dynamic Performance Ratings</h4>
                            <p class="text-[11px] text-slate-400">Automated Elo algorithm recalculates player skill after every sanctioned game.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-amber-400/10 text-amber-400 flex items-center justify-center shrink-0 mt-0.5 border border-amber-400/20">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-white">Verified Director Check-In</h4>
                            <p class="text-[11px] text-slate-400">Direct GCash & Maya QR payment approvals with roster lock controls.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mini League Quote Card -->
            <div class="relative z-10 mt-8 p-3.5 rounded-2xl bg-slate-900/80 border border-slate-800">
                <p class="text-[11px] italic text-slate-300">
                    "Every point counts, every rally shapes your rating. The standard platform for competitive pickleball."
                </p>
                <div class="flex items-center gap-2 mt-2 pt-2 border-t border-slate-800/60">
                    <span class="w-5 h-5 rounded-full bg-lime-400 text-slate-950 font-black text-[9px] flex items-center justify-center">PL</span>
                    <span class="text-[10px] font-bold text-slate-400">Official Sanctioned League Portal</span>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Authentication Form (7 cols on lg) -->
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <!-- Top Tabs Switcher -->
                <div class="flex items-center justify-between border-b border-slate-800/80 pb-4 mb-6">
                    <div class="flex items-center gap-2">
                        <span class="px-3.5 py-1.5 rounded-xl bg-lime-400 text-slate-950 font-bold text-xs shadow-sm shadow-lime-400/20">
                            Sign In
                        </span>
                        <a href="{{ route('register') }}" wire:navigate class="px-3.5 py-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 text-xs font-semibold transition">
                            Create Account
                        </a>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium">Safe & Secure SSL</span>
                </div>

                <!-- Form Header -->
                <div class="mb-6">
                    <h3 class="text-xl sm:text-2xl font-black text-white">Sign In to Your Account</h3>
                    <p class="text-xs text-slate-400 mt-1">Enter your registered email address and password to continue.</p>
                </div>

                <!-- Quick Demo Access Bar (Ultra user-friendly for testing/evaluating) -->
                <div class="mb-5 p-3 rounded-2xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        <span class="text-[11px] font-bold text-slate-300">Quick Demo Access:</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button 
                            type="button" 
                            wire:click="fillDemoCredentials('admin')" 
                            class="px-2.5 py-1 rounded-lg bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-amber-300 font-bold text-[10px] transition"
                        >
                            Director (Admin)
                        </button>
                        <button 
                            type="button" 
                            wire:click="fillDemoCredentials('player')" 
                            class="px-2.5 py-1 rounded-lg bg-lime-500/10 hover:bg-lime-500/20 border border-lime-500/30 text-lime-300 font-bold text-[10px] transition"
                        >
                            Pro Player
                        </button>
                    </div>
                </div>

                <!-- Session Status Message -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Login Form -->
                <form wire:submit="login" class="space-y-4">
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
                                wire:model="form.email" 
                                id="email" 
                                type="email" 
                                name="email" 
                                required 
                                autofocus 
                                autocomplete="username"
                                placeholder="name@example.com"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                            >
                        </div>
                        <x-input-error :messages="$errors->get('form.email')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-300">
                                Password <span class="text-lime-400">*</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-[11px] font-semibold text-lime-400 hover:underline" href="{{ route('password.request') }}" wire:navigate>
                                    Forgot password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            </div>
                            <input 
                                wire:model="form.password" 
                                id="password" 
                                :type="showPassword ? 'text' : 'password'" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full pl-10 pr-10 py-2.5 bg-slate-950 border border-slate-700 rounded-xl text-white text-xs placeholder-slate-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition"
                            >
                            <button 
                                type="button" 
                                @click="showPassword = !showPassword" 
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 transition"
                            >
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                <svg x-show="showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('form.password')" class="mt-1 text-xs text-red-400" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember" class="inline-flex items-center cursor-pointer">
                            <input 
                                wire:model="form.remember" 
                                id="remember" 
                                type="checkbox" 
                                class="w-4 h-4 rounded bg-slate-950 border-slate-700 text-lime-400 focus:ring-lime-400 focus:ring-offset-slate-900"
                            >
                            <span class="ms-2 text-xs text-slate-400">Keep me signed in on this device</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button 
                            type="submit" 
                            class="w-full py-3 px-4 bg-lime-400 hover:bg-lime-300 text-slate-950 font-black text-xs uppercase tracking-wider rounded-xl transition shadow-lg shadow-lime-400/25 flex items-center justify-center gap-2 group"
                        >
                            <span wire:loading.remove wire:target="login">Sign In to Player Arena</span>
                            <span wire:loading wire:target="login">Verifying Credentials...</span>
                            <svg wire:loading.remove wire:target="login" class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer / Register Switcher -->
            <div class="mt-6 pt-4 border-t border-slate-800 text-center">
                <p class="text-xs text-slate-400">
                    Don't have an athlete profile yet? 
                    <a href="{{ route('register') }}" wire:navigate class="font-bold text-lime-400 hover:underline">
                        Create Player Account
                    </a>
                </p>
            </div>
        </div>

    </div>
</div>
