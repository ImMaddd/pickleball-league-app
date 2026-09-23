<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tournament_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->string('category');
            $table->integer('bracket_round')->default(1);
            $table->integer('match_number')->default(1);
            $table->foreignId('team1_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->foreignId('team2_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->foreignId('winner_id')->nullable()->constrained('registrations')->nullOnDelete();
            $table->json('set_scores')->nullable();
            $table->string('status')->default('scheduled'); // scheduled, in_progress, completed, disputed
            $table->string('court_number')->nullable();
            $table->dateTime('scheduled_time')->nullable();
            $table->foreignId('next_match_id')->nullable()->constrained('tournament_matches')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tournament_matches');
    }
};
