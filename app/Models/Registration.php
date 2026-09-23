<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'category', // Mens Double, Womens Double, Mens Single, Womens Single, Mixed
        'player1_id',
        'player2_id',
        'payment_status', // pending, paid, waived
        'payment_reference',
        'payment_receipt',
        'partner_status', // pending, confirmed, declined
        'seed',
    ];

    protected function casts(): array
    {
        return [
            'seed' => 'integer',
        ];
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function player1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player1_id');
    }

    public function player2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player2_id');
    }

    public function isDoubles(): bool
    {
        return in_array($this->category, ['Mens Double', 'Womens Double', 'Mixed']);
    }

    public function getTeamNameAttribute(): string
    {
        $p1 = $this->player1 ? $this->player1->name : 'TBD';
        if ($this->isDoubles()) {
            $p2 = $this->player2 ? $this->player2->name : ($this->partner_status === 'pending' ? 'Pending Partner' : 'TBD');
            return "{$p1} & {$p2}";
        }
        return $p1;
    }

    public function getAverageRatingAttribute(): float
    {
        $r1 = $this->player1 ? $this->player1->performance_rating : 1200.0;
        if ($this->isDoubles() && $this->player2) {
            $r2 = $this->player2->performance_rating;
            return round(($r1 + $r2) / 2, 2);
        }
        return round($r1, 2);
    }

    public function getPaymentReceiptUrlAttribute(): ?string
    {
        if ($this->payment_receipt) {
            return asset('storage/' . $this->payment_receipt);
        }
        return null;
    }

    public function getPaymentStatusBadgeColorAttribute(): string
    {
        return match ($this->payment_status) {
            'paid' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            'pending' => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
            'rejected' => 'bg-red-500/20 text-red-400 border-red-500/30',
            default => 'bg-slate-700/50 text-slate-300 border-slate-700',
        };
    }
}
