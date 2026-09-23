<?php

namespace App\Livewire;

use App\Models\Registration;
use App\Models\Tournament;
use App\Models\User;
use App\Notifications\TeamPartnerInviteNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class TournamentRegistrationWizard extends Component
{
    use WithFileUploads;

    public Tournament $tournament;

    public int $currentStep = 1;
    public string $category = 'Mens Single';
    public string $partnerEmail = '';
    public string $partnerName = '';
    public ?User $foundPartner = null;

    // QR Payment fields
    public string $paymentReference = '';
    public $receiptUpload = null;

    public bool $isSuccess = false;
    public ?Registration $completedRegistration = null;

    public array $availableCategories = [
        'Mens Single' => [
            'label' => "Men's Singles",
            'type' => 'Singles',
            'desc' => '1 vs 1 tournament bracket for male players.',
            'icon' => 'user',
        ],
        'Womens Single' => [
            'label' => "Women's Singles",
            'type' => 'Singles',
            'desc' => '1 vs 1 tournament bracket for female players.',
            'icon' => 'user',
        ],
        'Mens Double' => [
            'label' => "Men's Doubles",
            'type' => 'Doubles',
            'desc' => '2 vs 2 tournament bracket for male duos.',
            'icon' => 'users',
        ],
        'Womens Double' => [
            'label' => "Women's Doubles",
            'type' => 'Doubles',
            'desc' => '2 vs 2 tournament bracket for female duos.',
            'icon' => 'users',
        ],
        'Mixed' => [
            'label' => 'Mixed Doubles',
            'type' => 'Doubles',
            'desc' => '2 vs 2 co-ed tournament bracket pairing male & female players.',
            'icon' => 'users',
        ],
    ];

    public function mount(Tournament $tournament): void
    {
        $this->tournament = $tournament;

        $activeCategoryKeys = $this->tournament->categories_list;
        $this->availableCategories = array_filter(
            $this->availableCategories,
            fn($key) => in_array($key, $activeCategoryKeys),
            ARRAY_FILTER_USE_KEY
        );

        if (!in_array($this->category, $activeCategoryKeys) && !empty($activeCategoryKeys)) {
            $this->category = $activeCategoryKeys[0];
        }
    }

    public function updatedPartnerEmail(): void
    {
        $this->validateOnly('partnerEmail', [
            'partnerEmail' => 'required|email|different:auth_user_email',
        ], [
            'partnerEmail.different' => 'You cannot select yourself as your doubles partner.',
        ]);

        $this->foundPartner = User::where('email', trim($this->partnerEmail))->first();
        if ($this->foundPartner) {
            $this->partnerName = $this->foundPartner->name;
        }
    }

    public function isDoubles(): bool
    {
        return in_array($this->category, ['Mens Double', 'Womens Double', 'Mixed']);
    }

    public function nextStep(): void
    {
        if ($this->currentStep === 1) {
            // Check overall tournament capacity limit
            if ($this->tournament->max_participants > 0 && $this->tournament->registrations()->count() >= $this->tournament->max_participants) {
                $this->addError('category', "This tournament has reached its maximum capacity of {$this->tournament->max_participants} teams/players.");
                return;
            }

            $allowed = implode(',', $this->tournament->categories_list);
            $this->validate([
                'category' => "required|in:{$allowed}",
            ], [
                'category.in' => 'The selected division is not offered in this tournament event.',
            ]);

            // Check if already registered in this category
            if (Auth::check()) {
                $existing = Registration::where('tournament_id', $this->tournament->id)
                    ->where('category', $this->category)
                    ->where(function ($q) {
                        $q->where('player1_id', Auth::id())
                          ->orWhere('player2_id', Auth::id());
                    })
                    ->first();

                if ($existing) {
                    $this->addError('category', 'You are already registered for this category in this tournament.');
                    return;
                }
            }

            $this->currentStep = 2;
            return;
        }

        if ($this->currentStep === 2) {
            if ($this->isDoubles()) {
                $this->validate([
                    'partnerEmail' => 'required|email',
                    'partnerName' => 'nullable|string|min:2',
                ]);

                if (Auth::check() && strtolower(trim($this->partnerEmail)) === strtolower(Auth::user()->email)) {
                    $this->addError('partnerEmail', 'You cannot enter your own email as partner.');
                    return;
                }
            }

            $this->currentStep = 3;
            return;
        }

        if ($this->currentStep === 3) {
            $this->validate([
                'paymentReference' => 'required|string|min:4|max:50',
                'receiptUpload' => 'nullable|image|max:3072',
            ], [
                'paymentReference.required' => 'Please enter the transaction / reference number after scanning the QR code.',
            ]);

            $this->submitRegistration();
        }
    }

    public function previousStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function submitRegistration(): void
    {
        if (!Auth::check()) {
            return;
        }

        if ($this->tournament->max_participants > 0 && $this->tournament->registrations()->count() >= $this->tournament->max_participants) {
            $this->addError('category', "This tournament has reached its maximum capacity of {$this->tournament->max_participants} teams/players.");
            $this->currentStep = 1;
            return;
        }

        $user = Auth::user();
        $partnerId = null;
        $partnerStatus = 'confirmed';

        if ($this->isDoubles()) {
            $partner = User::where('email', trim($this->partnerEmail))->first();

            if (!$partner) {
                // Provision a guest partner profile so they can accept invite
                $partner = User::create([
                    'name' => $this->partnerName ?: explode('@', $this->partnerEmail)[0],
                    'email' => trim($this->partnerEmail),
                    'password' => Hash::make('password123'),
                    'role' => 'player',
                    'performance_rating' => 1200.00,
                ]);
            }

            $partnerId = $partner->id;
            $partnerStatus = 'pending';
        }

        $receiptPath = null;
        if ($this->receiptUpload) {
            $receiptPath = $this->receiptUpload->store('receipts', 'public');
        }

        $registration = Registration::create([
            'tournament_id' => $this->tournament->id,
            'category' => $this->category,
            'player1_id' => $user->id,
            'player2_id' => $partnerId,
            'payment_status' => 'pending', // Pending Director verification
            'payment_reference' => trim($this->paymentReference),
            'payment_receipt' => $receiptPath,
            'partner_status' => $partnerStatus,
        ]);

        if ($this->isDoubles() && $partnerId) {
            $partner = User::find($partnerId);
            if ($partner) {
                $partner->notify(new TeamPartnerInviteNotification($registration, $user));
            }
        }

        $this->completedRegistration = $registration;
        $this->isSuccess = true;
        $this->currentStep = 4;
    }

    public function render()
    {
        return view('livewire.tournament-registration-wizard');
    }
}
