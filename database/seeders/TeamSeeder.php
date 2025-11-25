<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            [
                'name' => 'L.A. Lakers',
                'slug' => 'la-lakers',
                'conference' => 'Western',
                'division' => 'Pacific',
                'description' => '17-time NBA champions, one of the most iconic franchises in basketball history.',
                'is_active' => true,
            ],
            [
                'name' => 'Golden State Warriors',
                'slug' => 'golden-state-warriors',
                'conference' => 'Western',
                'division' => 'Pacific',
                'description' => 'Known for their dynasty in the 2010s with multiple championships.',
                'is_active' => true,
            ],
            [
                'name' => 'Chicago Bulls',
                'slug' => 'chicago-bulls',
                'conference' => 'Eastern',
                'division' => 'Central',
                'description' => 'Home to Michael Jordan and six NBA championships in the 90s.',
                'is_active' => true,
            ],
            [
                'name' => 'Boston Celtics',
                'slug' => 'boston-celtics',
                'conference' => 'Eastern',
                'division' => 'Atlantic',
                'description' => 'The most successful franchise in NBA history with 17 championships.',
                'is_active' => true,
            ],
            [
                'name' => 'Miami Heat',
                'slug' => 'miami-heat',
                'conference' => 'Eastern',
                'division' => 'Southeast',
                'description' => 'Three-time NBA champions known for their Heat Culture.',
                'is_active' => true,
            ],
        ];

        foreach ($teams as $team) {
            Team::create($team);
        }
    }
}
