<?php

namespace App\Jobs;

use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateTournamentBracketJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tournamentId,
        public string $seedingStrategy = 'rank', // 'rank' or 'random'
        public ?string $specificCategory = null
    ) {}

    public function handle(): void
    {
        $tournament = Tournament::findOrFail($this->tournamentId);

        // 1. Close registration and activate tournament
        $tournament->status = 'active';
        $tournament->save();

        // 2. Identify categories to generate brackets for
        $categoriesQuery = Registration::where('tournament_id', $tournament->id);
        if ($this->specificCategory) {
            $categoriesQuery->where('category', $this->specificCategory);
        }
        $categories = $categoriesQuery->distinct()->pluck('category');

        foreach ($categories as $category) {
            $this->generateCategoryBracket($tournament, $category);
        }
    }

    protected function generateCategoryBracket(Tournament $tournament, string $category): void
    {
        // Delete existing incomplete matches for this tournament and category if regenerating
        TournamentMatch::where('tournament_id', $tournament->id)
            ->where('category', $category)
            ->delete();

        // Fetch eligible registrations
        $registrations = Registration::where('tournament_id', $tournament->id)
            ->where('category', $category)
            ->where('partner_status', 'confirmed')
            ->with(['player1', 'player2'])
            ->get();

        if ($registrations->count() < 2) {
            Log::info("Not enough teams to generate bracket for category: {$category}");
            return;
        }

        // Apply seeding strategy
        if ($this->seedingStrategy === 'rank') {
            $sorted = $registrations->sortByDesc(fn($reg) => $reg->average_rating)->values();
        } else {
            $sorted = $registrations->shuffle()->values();
        }

        // Assign seed numbers to registrations
        foreach ($sorted as $idx => $reg) {
            $reg->seed = $idx + 1;
            $reg->saveQuietly();
        }

        $numTeams = $sorted->count();
        // Determine bracket power of 2 (min 2, max 32)
        $bracketSize = 2;
        while ($bracketSize < $numTeams && $bracketSize < 32) {
            $bracketSize *= 2;
        }

        $totalRounds = (int)log($bracketSize, 2);

        // Generate seeded pairing positions for round 1
        $seedPairings = $this->getBracketSeedOrder($bracketSize);

        // Map seeds to actual registration instances (or null for byes)
        $seededSlots = [];
        for ($i = 0; $i < $bracketSize; $i++) {
            $seedNum = $seedPairings[$i];
            $seededSlots[] = $sorted->firstWhere('seed', $seedNum);
        }

        // Build bracket tree from Final (Round $totalRounds) backwards or Round 1 forwards
        // Structure: rounds[roundNumber][matchIndex] = TournamentMatch
        $matchGrid = [];
        $matchNumber = 1;
        $courts = ['Court 1', 'Court 2', 'Court 3', 'Center Court', 'Court 4', 'Court 5'];
        $baseDate = Carbon::parse($tournament->start_date)->setTime(9, 0, 0);

        // Create match nodes for every round
        for ($r = 1; $r <= $totalRounds; $r++) {
            $matchesInRound = $bracketSize / pow(2, $r);
            $matchGrid[$r] = [];

            for ($m = 0; $m < $matchesInRound; $m++) {
                $scheduledTime = (clone $baseDate)->addHours(($r - 1) * 2)->addMinutes($m * 30);
                $court = $courts[$m % count($courts)];

                $matchGrid[$r][$m] = TournamentMatch::create([
                    'tournament_id' => $tournament->id,
                    'category' => $category,
                    'bracket_round' => $r,
                    'match_number' => $matchNumber++,
                    'status' => 'scheduled',
                    'court_number' => $court,
                    'scheduled_time' => $scheduledTime,
                ]);
            }
        }

        // Link parent matches (next_match_id) from Round 1..totalRounds-1 to the next round
        for ($r = 1; $r < $totalRounds; $r++) {
            $matchesInRound = count($matchGrid[$r]);
            for ($m = 0; $m < $matchesInRound; $m++) {
                $nextMatchIdx = (int)floor($m / 2);
                $nextMatch = $matchGrid[$r + 1][$nextMatchIdx];

                $currentMatch = $matchGrid[$r][$m];
                $currentMatch->next_match_id = $nextMatch->id;
                $currentMatch->saveQuietly();
            }
        }

        // Assign Round 1 teams from seededSlots and handle byes
        $round1Matches = $matchGrid[1];
        for ($m = 0; $m < count($round1Matches); $m++) {
            $team1 = $seededSlots[$m * 2] ?? null;
            $team2 = $seededSlots[$m * 2 + 1] ?? null;

            $match = $round1Matches[$m];
            $match->team1_id = $team1?->id;
            $match->team2_id = $team2?->id;

            // Handle Bye: if only one team is present in Round 1, auto-advance
            if ($team1 && !$team2) {
                $match->winner_id = $team1->id;
                $match->status = 'completed';
                $match->set_scores = [['team1' => 11, 'team2' => 0], ['team1' => 11, 'team2' => 0]];
            } elseif (!$team1 && $team2) {
                $match->winner_id = $team2->id;
                $match->status = 'completed';
                $match->set_scores = [['team1' => 0, 'team2' => 11], ['team1' => 0, 'team2' => 11]];
            }

            $match->save(); // will trigger observer if completed bye
        }
    }

    /**
     * Standard seed arrangement for single-elimination tournament
     * e.g., for size 8: [1, 8, 4, 5, 2, 7, 3, 6]
     */
    protected function getBracketSeedOrder(int $size): array
    {
        $order = [1, 2];
        while (count($order) < $size) {
            $next = [];
            $sum = count($order) * 2 + 1;
            foreach ($order as $seed) {
                $next[] = $seed;
                $next[] = $sum - $seed;
            }
            $order = $next;
        }

        // Re-order so top half and bottom half meet at final:
        // for size 8: 1 vs 8, 4 vs 5, 2 vs 7, 3 vs 6
        if ($size === 8) {
            return [1, 8, 4, 5, 2, 7, 3, 6];
        }
        if ($size === 4) {
            return [1, 4, 2, 3];
        }

        return $order;
    }
}
