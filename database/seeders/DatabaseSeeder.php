<?php

namespace Database\Seeders;

use App\Jobs\GenerateTournamentBracketJob;
use App\Models\Leaderboard;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use App\Notifications\TeamPartnerInviteNotification;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin (Director)
        $admin = User::firstOrCreate(
            ['email' => 'admin@pickleball.test'],
            [
                'name' => 'Tournament Director Dave',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'total_wins' => 24,
                'total_losses' => 6,
                'performance_rating' => 1480.00,
            ]
        );

        // 2. Create Primary Demo Player
        $demoPlayer = User::firstOrCreate(
            ['email' => 'player@pickleball.test'],
            [
                'name' => 'Marcus Vance',
                'password' => Hash::make('password'),
                'role' => 'player',
                'total_wins' => 14,
                'total_losses' => 5,
                'performance_rating' => 1365.00,
            ]
        );

        // 3. Create Roster of Sanctioned Pickleball Athletes
        $proAthletes = [
            ['name' => 'Ben Johns', 'email' => 'ben.johns@pickleball.test', 'rating' => 1540.00, 'wins' => 38, 'losses' => 3],
            ['name' => 'Anna Leigh Waters', 'email' => 'annaleigh@pickleball.test', 'rating' => 1535.00, 'wins' => 36, 'losses' => 2],
            ['name' => 'Tyson McGuffin', 'email' => 'tyson@pickleball.test', 'rating' => 1460.00, 'wins' => 28, 'losses' => 8],
            ['name' => 'Catherine Parenteau', 'email' => 'catherine@pickleball.test', 'rating' => 1450.00, 'wins' => 27, 'losses' => 7],
            ['name' => 'Collin Johns', 'email' => 'collin@pickleball.test', 'rating' => 1440.00, 'wins' => 25, 'losses' => 9],
            ['name' => 'Riley Newman', 'email' => 'riley@pickleball.test', 'rating' => 1420.00, 'wins' => 22, 'losses' => 10],
            ['name' => 'Lea Jansen', 'email' => 'lea@pickleball.test', 'rating' => 1390.00, 'wins' => 19, 'losses' => 11],
            ['name' => 'JW Johnson', 'email' => 'jw.johnson@pickleball.test', 'rating' => 1410.00, 'wins' => 21, 'losses' => 9],
            ['name' => 'Callie Smith', 'email' => 'callie@pickleball.test', 'rating' => 1375.00, 'wins' => 17, 'losses' => 10],
            ['name' => 'Zane Navratil', 'email' => 'zane@pickleball.test', 'rating' => 1385.00, 'wins' => 18, 'losses' => 12],
        ];

        $athleteModels = [];
        foreach ($proAthletes as $data) {
            $athleteModels[] = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => 'player',
                    'total_wins' => $data['wins'],
                    'total_losses' => $data['losses'],
                    'performance_rating' => $data['rating'],
                ]
            );
        }

        // 4. Create Tournaments
        // Tournament A: Active Tournament with Live Brackets (Mens Single & Mens Double)
        $activeTournament = Tournament::firstOrCreate(
            ['name' => '2026 Pacific Coast Open Championship'],
            [
                'description' => 'Tier 1 sanctioned championship featuring single-elimination brackets across Men Singles, Women Singles, and Doubles.',
                'location' => 'Pacific Coast Tennis & Pickleball Club, Court 1-6',
                'start_date' => Carbon::now()->subDay(),
                'end_date' => Carbon::now()->addDays(2),
                'status' => 'active',
                'max_participants' => 16,
                'categories' => ['Mens Single', 'Mens Double'],
            ]
        );

        // Tournament B: Open for Registration (with all 5 divisions enabled)
        $openTournament = Tournament::firstOrCreate(
            ['name' => '2026 National Summer Smash Invitational'],
            [
                'description' => 'Annual Summer Grand Slam. Open registration across 5 divisions with ₱50,000 purse.',
                'location' => 'Grand Central Pickleball Arena, Courts A-H',
                'start_date' => Carbon::now()->addWeeks(2),
                'end_date' => Carbon::now()->addWeeks(2)->addDays(3),
                'status' => 'registration_open',
                'max_participants' => 16,
                'entry_fee' => 1500.00,
                'payment_instructions' => 'Scan the GCash / Maya QR Code. Account: 0917-555-4321 (Pickleball League Director). Enter your 8-digit reference number.',
                'categories' => ['Mens Single', 'Womens Single', 'Mens Double', 'Womens Double', 'Mixed'],
            ]
        );

        // Tournament C: Completed Tournament (Mens Single & Mixed)
        $completedTournament = Tournament::firstOrCreate(
            ['name' => '2026 Spring Masters Cup'],
            [
                'description' => 'Season kickoff tournament.',
                'location' => 'Desert Palm Athletic Club',
                'start_date' => Carbon::now()->subWeeks(3),
                'end_date' => Carbon::now()->subWeeks(3)->addDays(2),
                'status' => 'completed',
                'max_participants' => 8,
                'categories' => ['Mens Single', 'Mixed'],
            ]
        );

        // 5. Register Teams for Active Tournament (Mens Single)
        $mensSinglePlayers = array_merge([$demoPlayer], array_slice($athleteModels, 0, 7)); // 8 players
        foreach ($mensSinglePlayers as $idx => $player) {
            Registration::firstOrCreate(
                [
                    'tournament_id' => $activeTournament->id,
                    'category' => 'Mens Single',
                    'player1_id' => $player->id,
                ],
                [
                    'payment_status' => 'paid',
                    'partner_status' => 'confirmed',
                    'seed' => $idx + 1,
                ]
            );
        }

        // Register Teams for Active Tournament (Mens Double)
        $doublesPairs = [
            [$athleteModels[0], $athleteModels[4]], // Ben Johns & Collin Johns
            [$athleteModels[2], $athleteModels[7]], // Tyson McGuffin & JW Johnson
            [$demoPlayer, $athleteModels[9]],       // Marcus Vance & Zane Navratil
            [$athleteModels[5], $admin],             // Riley Newman & Dave
        ];

        foreach ($doublesPairs as $idx => $pair) {
            Registration::firstOrCreate(
                [
                    'tournament_id' => $activeTournament->id,
                    'category' => 'Mens Double',
                    'player1_id' => $pair[0]->id,
                ],
                [
                    'player2_id' => $pair[1]->id,
                    'payment_status' => 'paid',
                    'partner_status' => 'confirmed',
                    'seed' => $idx + 1,
                ]
            );
        }

        // 6. Generate Brackets for Active Tournament
        $bracketJobMensSingle = new GenerateTournamentBracketJob($activeTournament->id, 'rank', 'Mens Single');
        $bracketJobMensSingle->handle();

        $bracketJobMensDouble = new GenerateTournamentBracketJob($activeTournament->id, 'rank', 'Mens Double');
        $bracketJobMensDouble->handle();

        // 7. Simulate Completed Round 1 Matches for Mens Single so bracket looks alive!
        $r1Matches = TournamentMatch::where('tournament_id', $activeTournament->id)
            ->where('category', 'Mens Single')
            ->where('bracket_round', 1)
            ->get();

        foreach ($r1Matches as $match) {
            if ($match->team1_id && $match->team2_id && $match->status === 'scheduled') {
                $match->status = 'completed';
                $match->winner_id = $match->team1_id; // higher seed wins
                $match->set_scores = [
                    ['team1' => 11, 'team2' => 7],
                    ['team1' => 11, 'team2' => 9],
                ];
                $match->save(); // fires observer to advance winner to Semifinals & update ratings
            }
        }

        // 8. Create Pending Registrations in Open Tournament for Director Payment Review
        $openReg = Registration::firstOrCreate(
            [
                'tournament_id' => $openTournament->id,
                'category' => 'Mens Double',
                'player1_id' => $athleteModels[0]->id, // Ben Johns inviting Marcus
            ],
            [
                'player2_id' => $demoPlayer->id,
                'payment_status' => 'pending',
                'payment_reference' => 'GCASH-9021-48201',
                'partner_status' => 'pending',
            ]
        );

        Registration::firstOrCreate(
            [
                'tournament_id' => $openTournament->id,
                'category' => 'Mens Single',
                'player1_id' => $athleteModels[2]->id, // Tyson McGuffin
            ],
            [
                'payment_status' => 'pending',
                'payment_reference' => 'MAYA-REF-8839210',
                'partner_status' => 'confirmed',
            ]
        );

        Registration::firstOrCreate(
            [
                'tournament_id' => $openTournament->id,
                'category' => 'Womens Single',
                'player1_id' => $athleteModels[1]->id, // Anna Leigh Waters
            ],
            [
                'payment_status' => 'pending',
                'payment_reference' => 'QRPH-BDO-5529104',
                'partner_status' => 'confirmed',
            ]
        );

        $demoPlayer->notify(new TeamPartnerInviteNotification($openReg, $athleteModels[0]));

        // 9. Initial Seed Leaderboards
        $allPlayers = array_merge([$admin, $demoPlayer], $athleteModels);
        $rank = 1;
        usort($allPlayers, fn($a, $b) => $b->performance_rating <=> $a->performance_rating);

        foreach ($allPlayers as $p) {
            Leaderboard::firstOrCreate(
                ['user_id' => $p->id, 'category' => 'All'],
                [
                    'rank' => $rank++,
                    'wins' => $p->total_wins,
                    'losses' => $p->total_losses,
                    'win_ratio' => $p->win_rate,
                    'points_scored' => $p->total_wins * 22,
                    'points_conceded' => $p->total_losses * 16,
                    'point_differential' => ($p->total_wins * 22) - ($p->total_losses * 16),
                    'rating' => $p->performance_rating,
                ]
            );

            // Seed category leaderboards
            Leaderboard::firstOrCreate(
                ['user_id' => $p->id, 'category' => 'Mens Single'],
                [
                    'rank' => $rank,
                    'wins' => (int)($p->total_wins * 0.6),
                    'losses' => (int)($p->total_losses * 0.6),
                    'win_ratio' => $p->win_rate,
                    'points_scored' => (int)($p->total_wins * 14),
                    'points_conceded' => (int)($p->total_losses * 10),
                    'point_differential' => (int)(($p->total_wins * 14) - ($p->total_losses * 10)),
                    'rating' => $p->performance_rating,
                ]
            );
        }
    }
}
