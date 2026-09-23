<?php

namespace App\Livewire;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class InteractiveBracket extends Component
{
    public Tournament $tournament;
    public string $selectedCategory = 'Mens Single';
    public ?int $selectedMatchId = null;
    public ?TournamentMatch $activeModalMatch = null;

    // Score Entry & Dispute Resolution Modal
    public bool $showScoreModal = false;
    public ?TournamentMatch $editingMatch = null;
    public int $team1Set1 = 11;
    public int $team2Set1 = 8;
    public int $team1Set2 = 11;
    public int $team2Set2 = 9;
    public int $team1Set3 = 0;
    public int $team2Set3 = 0;
    public ?int $overrideWinnerId = null;
    public string $matchStatus = 'completed'; // completed, in_progress, disputed, scheduled
    public string $courtNumber = '';
    public string $scheduledTime = '';
    public string $adminFeedbackMessage = '';

    private function isAdmin(): bool
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        return $user && $user->isAdmin();
    }

    public function mount(Tournament $tournament): void
    {
        $this->tournament = $tournament;

        // Default category to first category with matches or registrations
        $firstMatch = TournamentMatch::where('tournament_id', $tournament->id)->first();
        if ($firstMatch) {
            $this->selectedCategory = $firstMatch->category;
        }
    }

    public function setCategory(string $category): void
    {
        $this->selectedCategory = $category;
        $this->selectedMatchId = null;
        $this->activeModalMatch = null;
        $this->showScoreModal = false;
        $this->editingMatch = null;
    }

    public function viewMatch(int $matchId): void
    {
        $this->selectedMatchId = $matchId;
        $this->activeModalMatch = TournamentMatch::with(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner'])->find($matchId);
    }

    public function closeModal(): void
    {
        $this->selectedMatchId = null;
        $this->activeModalMatch = null;
    }

    public function openScoreModal(int $matchId): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        $match = TournamentMatch::with(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner'])->findOrFail($matchId);
        $this->editingMatch = $match;
        $this->matchStatus = $match->status;
        $this->overrideWinnerId = $match->winner_id;
        $this->courtNumber = $match->court_number ?? '';
        $this->scheduledTime = $match->scheduled_time ? $match->scheduled_time->format('Y-m-d\TH:i') : '';

        $scores = $match->set_scores ?? [];
        $this->team1Set1 = (int)($scores[0]['team1'] ?? 11);
        $this->team2Set1 = (int)($scores[0]['team2'] ?? 8);
        $this->team1Set2 = (int)($scores[1]['team1'] ?? 9);
        $this->team2Set2 = (int)($scores[1]['team2'] ?? 11);
        $this->team1Set3 = (int)($scores[2]['team1'] ?? 0);
        $this->team2Set3 = (int)($scores[2]['team2'] ?? 0);

        $this->closeModal();
        $this->showScoreModal = true;
    }

    public function closeScoreModal(): void
    {
        $this->showScoreModal = false;
        $this->editingMatch = null;
    }

    public function updateCourt(int $matchId, string $courtNumber): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        $match = TournamentMatch::find($matchId);
        if ($match) {
            $match->update(['court_number' => $courtNumber]);
            $this->adminFeedbackMessage = "Court updated for Match #{$match->match_number}.";
        }
    }

    public function saveMatchScore(): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        if (!$this->editingMatch) {
            return;
        }

        $this->validate([
            'team1Set1' => 'required|integer|min:0|max:50',
            'team2Set1' => 'required|integer|min:0|max:50',
            'team1Set2' => 'required|integer|min:0|max:50',
            'team2Set2' => 'required|integer|min:0|max:50',
            'team1Set3' => 'nullable|integer|min:0|max:50',
            'team2Set3' => 'nullable|integer|min:0|max:50',
            'matchStatus' => 'required|in:scheduled,in_progress,completed,disputed',
        ]);

        $sets = [
            ['team1' => $this->team1Set1, 'team2' => $this->team2Set1],
            ['team1' => $this->team1Set2, 'team2' => $this->team2Set2],
        ];

        if ($this->team1Set3 > 0 || $this->team2Set3 > 0) {
            $sets[] = ['team1' => $this->team1Set3, 'team2' => $this->team2Set3];
        }

        // Determine winner based on sets won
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
        if (!empty($this->courtNumber)) {
            $this->editingMatch->court_number = $this->courtNumber;
        }
        if (!empty($this->scheduledTime)) {
            $this->editingMatch->scheduled_time = $this->scheduledTime;
        }

        // Saving triggers TournamentMatchObserver to recalculate ratings & advance next round
        $this->editingMatch->save();

        $winnerReg = $winnerId ? ($this->editingMatch->winner ? $this->editingMatch->winner->team_name : 'Winner confirmed') : 'Match recorded';
        $this->adminFeedbackMessage = "Match #{$this->editingMatch->match_number} score saved! Result: {$winnerReg}. Ratings & bracket progression updated.";

        $this->closeScoreModal();
    }

    public function resolveDispute(int $matchId, int $winnerTeamId): void
    {
        if (!$this->isAdmin()) {
            return;
        }

        $match = TournamentMatch::findOrFail($matchId);
        $match->status = 'completed';
        $match->winner_id = $winnerTeamId;
        $match->save();

        $this->adminFeedbackMessage = "Dispute resolved for Match #{$match->match_number}. Winner recorded and advanced to next round!";
        $this->closeScoreModal();
    }

    public function render()
    {
        // Fetch categories enabled for this tournament
        $categories = $this->tournament->categories_list;

        if (!in_array($this->selectedCategory, $categories) && !empty($categories)) {
            $this->selectedCategory = $categories[0];
        }

        // Fetch matches for the active category grouped by round
        $matches = TournamentMatch::where('tournament_id', $this->tournament->id)
            ->where('category', $this->selectedCategory)
            ->with(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner'])
            ->orderBy('bracket_round')
            ->orderBy('match_number')
            ->get()
            ->groupBy('bracket_round');

        return view('livewire.interactive-bracket', [
            'categories' => $categories,
            'rounds' => $matches,
        ]);
    }
}
