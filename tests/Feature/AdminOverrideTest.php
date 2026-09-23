<?php

namespace Tests\Feature;

use App\Models\Tournament;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use App\Livewire\Admin\TournamentControlPanel;
use App\Livewire\TournamentRegistrationWizard;

class AdminOverrideTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_brand_new_player_without_account()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tournament = Tournament::create([
            'name' => 'Test Tournament',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
            'max_participants' => 24, 
            'categories' => ['Mens Single'],
            'entry_fee' => 1500,
            'status' => 'registration_open'
        ]);

        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('selectedTournamentId', $tournament->id)
            ->call('openAddPlayerModal')
            ->set('addPlayerCategory', 'Mens Single')
            ->set('addPlayer1Name', 'Newbie Name')
            ->set('addPlayer1Email', 'newbie@example.com')
            ->set('addPlayerPaymentStatus', 'waived')
            ->call('adminAddPlayer');

        // Verify user was created
        $this->assertDatabaseHas('users', [
            'email' => 'newbie@example.com',
            'name' => 'Newbie Name',
            'role' => 'player',
        ]);

        // Verify registration
        $this->assertDatabaseHas('registrations', [
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'payment_status' => 'waived',
        ]);
    }

    public function test_admin_can_bypass_capacity_limits_when_adding_player()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tournament = Tournament::create([
            'name' => 'Test Tournament 2',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
            'max_participants' => 1, 
            'categories' => ['Mens Single'],
            'entry_fee' => 1500,
            'status' => 'registration_open'
        ]);
        
        // Fill the tournament
        $player1 = User::factory()->create();
        \App\Models\Registration::create([
            'tournament_id' => $tournament->id,
            'category' => 'Mens Single',
            'player1_id' => $player1->id,
            'payment_status' => 'paid',
        ]);

        $this->assertEquals(1, $tournament->registrations()->count());

        // Add 2nd player without bypass - should fail
        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('selectedTournamentId', $tournament->id)
            ->call('openAddPlayerModal')
            ->set('addPlayerCategory', 'Mens Single')
            ->set('addPlayer1Name', 'Player Two')
            ->set('addPlayer1Email', 'ptwo@example.com')
            ->set('addPlayerPaymentStatus', 'paid')
            ->set('addPlayerBypassCapacity', false)
            ->call('adminAddPlayer')
            ->assertSee('Error: Tournament is full');

        $this->assertEquals(1, $tournament->registrations()->count());

        // Add 2nd player WITH bypass - should succeed
        Livewire::actingAs($admin)
            ->test(TournamentControlPanel::class)
            ->set('selectedTournamentId', $tournament->id)
            ->call('openAddPlayerModal')
            ->set('addPlayerCategory', 'Mens Single')
            ->set('addPlayer1Name', 'Player Two')
            ->set('addPlayer1Email', 'ptwo@example.com')
            ->set('addPlayerPaymentStatus', 'paid')
            ->set('addPlayerBypassCapacity', true)
            ->call('adminAddPlayer');

        $this->assertEquals(2, $tournament->registrations()->count());
    }

    public function test_player_can_register_partner_without_account()
    {
        $player = User::factory()->create();
        $tournament = Tournament::create([
            'name' => 'Test Tournament 3',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
            'max_participants' => 24, 
            'categories' => ['Mens Double'],
            'entry_fee' => 1500,
            'status' => 'registration_open'
        ]);

        Livewire::actingAs($player)
            ->test(TournamentRegistrationWizard::class, ['tournament' => $tournament])
            ->set('category', 'Mens Double')
            ->call('nextStep')
            ->set('partnerEmail', 'unknownpartner@example.com')
            ->set('partnerName', 'Unknown Partner')
            ->call('nextStep')
            ->set('paymentReference', 'QR1234567')
            ->call('nextStep');

        $this->assertDatabaseHas('users', [
            'email' => 'unknownpartner@example.com',
            'name' => 'Unknown Partner',
        ]);

        $this->assertDatabaseHas('registrations', [
            'player1_id' => $player->id,
            'category' => 'Mens Double',
            'payment_reference' => 'QR1234567',
        ]);
    }
}
