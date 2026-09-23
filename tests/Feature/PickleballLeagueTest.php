<?php

namespace Tests\Feature;

use App\Jobs\GenerateTournamentBracketJob;
use App\Livewire\Admin\TournamentControlPanel;
use App\Livewire\InteractiveBracket;
use App\Livewire\TournamentRegistrationWizard;
use App\Models\Leaderboard;
use App\Models\Registration;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\User;
use App\Notifications\TeamPartnerInviteNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class PickleballLeagueTest extends TestCase
{
    use RefreshDatabase;

    public function test_tournament_hub_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Pickleball League');
        $response->assertSee('Tournament Schedule');
    }

    public function test_leaderboard_page_loads_successfully(): void
    {
        $response = $this->get('/leaderboard');
        $response->assertStatus(200);
        $response->assertSee('Global Player Leaderboards');
    }

    public function test_bracket_generation_job_seeds_and_links_matches_properly(): void
    {
        $tournament = Tournament::create([
            'name' => 'State Championship',
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'status' => 'registration_open',
        ]);

        // Create 4 players with different ratings
        $p1 = User::create(['name' => 'Seed 1', 'email' => 's1@test.com', 'password' => 'secret', 'performance_rating' => 1500]);
        $p2 = User::create(['name' => 'Seed 2', 'email' => 's2@test.com', 'password' => 'secret', 'performance_rating' => 1400]);
        $p3 = User::create(['name' => 'Seed 3', 'email' => 's3@test.com', 'password' => 'secret', 'performance_rating' => 1300]);
        $p4 = User::create(['name' => 'Seed 4', 'email' => 's4@test.com', 'password' => 'secret', 'performance_rating' => 1200]);

        $r1 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $p1->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);
        $r2 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $p2->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);
        $r3 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $p3->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);
        $r4 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $p4->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);

        // Run Bracket Generation Job
        $job = new GenerateTournamentBracketJob($tournament->id, 'rank', 'Mens Single');
        $job->handle();

        $this->assertEquals('active', $tournament->fresh()->status);

        // For 4 teams: 2 Semifinals (Round 1) + 1 Championship Final (Round 2) = 3 matches
        $matches = TournamentMatch::where('tournament_id', $tournament->id)->where('category', 'Mens Single')->get();
        $this->assertCount(3, $matches);

        $semis = $matches->where('bracket_round', 1)->values();
        $final = $matches->where('bracket_round', 2)->first();

        $this->assertNotNull($final);
        $this->assertEquals($final->id, $semis[0]->next_match_id);
        $this->assertEquals($final->id, $semis[1]->next_match_id);

        // Check Semis match 1: Seed 1 ($r1) vs Seed 4 ($r4)
        $this->assertEquals($r1->id, $semis[0]->team1_id);
        $this->assertEquals($r4->id, $semis[0]->team2_id);
    }

    public function test_match_observer_recalculates_ratings_leaderboard_and_advances_winner(): void
    {
        $tournament = Tournament::create([
            'name' => 'Open Cup',
            'start_date' => now(),
            'end_date' => now()->addDays(2),
            'status' => 'active',
        ]);

        $winner = User::create(['name' => 'Champion Player', 'email' => 'champ@test.com', 'password' => 'secret', 'total_wins' => 0, 'total_losses' => 0, 'performance_rating' => 1200]);
        $opponent = User::create(['name' => 'Runner Up', 'email' => 'runner@test.com', 'password' => 'secret', 'total_wins' => 0, 'total_losses' => 0, 'performance_rating' => 1200]);

        $r1 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $winner->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);
        $r2 = Registration::create(['tournament_id' => $tournament->id, 'category' => 'Mens Single', 'player1_id' => $opponent->id, 'payment_status' => 'paid', 'partner_status' => 'confirmed']);

        // Next round (Final)
        $finalMatch = TournamentMatch::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'bracket_round' => 2,
            'match_number' => 2,
            'status' => 'scheduled',
        ]);

        // Current round match
        $semisMatch = TournamentMatch::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'bracket_round' => 1,
            'match_number' => 1,
            'team1_id' => $r1->id,
            'team2_id' => $r2->id,
            'status' => 'scheduled',
            'next_match_id' => $finalMatch->id,
        ]);

        // Admin saves completed match score
        $semisMatch->status = 'completed';
        $semisMatch->winner_id = $r1->id;
        $semisMatch->set_scores = [
            ['team1' => 11, 'team2' => 5],
            ['team1' => 11, 'team2' => 8],
        ];
        $semisMatch->save(); // triggers TournamentMatchObserver

        // 1. Verify User stats incremented
        $this->assertEquals(1, $winner->fresh()->total_wins);
        $this->assertGreaterThan(1200, $winner->fresh()->performance_rating);

        $this->assertEquals(1, $opponent->fresh()->total_losses);
        $this->assertLessThan(1200, $opponent->fresh()->performance_rating);

        // 2. Verify Leaderboards updated
        $winnerLb = Leaderboard::where('user_id', $winner->id)->where('category', 'Mens Single')->first();
        $this->assertNotNull($winnerLb);
        $this->assertEquals(1, $winnerLb->wins);
        $this->assertEquals(0, $winnerLb->losses);
        $this->assertEquals(100.0, $winnerLb->win_ratio);
        $this->assertEquals(9, $winnerLb->point_differential); // 22 - 13 = 9

        // 3. Verify Winner advanced to next match
        $this->assertEquals($r1->id, $finalMatch->fresh()->team1_id);
    }

    public function test_admin_route_is_protected_by_admin_middleware(): void
    {
        $player = User::create(['name' => 'Regular Player', 'email' => 'reg@test.com', 'password' => 'secret', 'role' => 'player']);
        $admin = User::create(['name' => 'Director', 'email' => 'dir@test.com', 'password' => 'secret', 'role' => 'admin']);

        // Guest redirected
        $this->get('/admin')->assertRedirect('/login');

        // Player forbidden
        $this->actingAs($player)->get('/admin')->assertStatus(403);

        // Admin authorized
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_admin_can_create_tournament_with_selected_categories(): void
    {
        $admin = User::create(['name' => 'Director', 'email' => 'admin_test@test.com', 'password' => 'secret', 'role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('newTournamentName', '2026 Metro Masters Open')
            ->set('newTournamentLocation', 'Metro Sports Complex')
            ->set('newTournamentStartDate', '2026-11-10')
            ->set('newTournamentEndDate', '2026-11-12')
            ->set('newTournamentEntryFee', 1800.00)
            ->set('newTournamentCategories', ['Mens Single', 'Mixed'])
            ->call('createTournament')
            ->assertHasNoErrors();

        $tournament = Tournament::where('name', '2026 Metro Masters Open')->first();
        $this->assertNotNull($tournament);
        $this->assertEquals(1800.00, $tournament->entry_fee);
        $this->assertEquals(['Mens Single', 'Mixed'], $tournament->categories);
        $this->assertEquals(2, count($tournament->categories_list));
        $this->assertTrue($tournament->hasCategory('Mens Single'));
        $this->assertTrue($tournament->hasCategory('Mixed'));
        $this->assertFalse($tournament->hasCategory('Womens Single'));
    }

    public function test_registration_wizard_restricts_categories_to_tournament_categories(): void
    {
        $player = User::create(['name' => 'Test Player', 'email' => 'player_test@test.com', 'password' => 'secret', 'role' => 'player']);

        $tournament = Tournament::create([
            'name' => 'Singles Exclusive Trophy',
            'start_date' => now()->addWeek(),
            'end_date' => now()->addWeek()->addDays(2),
            'status' => 'registration_open',
            'entry_fee' => 1200.00,
            'categories' => ['Mens Single', 'Womens Single'],
        ]);

        // Test component filters availableCategories
        Livewire::actingAs($player)
            ->test(TournamentRegistrationWizard::class, ['tournament' => $tournament])
            ->assertSet('category', 'Mens Single')
            ->assertCount('availableCategories', 2)
            // Attempt to submit an invalid/disabled category
            ->set('category', 'Mens Double')
            ->call('nextStep')
            ->assertHasErrors(['category'])
            // Select valid category and proceed
            ->set('category', 'Mens Single')
            ->call('nextStep')
            ->assertHasNoErrors()
            ->assertSet('currentStep', 2);
    }

    public function test_admin_can_review_payment_details_and_approve_registration(): void
    {
        $admin = User::create(['name' => 'Director Dave', 'email' => 'director_dave@test.com', 'password' => 'secret', 'role' => 'admin']);
        $player = User::create(['name' => 'Alvin Player', 'email' => 'alvin@test.com', 'password' => 'secret', 'role' => 'player']);

        $tournament = Tournament::create([
            'name' => 'Summer Gala Cup',
            'start_date' => now()->addWeek(),
            'end_date' => now()->addWeek()->addDays(2),
            'status' => 'registration_open',
            'entry_fee' => 2500.00,
            'categories' => ['Mens Single', 'Mens Double'],
        ]);

        // Create a registration with pending payment and transaction reference
        $registration = Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $player->id,
            'payment_status' => 'pending',
            'payment_reference' => 'GCASH-REF-8921-3412',
            'partner_status' => 'confirmed',
        ]);

        $this->assertEquals('pending', $registration->payment_status);

        // Director opens control panel, reviews payment details and approves
        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('selectedTournamentId', $tournament->id)
            ->call('openReviewModal', $registration->id)
            ->assertSet('showPaymentReviewModal', true)
            ->assertSet('reviewingRegistrationId', $registration->id)
            ->call('approveRegistration', $registration->id)
            ->assertHasNoErrors();

        // Verify registration status updated to paid in database
        $this->assertEquals('paid', $registration->fresh()->payment_status);
    }

    public function test_admin_can_set_custom_max_participants_capacity_when_creating_tournament(): void
    {
        $admin = User::create(['name' => 'Director Dan', 'email' => 'director_dan@test.com', 'password' => 'secret', 'role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('newTournamentName', '2026 Metro Manila 24-Team Championship')
            ->set('newTournamentStartDate', now()->addMonth()->format('Y-m-d'))
            ->set('newTournamentEndDate', now()->addMonth()->addDays(2)->format('Y-m-d'))
            ->set('newTournamentEntryFee', 1800.00)
            ->set('newTournamentMaxParticipants', 24)
            ->set('newTournamentCategories', ['Mens Single', 'Mixed'])
            ->call('createTournament')
            ->assertHasNoErrors();

        $created = Tournament::where('name', '2026 Metro Manila 24-Team Championship')->first();
        $this->assertNotNull($created);
        $this->assertEquals(24, $created->max_participants);
        $this->assertEquals(1800.00, $created->entry_fee);
        $this->assertEquals(['Mens Single', 'Mixed'], $created->categories_list);
    }

    public function test_tournament_capacity_limit_blocks_new_registrations_when_full(): void
    {
        $admin = User::create(['name' => 'Admin Boss', 'email' => 'boss@test.com', 'password' => 'secret', 'role' => 'admin']);
        $p1 = User::create(['name' => 'Player One', 'email' => 'p1@test.com', 'password' => 'secret', 'role' => 'player']);
        $p2 = User::create(['name' => 'Player Two', 'email' => 'p2@test.com', 'password' => 'secret', 'role' => 'player']);
        $p3 = User::create(['name' => 'Player Three', 'email' => 'p3@test.com', 'password' => 'secret', 'role' => 'player']);

        // Create a tournament capped at 2 teams/players
        $tournament = Tournament::create([
            'name' => 'Micro Invitational (2 Teams Max)',
            'start_date' => now()->addWeeks(2),
            'end_date' => now()->addWeeks(2)->addDays(1),
            'status' => 'registration_open',
            'max_participants' => 2,
            'entry_fee' => 1000.00,
            'categories' => ['Mens Single'],
        ]);

        // Register 2 participants to reach maximum capacity
        Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $p1->id,
            'payment_status' => 'paid',
            'partner_status' => 'confirmed',
        ]);
        Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $p2->id,
            'payment_status' => 'paid',
            'partner_status' => 'confirmed',
        ]);

        $this->assertEquals(2, $tournament->registrations()->count());

        // Player 3 attempts to register when capacity is full
        Livewire::actingAs($p3)
            ->test(TournamentRegistrationWizard::class, ['tournament' => $tournament])
            ->set('category', 'Mens Single')
            ->call('nextStep')
            ->assertHasErrors(['category'])
            ->assertSee('This tournament has reached its maximum capacity of 2 teams/players.');
    }

    public function test_admin_can_view_details_and_input_score_or_resolve_match_on_bracket(): void
    {
        $admin = User::create(['name' => 'Tournament Director Dave', 'email' => 'director_dave@test.com', 'password' => 'secret', 'role' => 'admin']);
        $p1 = User::create(['name' => 'Ben Johns', 'email' => 'ben@test.com', 'password' => 'secret', 'role' => 'player', 'performance_rating' => 1400.00]);
        $p2 = User::create(['name' => 'Marcus Vance', 'email' => 'marcus@test.com', 'password' => 'secret', 'role' => 'player', 'performance_rating' => 1250.00]);

        $tournament = Tournament::create([
            'name' => '2026 Pacific Coast Open Championship',
            'start_date' => now(),
            'end_date' => now()->addDays(3),
            'status' => 'active',
            'categories' => ['Mens Single'],
        ]);

        $reg1 = Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $p1->id,
            'seed' => 1,
            'payment_status' => 'paid',
            'partner_status' => 'confirmed',
        ]);

        $reg2 = Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $p2->id,
            'seed' => 8,
            'payment_status' => 'paid',
            'partner_status' => 'confirmed',
        ]);

        $match = TournamentMatch::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'bracket_round' => 1,
            'match_number' => 1,
            'team1_id' => $reg1->id,
            'team2_id' => $reg2->id,
            'status' => 'scheduled',
            'court_number' => 'Court 1',
        ]);

        // 1. Admin visits bracket page and views match details
        Livewire::actingAs($admin)
            ->test(InteractiveBracket::class, ['tournament' => $tournament])
            ->assertSee('Director Score and Resolve Active')
            ->assertSee('Ben Johns')
            ->assertSee('Marcus Vance')
            ->assertSee('Input Score / Resolve')
            ->call('viewMatch', $match->id)
            ->assertSet('selectedMatchId', $match->id)
            // 2. Admin opens Score & Resolution modal directly
            ->call('openScoreModal', $match->id)
            ->assertSet('showScoreModal', true)
            ->assertSet('editingMatch.id', $match->id)
            // 3. Admin inputs match score (Ben Johns wins 11-8, 11-9)
            ->set('team1Set1', 11)
            ->set('team2Set1', 8)
            ->set('team1Set2', 11)
            ->set('team2Set2', 9)
            ->set('team1Set3', 0)
            ->set('team2Set3', 0)
            ->set('matchStatus', 'completed')
            ->call('saveMatchScore')
            ->assertHasNoErrors()
            ->assertSet('showScoreModal', false)
            ->assertSee('score saved');

        $freshMatch = $match->fresh();
        $this->assertEquals('completed', $freshMatch->status);
        $this->assertEquals($reg1->id, $freshMatch->winner_id);
        $this->assertCount(2, $freshMatch->set_scores);
        $this->assertEquals(11, $freshMatch->set_scores[0]['team1']);

        // 4. Test dispute resolution
        $freshMatch->status = 'disputed';
        $freshMatch->save();

        Livewire::actingAs($admin)
            ->test(InteractiveBracket::class, ['tournament' => $tournament])
            ->assertSee('Resolve Dispute')
            ->call('resolveDispute', $freshMatch->id, $reg2->id)
            ->assertHasNoErrors()
            ->assertSee('Dispute resolved');

        $this->assertEquals('completed', $freshMatch->fresh()->status);
        $this->assertEquals($reg2->id, $freshMatch->fresh()->winner_id);
    }
}
