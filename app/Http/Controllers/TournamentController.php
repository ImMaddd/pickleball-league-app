<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Http\Request;

class TournamentController extends Controller
{
    public function index()
    {
        $activeTournament = Tournament::where('status', 'active')->latest()->first()
            ?? Tournament::latest()->first();

        $upcomingTournaments = Tournament::where('status', 'registration_open')
            ->orderBy('start_date')
            ->take(6)
            ->get();

        $recentTournaments = Tournament::orderByDesc('start_date')
            ->take(6)
            ->get();

        $liveMatches = TournamentMatch::where('status', 'in_progress')
            ->with(['tournament', 'team1.player1', 'team1.player2', 'team2.player1', 'team2.player2'])
            ->take(4)
            ->get();

        return view('tournament-hub', [
            'activeTournament' => $activeTournament,
            'upcomingTournaments' => $upcomingTournaments,
            'recentTournaments' => $recentTournaments,
            'liveMatches' => $liveMatches,
        ]);
    }

    public function bracket(Tournament $tournament)
    {
        return view('tournaments.bracket', [
            'tournament' => $tournament,
        ]);
    }

    public function register(Tournament $tournament)
    {
        return view('tournaments.register', [
            'tournament' => $tournament,
        ]);
    }

    public function leaderboard()
    {
        return view('leaderboard');
    }
}
