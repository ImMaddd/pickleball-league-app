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
        Schema::create('leaderboards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('category')->default('All'); // All, Mens Double, Womens Double, Mens Single, Womens Single, Mixed
            $table->integer('rank')->default(1);
            $table->integer('wins')->default(0);
            $table->integer('losses')->default(0);
            $table->decimal('win_ratio', 5, 2)->default(0.00);
            $table->integer('points_scored')->default(0);
            $table->integer('points_conceded')->default(0);
            $table->integer('point_differential')->default(0);
            $table->decimal('rating', 8, 2)->default(1200.00);
            $table->timestamps();

            $table->unique(['user_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaderboards');
    }
};
