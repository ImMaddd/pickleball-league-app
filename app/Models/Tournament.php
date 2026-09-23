<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'location',
        'start_date',
        'end_date',
        'status', // registration_open, active, completed
        'banner_url',
        'max_participants',
        'entry_fee',
        'payment_qr_code',
        'payment_instructions',
        'categories',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'max_participants' => 'integer',
            'entry_fee' => 'float',
            'categories' => 'array',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === 'registration_open';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'registration_open' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            'active' => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
            'completed' => 'bg-slate-500/20 text-slate-400 border-slate-500/30',
            default => 'bg-gray-500/20 text-gray-400 border-gray-500/30',
        };
    }

    public function getFormattedEntryFeeAttribute(): string
    {
        return '₱' . number_format($this->entry_fee ?? 1500.00, 2);
    }

    public function getPaymentQrUrlAttribute(): string
    {
        if ($this->payment_qr_code) {
            return asset('storage/' . $this->payment_qr_code);
        }
        return asset('images/default-qr.svg');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'registration_open' => 'Registration Open',
            'active' => 'Active Tournament',
            'completed' => 'Completed',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public static function allAvailableCategories(): array
    {
        return [
            'Mens Single' => [
                'label' => "Men's Singles",
                'short' => "MS",
                'type' => 'Singles',
                'color' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
            ],
            'Womens Single' => [
                'label' => "Women's Singles",
                'short' => "WS",
                'type' => 'Singles',
                'color' => 'bg-pink-500/20 text-pink-400 border-pink-500/30',
            ],
            'Mens Double' => [
                'label' => "Men's Doubles",
                'short' => "MD",
                'type' => 'Doubles',
                'color' => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
            ],
            'Womens Double' => [
                'label' => "Women's Doubles",
                'short' => "WD",
                'type' => 'Doubles',
                'color' => 'bg-purple-500/20 text-purple-400 border-purple-500/30',
            ],
            'Mixed' => [
                'label' => 'Mixed Doubles',
                'short' => 'XD',
                'type' => 'Doubles',
                'color' => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
            ],
        ];
    }

    public function getCategoriesListAttribute(): array
    {
        if (is_array($this->categories) && !empty($this->categories)) {
            return $this->categories;
        }

        return ['Mens Single', 'Womens Single', 'Mens Double', 'Womens Double', 'Mixed'];
    }

    public function getCategoryDetailsAttribute(): array
    {
        $all = self::allAvailableCategories();
        $details = [];

        foreach ($this->categories_list as $cat) {
            if (isset($all[$cat])) {
                $details[$cat] = $all[$cat];
            } else {
                $details[$cat] = [
                    'label' => $cat,
                    'short' => substr($cat, 0, 2),
                    'type' => 'Division',
                    'color' => 'bg-lime-500/20 text-lime-400 border-lime-500/30',
                ];
            }
        }

        return $details;
    }

    public function hasCategory(string $category): bool
    {
        return in_array($category, $this->categories_list);
    }
}
