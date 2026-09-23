<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'category',
        'bracket_round',
        'match_number',
        'team1_id',
        'team2_id',
        'winner_id',
        'set_scores',
        'status', // scheduled, in_progress, completed, disputed
        'court_number',
        'scheduled_time',
        'next_match_id',
    ];

    protected function casts(): array
    {
        return [
            'bracket_round' => 'integer',
            'match_number' => 'integer',
            'set_scores' => 'array',
            'scheduled_time' => 'datetime',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team1(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'team1_id');
    }

    public function team2(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'team2_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Registration::class, 'winner_id');
    }

    public function nextMatch(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'next_match_id');
    }

    public function previousMatches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class, 'next_match_id');
    }

    public function getScoreDisplayAttribute(): string
    {
        if (empty($this->set_scores)) {
            return '-';
        }
        $parts = [];
        foreach ($this->set_scores as $set) {
            $t1 = $set['team1'] ?? 0;
            $t2 = $set['team2'] ?? 0;
            $parts[] = "{$t1}-{$t2}";
        }
        return implode(', ', $parts);
    }

    public function getRoundNameAttribute(): string
    {
        return match ($this->bracket_round) {
            1 => 'Quarterfinals',
            2 => 'Semifinals',
            3 => 'Championship Final',
            4 => 'Grand Final',
            default => 'Round ' . $this->bracket_round,
        };
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed' && !is_null($this->winner_id);
    }
}
