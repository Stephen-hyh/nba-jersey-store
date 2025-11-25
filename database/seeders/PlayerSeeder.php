<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lakers = Team::where('slug', 'la-lakers')->first();
        $warriors = Team::where('slug', 'golden-state-warriors')->first();
        $bulls = Team::where('slug', 'chicago-bulls')->first();
        $celtics = Team::where('slug', 'boston-celtics')->first();
        $heat = Team::where('slug', 'miami-heat')->first();

        $players = [
            // Lakers
            [
                'team_id' => $lakers->id,
                'name' => 'LeBron James',
                'slug' => 'lebron-james',
                'jersey_number' => '23',
                'position' => 'SF',
                'bio' => '4-time NBA champion and future Hall of Famer',
                'is_active' => true,
            ],
            [
                'team_id' => $lakers->id,
                'name' => 'Anthony Davis',
                'slug' => 'anthony-davis',
                'jersey_number' => '3',
                'position' => 'PF',
                'bio' => 'All-Star power forward',
                'is_active' => true,
            ],
            
            // Warriors
            [
                'team_id' => $warriors->id,
                'name' => 'Stephen Curry',
                'slug' => 'stephen-curry',
                'jersey_number' => '30',
                'position' => 'PG',
                'bio' => 'Greatest shooter in NBA history',
                'is_active' => true,
            ],
            [
                'team_id' => $warriors->id,
                'name' => 'Klay Thompson',
                'slug' => 'klay-thompson',
                'jersey_number' => '11',
                'position' => 'SG',
                'bio' => 'Splash Brother and 4-time NBA champion',
                'is_active' => true,
            ],
            
            // Bulls (Legends)
            [
                'team_id' => $bulls->id,
                'name' => 'Michael Jordan',
                'slug' => 'michael-jordan',
                'jersey_number' => '23',
                'position' => 'SG',
                'bio' => 'Greatest basketball player of all time',
                'is_active' => false,
            ],
            [
                'team_id' => $bulls->id,
                'name' => 'Scottie Pippen',
                'slug' => 'scottie-pippen',
                'jersey_number' => '33',
                'position' => 'SF',
                'bio' => '6-time NBA champion',
                'is_active' => false,
            ],
            
            // Celtics
            [
                'team_id' => $celtics->id,
                'name' => 'Jayson Tatum',
                'slug' => 'jayson-tatum',
                'jersey_number' => '0',
                'position' => 'SF',
                'bio' => 'All-Star forward',
                'is_active' => true,
            ],
            [
                'team_id' => $celtics->id,
                'name' => 'Jaylen Brown',
                'slug' => 'jaylen-brown',
                'jersey_number' => '7',
                'position' => 'SG',
                'bio' => 'All-Star guard',
                'is_active' => true,
            ],
            
            // Heat
            [
                'team_id' => $heat->id,
                'name' => 'Jimmy Butler',
                'slug' => 'jimmy-butler',
                'jersey_number' => '22',
                'position' => 'SF',
                'bio' => 'Heat Culture leader',
                'is_active' => true,
            ],
            [
                'team_id' => $heat->id,
                'name' => 'Bam Adebayo',
                'slug' => 'bam-adebayo',
                'jersey_number' => '13',
                'position' => 'C',
                'bio' => 'All-Star center',
                'is_active' => true,
            ],
        ];

        foreach ($players as $player) {
            Player::create($player);
        }
    }
}
