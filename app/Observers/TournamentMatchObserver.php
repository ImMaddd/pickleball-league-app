<?php

namespace App\Observers;

use App\Models\Leaderboard;
use App\Models\Registration;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TournamentMatchObserver
{
    /**
     * Handle the TournamentMatch "saved" event.
     */
    public function saved(TournamentMatch $match): void
    {
        // Only trigger analytics when match is completed and winner is set
        if ($match->status === 'completed' && $match->winner_id) {
            $this->processMatchCompletion($match);
            $this->advanceWinnerToNextMatch($match);
        }
    }

    protected function processMatchCompletion(TournamentMatch $match): void
    {
        $match->loadMissing(['team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner']);

        $team1 = $match->team1;
        $team2 = $match->team2;
        $winnerReg = $match->winner;

        if (!$team1 || !$team2 || !$winnerReg) {
            return;
        }

        $loserReg = ($winnerReg->id === $team1->id) ? $team2 : $team1;

        // Calculate points scored
        $team1Points = 0;
        $team2Points = 0;
        if (!empty($match->set_scores) && is_array($match->set_scores)) {
            foreach ($match->set_scores as $set) {
                $team1Points += (int)($set['team1'] ?? 0);
                $team2Points += (int)($set['team2'] ?? 0);
            }
        }

        $winnerPoints = ($winnerReg->id === $team1->id) ? $team1Points : $team2Points;
        $loserPoints = ($winnerReg->id === $team1->id) ? $team2Points : $team1Points;
        $pointDiff = max(1, $winnerPoints - $loserPoints);

        // Gather players
        $winnerPlayers = array_filter([$winnerReg->player1, $winnerReg->player2]);
        $loserPlayers = array_filter([$loserReg->player1, $loserReg->player2]);

        // Elo Rating calculation
        $avgWinnerRating = count($winnerPlayers) > 0 ? (array_sum(array_map(fn($p) => $p->performance_rating, $winnerPlayers)) / count($winnerPlayers)) : 1200;
        $avgLoserRating = count($loserPlayers) > 0 ? (array_sum(array_map(fn($p) => $p->performance_rating, $loserPlayers)) / count($loserPlayers)) : 1200;

        $expectedWinnerScore = 1 / (1 + pow(10, ($avgLoserRating - $avgWinnerRating) / 400));
        $kFactor = 32;
        // Bonus points for dominant point differential
        $diffMultiplier = min(1.5, 1.0 + ($pointDiff / 30));
        $ratingDelta = round($kFactor * (1 - $expectedWinnerScore) * $diffMultiplier, 2);
        $ratingDelta = max(4.0, min(50.0, $ratingDelta));

        // Update Winner Players
        foreach ($winnerPlayers as $player) {
            $player->increment('total_wins');
            $player->performance_rating = round($player->performance_rating + $ratingDelta, 2);
            $player->saveQuietly();

            $this->updateLeaderboardEntry($player, $match->category, true, $winnerPoints, $loserPoints, $player->performance_rating);
            $this->updateLeaderboardEntry($player, 'All', true, $winnerPoints, $loserPoints, $player->performance_rating);
        }

        // Update Loser Players
        foreach ($loserPlayers as $player) {
            $player->increment('total_losses');
            $player->performance_rating = max(800.0, round($player->performance_rating - $ratingDelta, 2));
            $player->saveQuietly();

            $this->updateLeaderboardEntry($player, $match->category, false, $loserPoints, $winnerPoints, $player->performance_rating);
            $this->updateLeaderboardEntry($player, 'All', false, $loserPoints, $winnerPoints, $player->performance_rating);
        }

        // Recalculate ranks for category and 'All'
        $this->recalculateRankings($match->category);
        $this->recalculateRankings('All');
    }

    protected function updateLeaderboardEntry(User $user, string $category, bool $won, int $scored, int $conceded, float $newRating): void
    {
        $entry = Leaderboard::firstOrNew([
            'user_id' => $user->id,
            'category' => $category,
        ]);

        if ($won) {
            $entry->wins = ($entry->wins ?? 0) + 1;
        } else {
            $entry->losses = ($entry->losses ?? 0) + 1;
        }

        $totalMatches = $entry->wins + $entry->losses;
        $entry->win_ratio = $totalMatches > 0 ? round(($entry->wins / $totalMatches) * 100, 2) : 0.0;
        $entry->points_scored = ($entry->points_scored ?? 0) + $scored;
        $entry->points_conceded = ($entry->points_conceded ?? 0) + $conceded;
        $entry->point_differential = $entry->points_scored - $entry->points_conceded;
        $entry->rating = $newRating;
        $entry->save();
    }

    protected function recalculateRankings(string $category): void
    {
        $entries = Leaderboard::where('category', $category)
            ->orderByDesc('rating')
            ->orderByDesc('win_ratio')
            ->orderByDesc('point_differential')
            ->get();

        $rank = 1;
        foreach ($entries as $entry) {
            $entry->rank = $rank++;
            $entry->saveQuietly();
        }
    }

    protected function advanceWinnerToNextMatch(TournamentMatch $match): void
    {
        if (!$match->next_match_id || !$match->winner_id) {
            return;
        }

        $nextMatch = TournamentMatch::find($match->next_match_id);
        if (!$nextMatch) {
            return;
        }

        // Place winner in team1 if empty, or team2 if empty
        if (!$nextMatch->team1_id) {
            $nextMatch->team1_id = $match->winner_id;
        } elseif (!$nextMatch->team2_id && $nextMatch->team1_id !== $match->winner_id) {
            $nextMatch->team2_id = $match->winner_id;
        }

        // If both teams are now set in the next round, mark it scheduled
        if ($nextMatch->team1_id && $nextMatch->team2_id && $nextMatch->status === 'scheduled') {
            $nextMatch->status = 'scheduled';
        }

        $nextMatch->saveQuietly();
    }
}
