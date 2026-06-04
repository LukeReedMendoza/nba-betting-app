<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlayerSeeder extends Seeder
{
    public function run()
    {
        $stars = [
            // ==========================================
            // TIER 1: THE SYSTEM / MVP LEVEL (0.060 PPP)
            // ==========================================
            // Missing these guys completely collapses the offense or defense.
            ['team_id' => 8,  'name' => 'Nikola Jokic', 'epm' => 0.060, 'is_star' => true],
            ['team_id' => 7,  'name' => 'Luka Doncic', 'epm' => 0.060, 'is_star' => true],
            ['team_id' => 21, 'name' => 'Shai Gilgeous-Alexander', 'epm' => 0.060, 'is_star' => true],
            ['team_id' => 17, 'name' => 'Giannis Antetokounmpo', 'epm' => 0.060, 'is_star' => true],
            ['team_id' => 23, 'name' => 'Joel Embiid', 'epm' => 0.060, 'is_star' => true],
            ['team_id' => 27, 'name' => 'Victor Wembanyama', 'epm' => 0.060, 'is_star' => true],

            // ==========================================
            // TIER 2: SUPERSTARS / ALL-NBA (0.040 PPP)
            // ==========================================
            // Elite shot creators or generational talents.
            ['team_id' => 2,  'name' => 'Jayson Tatum', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 10, 'name' => 'Stephen Curry', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 14, 'name' => 'LeBron James', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 14, 'name' => 'Anthony Davis', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 24, 'name' => 'Kevin Durant', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 24, 'name' => 'Devin Booker', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 18, 'name' => 'Anthony Edwards', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 20, 'name' => 'Jalen Brunson', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 12, 'name' => 'Tyrese Haliburton', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 6,  'name' => 'Donovan Mitchell', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 26, 'name' => 'De\'Aaron Fox', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 13, 'name' => 'Kawhi Leonard', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 15, 'name' => 'Ja Morant', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 23, 'name' => 'Tyrese Maxey', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 2,  'name' => 'Jaylen Brown', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 21, 'name' => 'Jalen Williams', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 22, 'name' => 'Paolo Banchero', 'epm' => 0.040, 'is_star' => true],
            ['team_id' => 27, 'name' => 'Stephon Castle', 'epm' => 0.040, 'is_star' => true],

            // ==========================================
            // TIER 3: ELITE IMPACT / ALL-STARS (0.020 PPP)
            // ==========================================
            // Defensive anchors, elite playmakers, and high-level 2nd/3rd options.
            ['team_id' => 8,  'name' => 'Jamal Murray', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 18, 'name' => 'Rudy Gobert', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 20, 'name' => 'Karl-Anthony Towns', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 16, 'name' => 'Bam Adebayo', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 16, 'name' => 'Jimmy Butler', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 26, 'name' => 'Domantas Sabonis', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 7,  'name' => 'Kyrie Irving', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 21, 'name' => 'Chet Holmgren', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 2,  'name' => 'Derrick White', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 2,  'name' => 'Kristaps Porzingis', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 23, 'name' => 'Paul George', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 29, 'name' => 'Lauri Markkanen', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 1,  'name' => 'Trae Young', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 11, 'name' => 'Alperen Sengun', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 28, 'name' => 'Scottie Barnes', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 26, 'name' => 'DeMar DeRozan', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 6,  'name' => 'Evan Mobley', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 8,  'name' => 'Aaron Gordon', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 2,  'name' => 'Jrue Holiday', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 12, 'name' => 'Pascal Siakam', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 22, 'name' => 'Franz Wagner', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 15, 'name' => 'Desmond Bane', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 19, 'name' => 'Zion Williamson', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 15, 'name' => 'Jaren Jackson Jr.', 'epm' => 0.020, 'is_star' => true],
            ['team_id' => 20, 'name' => 'Mikal Bridges', 'epm' => 0.020, 'is_star' => true],
        ];

        foreach ($stars as $player) {
            // updateOrInsert prevents duplicates so we can safely run this command multiple times
            DB::table('players')->updateOrInsert(
                ['name' => $player['name']], // Check if player already exists
                [
                    'team_id' => $player['team_id'],
                    'epm' => $player['epm'],
                    'is_star' => $player['is_star'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}