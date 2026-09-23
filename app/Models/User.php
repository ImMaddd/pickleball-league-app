<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'total_wins',
        'total_losses',
        'performance_rating',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_wins' => 'integer',
            'total_losses' => 'integer',
            'performance_rating' => 'float',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getWinRateAttribute(): float
    {
        $total = $this->total_wins + $this->total_losses;
        return $total > 0 ? round(($this->total_wins / $total) * 100, 1) : 0.0;
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->name));
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }
        return $initials ?: 'PB';
    }

    public function registrationsAsPlayer1(): HasMany
    {
        return $this->hasMany(Registration::class, 'player1_id');
    }

    public function registrationsAsPlayer2(): HasMany
    {
        return $this->hasMany(Registration::class, 'player2_id');
    }

    public function leaderboardEntries(): HasMany
    {
        return $this->hasMany(Leaderboard::class, 'user_id');
    }

    public function pendingPartnerInvites(): HasMany
    {
        return $this->hasMany(Registration::class, 'player2_id')
            ->where('partner_status', 'pending');
    }
}
