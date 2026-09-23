<?php

namespace App\Livewire\Admin;

use App\Jobs\GenerateTournamentBracketJob;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class TournamentControlPanel extends Component
{
    use WithFileUploads;

    public ?int $selectedTournamentId = null;
    public string $selectedCategory = 'Mens Single';
    public string $seedingStrategy = 'rank'; // 'rank' or 'random'

    // Payment & QR Code Management
    public $qrCodeUpload = null;
    public float $entryFee = 1500.00;
    public string $paymentInstructions = 'Scan the QR code using GCash, Maya, or any QRPh app and input your reference number.';
    public bool $showPaymentModal = false;

    // Score Entry & Resolution Modal
    public bool $showScoreModal = false;
    public ?TournamentMatch $editingMatch = null;
    public int $team1Set1 = 0;
    public int $team2Set1 = 0;
    public int $team1Set2 = 0;
    public int $team2Set2 = 0;
    public int $team1Set3 = 0;
    public int $team2Set3 = 0;
    public ?int $overrideWinnerId = null;
    public string $matchStatus = 'completed'; // completed, in_progress, disputed
    
    // Edit Match Modal
    public bool $showEditMatchModal = false;
    public string $courtNumber = '';
    public string $scheduledTime = '';

    // Seed Override Tool
    public bool $showSeedModal = false;
    public ?int $swapTeam1Id = null;
    public ?int $swapTeam2Id = null;

    // Create Tournament Modal
    public bool $showCreateTournamentModal = false;
    public string $newTournamentName = '';
    public string $newTournamentDesc = '';
    public string $newTournamentLocation = 'Pickleball Center Courts';
    public string $newTournamentStartDate = '';
    public string $newTournamentEndDate = '';
    public float $newTournamentEntryFee = 1500.00;
    public int $newTournamentMaxParticipants = 24;
    public array $newTournamentCategories = ['Mens Single', 'Womens Single', 'Mens Double', 'Womens Double', 'Mixed'];

    // Edit Categories & Capacity Modal
    public bool $showEditCategoriesModal = false;
    public array $editingCategories = [];
    public int $maxParticipants = 24;

    // Payment Review & Verification Hub
    public bool $showAllPaymentsModal = false;
    public string $paymentFilter = 'all'; // all, pending, paid, rejected
    public string $paymentCategoryFilter = 'all';
    public ?int $reviewingRegistrationId = null;
    public bool $showPaymentReviewModal = false;
    public ?string $zoomReceiptUrl = null;

    // Admin Add Player / Override
    public bool $showAddPlayerModal = false;
    public string $addPlayerCategory = 'Mens Single';
    public string $addPlayer1Email = '';
    public string $addPlayer1Name = '';
    public string $addPlayer2Email = '';
    public string $addPlayer2Name = '';
    public string $addPlayerPaymentStatus = 'waived'; // paid, pending, waived
    public bool $addPlayerBypassCapacity = false;

    public string $adminMessage = '';

    public function mount(): void
    {
        $first = Tournament::latest()->first();
        if ($first) {
            $this->selectedTournamentId = $first->id;
            $this->loadTournamentPaymentSettings($first);
            if (!in_array($this->selectedCategory, $first->categories_list)) {
                $this->selectedCategory = $first->categories_list[0] ?? 'Mens Single';
            }
        }
        $this->newTournamentStartDate = now()->addDays(7)->format('Y-m-d');
        $this->newTournamentEndDate = now()->addDays(9)->format('Y-m-d');
    }

    public function updatedSelectedTournamentId(): void
    {
        $this->adminMessage = '';
        if ($this->selectedTournamentId) {
            $t = Tournament::find($this->selectedTournamentId);
            if ($t) {
                $this->loadTournamentPaymentSettings($t);
                if (!in_array($this->selectedCategory, $t->categories_list)) {
                    $this->selectedCategory = $t->categories_list[0] ?? 'Mens Single';
                }
            }
        }
    }

    public function toggleNewCategory(string $category): void
    {
        if (in_array($category, $this->newTournamentCategories)) {
            $this->newTournamentCategories = array_values(array_diff($this->newTournamentCategories, [$category]));
        } else {
            $this->newTournamentCategories[] = $category;
        }
    }

    public function selectAllNewCategories(): void
    {
        $this->newTournamentCategories = array_keys(Tournament::allAvailableCategories());
    }

    public function clearAllNewCategories(): void
    {
        $this->newTournamentCategories = [];
    }

    public function openEditCategoriesModal(): void
    {
        if (!$this->selectedTournamentId) return;
        $t = Tournament::find($this->selectedTournamentId);
        if ($t) {
            $this->editingCategories = $t->categories_list;
            $this->showEditCategoriesModal = true;
        }
    }

    public function toggleEditCategory(string $category): void
    {
        if (in_array($category, $this->editingCategories)) {
            $this->editingCategories = array_values(array_diff($this->editingCategories, [$category]));
        } else {
            $this->editingCategories[] = $category;
        }
    }

    public function saveTournamentCategories(): void
    {
        if (empty($this->editingCategories)) {
            $this->addError('editingCategories', 'At least one event category must be selected.');
            return;
        }

        $tournament = Tournament::findOrFail($this->selectedTournamentId);
        $tournament->categories = array_values($this->editingCategories);
        $tournament->save();

        if (!in_array($this->selectedCategory, $tournament->categories_list)) {
            $this->selectedCategory = $tournament->categories_list[0] ?? 'Mens Single';
        }

        $this->showEditCategoriesModal = false;
        $this->adminMessage = "Event categories updated successfully for '{$tournament->name}'!";
    }

    protected function loadTournamentPaymentSettings(Tournament $t): void
    {
        $this->entryFee = $t->entry_fee ?? 1500.00;
        $this->maxParticipants = $t->max_participants ?? 24;
        $this->paymentInstructions = $t->payment_instructions ?? 'Scan the QR code using GCash, Maya, or any QRPh app and input your reference number.';
    }

    public function savePaymentSettings(): void
    {
        $this->validate([
            'entryFee' => 'required|numeric|min:0',
            'maxParticipants' => 'required|integer|min:2|max:512',
            'qrCodeUpload' => 'nullable|image|max:3072',
            'paymentInstructions' => 'nullable|string|max:1000',
        ]);

        $tournament = Tournament::findOrFail($this->selectedTournamentId);
        $tournament->entry_fee = $this->entryFee;
        $tournament->max_participants = $this->maxParticipants;
        $tournament->payment_instructions = $this->paymentInstructions;

        if ($this->qrCodeUpload) {
            $path = $this->qrCodeUpload->store('qr-codes', 'public');
            $tournament->payment_qr_code = $path;
            $this->qrCodeUpload = null;
        }

        $tournament->save();
        $this->showPaymentModal = false;
        $this->adminMessage = "Tournament settings (₱" . number_format($this->entryFee, 2) . ", {$this->maxParticipants} teams max capacity) updated successfully!";
    }

    public function togglePaymentStatus(int $registrationId, string $status): void
    {
        $reg = Registration::findOrFail($registrationId);
        $reg->payment_status = $status;
        $reg->save();
        $this->adminMessage = "Payment status for {$reg->team_name} updated to " . strtoupper($status) . ".";
    }

    public function openAllPaymentsModal(): void
    {
        $this->showAllPaymentsModal = true;
    }

    public function closeAllPaymentsModal(): void
    {
        $this->showAllPaymentsModal = false;
    }

    public function openReviewModal(int $registrationId): void
    {
        $this->reviewingRegistrationId = $registrationId;
        $this->showPaymentReviewModal = true;
        $this->zoomReceiptUrl = null;
    }

    public function closeReviewModal(): void
    {
        $this->showPaymentReviewModal = false;
        $this->reviewingRegistrationId = null;
        $this->zoomReceiptUrl = null;
    }

    public function approveRegistration(int $registrationId): void
    {
        $reg = Registration::with(['player1', 'player2'])->findOrFail($registrationId);
        $reg->payment_status = 'paid';
        $reg->save();

        $this->adminMessage = "Payment APPROVED for {$reg->team_name} ({$reg->category})! Registration confirmed.";
    }

    public function rejectRegistration(int $registrationId): void
    {
        $reg = Registration::with(['player1', 'player2'])->findOrFail($registrationId);
        $reg->payment_status = 'rejected';
        $reg->save();

        $this->adminMessage = "Payment marked as REJECTED for {$reg->team_name}.";
    }

    public function markPaymentPending(int $registrationId): void
    {
        $reg = Registration::with(['player1', 'player2'])->findOrFail($registrationId);
        $reg->payment_status = 'pending';
        $reg->save();

        $this->adminMessage = "Payment status reset to PENDING for {$reg->team_name}.";
    }

    public function triggerBracketGeneration(): void
    {
        if (!$this->selectedTournamentId) {
            return;
        }

        $tournament = Tournament::findOrFail($this->selectedTournamentId);

        // Dispatch queued bracket generation job (also handle directly for immediate admin feedback)
        $job = new GenerateTournamentBracketJob(
            $tournament->id,
            $this->seedingStrategy,
            $this->selectedCategory
        );

        // Execute job directly to ensure instant reaction in admin UI
        $job->handle();

        $this->adminMessage = "Single-elimination brackets generated successfully for {$tournament->name} ({$this->selectedCategory}) using {$this->seedingStrategy} seeding!";
    }

    public function setTournamentStatus(string $status): void
    {
        $tournament = Tournament::findOrFail($this->selectedTournamentId);
        $tournament->status = $status;
        $tournament->save();
        $this->adminMessage = "Tournament status updated to {$tournament->status_label}.";
    }

    public function openScoreModal(int $matchId): void
    {
        $match = TournamentMatch::with(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2'])->findOrFail($matchId);
        $this->editingMatch = $match;
        $this->matchStatus = $match->status;
        $this->overrideWinnerId = $match->winner_id;

        $scores = $match->set_scores ?? [];
        $this->team1Set1 = (int)($scores[0]['team1'] ?? 11);
        $this->team2Set1 = (int)($scores[0]['team2'] ?? 8);
        $this->team1Set2 = (int)($scores[1]['team1'] ?? 9);
        $this->team2Set2 = (int)($scores[1]['team2'] ?? 11);
        $this->team1Set3 = (int)($scores[2]['team1'] ?? 11);
        $this->team2Set3 = (int)($scores[2]['team2'] ?? 7);

        $this->showScoreModal = true;
    }

    public function closeScoreModal(): void
    {
        $this->showScoreModal = false;
        $this->editingMatch = null;
    }

    public function openEditMatchModal(int $matchId): void
    {
        $match = TournamentMatch::findOrFail($matchId);
        $this->editingMatch = $match;
        $this->courtNumber = $match->court_number ?? '';
        $this->scheduledTime = $match->scheduled_time ? Carbon::parse($match->scheduled_time)->format('Y-m-d\TH:i') : '';
        $this->matchStatus = $match->status;
        $this->showEditMatchModal = true;
    }

    public function closeEditMatchModal(): void
    {
        $this->showEditMatchModal = false;
        $this->editingMatch = null;
    }

    public function saveMatchDetails(): void
    {
        if (!$this->editingMatch) return;

        $this->editingMatch->court_number = $this->courtNumber;
        $this->editingMatch->scheduled_time = $this->scheduledTime ? Carbon::parse($this->scheduledTime) : null;
        $this->editingMatch->status = $this->matchStatus;
        $this->editingMatch->save();

        $this->adminMessage = "Match #{$this->editingMatch->match_number} details updated!";
        $this->closeEditMatchModal();
    }

    public function saveMatchScore(): void
    {
        if (!$this->editingMatch) {
            return;
        }

        $sets = [
            ['team1' => $this->team1Set1, 'team2' => $this->team2Set1],
            ['team1' => $this->team1Set2, 'team2' => $this->team2Set2],
        ];

        if ($this->team1Set3 > 0 || $this->team2Set3 > 0) {
            $sets[] = ['team1' => $this->team1Set3, 'team2' => $this->team2Set3];
        }

        // Determine winner
        $team1SetsWon = 0;
        $team2SetsWon = 0;
        foreach ($sets as $set) {
            if ($set['team1'] > $set['team2']) $team1SetsWon++;
            if ($set['team2'] > $set['team1']) $team2SetsWon++;
        }

        $winnerId = $this->overrideWinnerId;
        if (!$winnerId && $this->matchStatus === 'completed') {
            if ($team1SetsWon > $team2SetsWon) {
                $winnerId = $this->editingMatch->team1_id;
            } elseif ($team2SetsWon > $team1SetsWon) {
                $winnerId = $this->editingMatch->team2_id;
            }
        }

        $this->editingMatch->set_scores = $sets;
        $this->editingMatch->status = $this->matchStatus;
        $this->editingMatch->winner_id = $winnerId;
        // Saving triggers TournamentMatchObserver to recalculate ratings & advance next round
        $this->editingMatch->save();

        $this->adminMessage = "Match #{$this->editingMatch->match_number} score saved! Real-time rankings and bracket progression updated.";
        $this->closeScoreModal();
    }

    public function openSeedModal(): void
    {
        $this->showSeedModal = true;
    }

    public function closeSeedModal(): void
    {
        $this->showSeedModal = false;
        $this->swapTeam1Id = null;
        $this->swapTeam2Id = null;
    }

    public function swapSeeds(): void
    {
        if (!$this->swapTeam1Id || !$this->swapTeam2Id || $this->swapTeam1Id === $this->swapTeam2Id) {
            return;
        }

        $reg1 = Registration::find($this->swapTeam1Id);
        $reg2 = Registration::find($this->swapTeam2Id);

        if ($reg1 && $reg2) {
            $seed1 = $reg1->seed;
            $seed2 = $reg2->seed;

            $reg1->seed = $seed2;
            $reg2->seed = $seed1;
            $reg1->save();
            $reg2->save();

            // Update Round 1 match allocations if already assigned
            $matches = TournamentMatch::where('tournament_id', $this->selectedTournamentId)
                ->where('category', $this->selectedCategory)
                ->where('bracket_round', 1)
                ->get();

            foreach ($matches as $match) {
                if ($match->team1_id === $reg1->id) $match->team1_id = $reg2->id;
                elseif ($match->team1_id === $reg2->id) $match->team1_id = $reg1->id;

                if ($match->team2_id === $reg1->id) $match->team2_id = $reg2->id;
                elseif ($match->team2_id === $reg2->id) $match->team2_id = $reg1->id;

                $match->saveQuietly();
            }

            $this->adminMessage = "Seeds swapped successfully between {$reg1->team_name} and {$reg2->team_name}!";
            $this->closeSeedModal();
        }
    }

    public function openAddPlayerModal(): void
    {
        $this->showAddPlayerModal = true;
        $this->addPlayerCategory = $this->selectedCategory;
        $this->addPlayer1Email = '';
        $this->addPlayer1Name = '';
        $this->addPlayer2Email = '';
        $this->addPlayer2Name = '';
        $this->addPlayerPaymentStatus = 'waived';
        $this->addPlayerBypassCapacity = false;
        $this->adminMessage = '';
    }

    public function isDoublesCategory(string $category): bool
    {
        return in_array($category, ['Mens Double', 'Womens Double', 'Mixed']);
    }

    public function adminAddPlayer(): void
    {
        $this->validate([
            'addPlayerCategory' => 'required|string',
            'addPlayer1Email' => 'required|email',
            'addPlayer1Name' => 'required|string|min:2',
            'addPlayerPaymentStatus' => 'required|in:pending,paid,waived',
        ]);

        $tournament = Tournament::find($this->selectedTournamentId);
        if (!$tournament) return;

        if (!$this->addPlayerBypassCapacity && $tournament->max_participants > 0 && $tournament->registrations()->count() >= $tournament->max_participants) {
            $this->adminMessage = "Error: Tournament is full. Toggle 'Bypass Capacity' to add anyway.";
            return;
        }

        // Get or Create Player 1
        $player1 = User::where('email', trim($this->addPlayer1Email))->first();
        if (!$player1) {
            $player1 = User::create([
                'name' => $this->addPlayer1Name,
                'email' => trim($this->addPlayer1Email),
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'player',
                'performance_rating' => 1200.00,
            ]);
        }

        $player2Id = null;
        $partnerStatus = 'confirmed'; // Admins auto-confirm

        if ($this->isDoublesCategory($this->addPlayerCategory)) {
            $this->validate([
                'addPlayer2Email' => 'required|email|different:addPlayer1Email',
                'addPlayer2Name' => 'required|string|min:2',
            ], [
                'addPlayer2Email.different' => 'Player 2 email must be different from Player 1.',
            ]);

            // Get or Create Player 2
            $player2 = User::where('email', trim($this->addPlayer2Email))->first();
            if (!$player2) {
                $player2 = User::create([
                    'name' => $this->addPlayer2Name,
                    'email' => trim($this->addPlayer2Email),
                    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                    'role' => 'player',
                    'performance_rating' => 1200.00,
                ]);
            }
            $player2Id = $player2->id;
        }

        // Create Registration
        Registration::create([
            'tournament_id' => $tournament->id,
            'category' => $this->addPlayerCategory,
            'player1_id' => $player1->id,
            'player2_id' => $player2Id,
            'payment_status' => $this->addPlayerPaymentStatus,
            'payment_reference' => $this->addPlayerPaymentStatus === 'waived' ? 'ADMIN_WAIVED' : 'ADMIN_ADDED',
            'partner_status' => $partnerStatus,
        ]);

        $this->showAddPlayerModal = false;
        $this->adminMessage = "Successfully added {$player1->name} to {$this->addPlayerCategory}.";
    }

    public function createTournament(): void
    {
        $this->validate([
            'newTournamentName' => 'required|min:3',
            'newTournamentStartDate' => 'required|date',
            'newTournamentEndDate' => 'required|date|after_or_equal:newTournamentStartDate',
            'newTournamentCategories' => 'required|array|min:1',
            'newTournamentEntryFee' => 'required|numeric|min:0',
            'newTournamentMaxParticipants' => 'required|integer|min:2|max:512',
        ]);

        $tournament = Tournament::create([
            'name' => $this->newTournamentName,
            'description' => $this->newTournamentDesc ?: 'Official sanctioned Pickleball League championship tournament.',
            'location' => $this->newTournamentLocation,
            'start_date' => $this->newTournamentStartDate,
            'end_date' => $this->newTournamentEndDate,
            'status' => 'registration_open',
            'entry_fee' => $this->newTournamentEntryFee,
            'max_participants' => $this->newTournamentMaxParticipants,
            'categories' => array_values($this->newTournamentCategories),
        ]);

        $this->selectedTournamentId = $tournament->id;
        $this->selectedCategory = $tournament->categories_list[0] ?? 'Mens Single';
        $this->showCreateTournamentModal = false;
        $this->newTournamentName = '';
        $this->newTournamentDesc = '';
        $this->newTournamentMaxParticipants = 24;
        $this->adminMessage = "Tournament '{$tournament->name}' created with max {$tournament->max_participants} teams/players and " . count($tournament->categories_list) . " categories!";
    }

    public function render()
    {
        $tournaments = Tournament::orderByDesc('start_date')->get();
        $selectedTournament = $this->selectedTournamentId ? Tournament::find($this->selectedTournamentId) : null;

        $registrations = collect();
        $matches = collect();
        $allTournamentRegistrations = collect();
        $pendingPaymentsCount = 0;
        $reviewingRegistration = null;

        $activeCategories = $selectedTournament 
            ? $selectedTournament->categories_list 
            : ['Mens Single', 'Womens Single', 'Mens Double', 'Womens Double', 'Mixed'];

        if ($selectedTournament) {
            $registrations = Registration::where('tournament_id', $selectedTournament->id)
                ->where('category', $this->selectedCategory)
                ->with(['player1', 'player2'])
                ->orderBy('seed')
                ->get();

            $matches = TournamentMatch::where('tournament_id', $selectedTournament->id)
                ->where('category', $this->selectedCategory)
                ->with(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner'])
                ->orderBy('bracket_round')
                ->orderBy('match_number')
                ->get();

            $pendingPaymentsCount = Registration::where('tournament_id', $selectedTournament->id)
                ->where('payment_status', 'pending')
                ->count();

            $allTournamentRegistrations = Registration::where('tournament_id', $selectedTournament->id)
                ->with(['player1', 'player2', 'tournament'])
                ->when($this->paymentFilter !== 'all', fn($q) => $q->where('payment_status', $this->paymentFilter))
                ->when($this->paymentCategoryFilter !== 'all', fn($q) => $q->where('category', $this->paymentCategoryFilter))
                ->orderByRaw("CASE WHEN payment_status = 'pending' THEN 0 WHEN payment_status = 'rejected' THEN 1 ELSE 2 END")
                ->orderByDesc('created_at')
                ->get();
        }

        if ($this->reviewingRegistrationId) {
            $reviewingRegistration = Registration::with(['player1', 'player2', 'tournament'])->find($this->reviewingRegistrationId);
        }

        return view('livewire.admin.tournament-control-panel', [
            'tournaments' => $tournaments,
            'tournament' => $selectedTournament,
            'registrations' => $registrations,
            'matches' => $matches,
            'categories' => $activeCategories,
            'allAvailableCategories' => Tournament::allAvailableCategories(),
            'pendingPaymentsCount' => $pendingPaymentsCount,
            'allTournamentRegistrations' => $allTournamentRegistrations,
            'reviewingRegistration' => $reviewingRegistration,
        ]);
    }
}
