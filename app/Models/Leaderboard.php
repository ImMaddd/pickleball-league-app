<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leaderboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'rank',
        'wins',
        'losses',
        'win_ratio',
        'points_scored',
        'points_conceded',
        'point_differential',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'rank' => 'integer',
            'wins' => 'integer',
            'losses' => 'integer',
            'win_ratio' => 'float',
            'points_scored' => 'integer',
            'points_conceded' => 'integer',
            'point_differential' => 'integer',
            'rating' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
