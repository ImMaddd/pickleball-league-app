<?php

namespace App\Livewire;

use App\Models\Leaderboard;
use Livewire\Component;

class LeaderboardTable extends Component
{
    public string $selectedCategory = 'All';
    public string $search = '';

    public array $categories = [
        'All' => 'Overall League Rankings',
        'Mens Single' => "Men's Singles",
        'Womens Single' => "Women's Singles",
        'Mens Double' => "Men's Doubles",
        'Womens Double' => "Women's Doubles",
        'Mixed' => 'Mixed Doubles',
    ];

    public function setCategory(string $category): void
    {
        $this->selectedCategory = $category;
    }

    public function render()
    {
        $query = Leaderboard::where('category', $this->selectedCategory)
            ->with('user')
            ->orderBy('rank');

        if (!empty(trim($this->search))) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . trim($this->search) . '%');
            });
        }

        $standings = $query->take(25)->get();

        return view('livewire.leaderboard-table', [
            'standings' => $standings,
        ]);
    }
}
