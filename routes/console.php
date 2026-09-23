<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('league:fix-id-8', function () {
    $t = \App\Models\Tournament::where('name', '2026 Pacific Coast Open Championship')->first();
    if ($t && $t->id != 8) {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        \Illuminate\Support\Facades\DB::table('tournaments')->where('id', $t->id)->update(['id' => 8]);
        \Illuminate\Support\Facades\DB::table('tournament_matches')->where('tournament_id', $t->id)->update(['tournament_id' => 8]);
        \Illuminate\Support\Facades\DB::table('registrations')->where('tournament_id', $t->id)->update(['tournament_id' => 8]);
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('Updated 2026 Pacific Coast Open Championship to ID 8!');
    } else {
        $this->info('Already ID 8 or not found.');
    }
})->purpose('Ensure Pacific Coast Open Championship has ID 8');
