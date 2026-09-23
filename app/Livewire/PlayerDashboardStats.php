<?php

namespace App\Livewire;

use App\Models\Registration;
use App\Models\TournamentMatch;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PlayerDashboardStats extends Component
{
    public string $flashMessage = '';

    public function acceptPartnerInvite(int $registrationId): void
    {
        $user = Auth::user();
        $registration = Registration::where('id', $registrationId)
            ->where('player2_id', $user->id)
            ->where('partner_status', 'pending')
            ->first();

        if ($registration) {
            $registration->partner_status = 'confirmed';
            $registration->save();

            // Mark database notification as read
            $user->unreadNotifications
                ->where('data.registration_id', $registrationId)
                ->markAsRead();

            $this->flashMessage = "Partner invite for {$registration->tournament->name} ({$registration->category}) confirmed!";
        }
    }

    public function declinePartnerInvite(int $registrationId): void
    {
        $user = Auth::user();
        $registration = Registration::where('id', $registrationId)
            ->where('player2_id', $user->id)
            ->where('partner_status', 'pending')
            ->first();

        if ($registration) {
            $registration->partner_status = 'declined';
            $registration->player2_id = null;
            $registration->save();

            $user->unreadNotifications
                ->where('data.registration_id', $registrationId)
                ->markAsRead();

            $this->flashMessage = "Invitation declined.";
        }
    }

    public function render()
    {
        /** @var User $user */
        $user = Auth::user();

        // 1. Pending Doubles Invites
        $pendingInvites = Registration::where('player2_id', $user->id)
            ->where('partner_status', 'pending')
            ->with(['tournament', 'player1'])
            ->get();

        // 2. User's active registrations
        $userRegistrationIds = Registration::where(function ($q) use ($user) {
            $q->where('player1_id', $user->id)
              ->orWhere('player2_id', $user->id);
        })->pluck('id');

        // 3. Upcoming matches
        $upcomingMatches = TournamentMatch::where(function ($q) use ($userRegistrationIds) {
            $q->whereIn('team1_id', $userRegistrationIds)
              ->orWhereIn('team2_id', $userRegistrationIds);
        })
        ->whereIn('status', ['scheduled', 'in_progress'])
        ->with(['tournament', 'team1.player1', 'team1.player2', 'team2.player1', 'team2.player2'])
        ->orderBy('scheduled_time')
        ->take(5)
        ->get();

        // 4. Match History
        $completedMatches = TournamentMatch::where(function ($q) use ($userRegistrationIds) {
            $q->whereIn('team1_id', $userRegistrationIds)
              ->orWhereIn('team2_id', $userRegistrationIds);
        })
        ->where('status', 'completed')
        ->with(['tournament', 'team1.player1', 'team1.player2', 'team2.player1', 'team2.player2', 'winner'])
        ->orderByDesc('updated_at')
        ->take(5)
        ->get();

        // 5. Category Standings
        $leaderboardEntries = $user->leaderboardEntries()->orderBy('rank')->get();

        // 6. Registered Tournaments
        $myTournaments = Registration::where('player1_id', $user->id)
            ->orWhere('player2_id', $user->id)
            ->with('tournament')
            ->get();

        return view('livewire.player-dashboard-stats', [
            'user' => $user,
            'pendingInvites' => $pendingInvites,
            'upcomingMatches' => $upcomingMatches,
            'completedMatches' => $completedMatches,
            'leaderboardEntries' => $leaderboardEntries,
            'myTournaments' => $myTournaments,
        ]);
    }
}
