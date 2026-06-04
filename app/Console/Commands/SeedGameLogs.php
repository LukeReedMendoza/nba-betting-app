<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedGameLogs extends Command
{
    protected $signature = 'quant:seed-logs';

    public function handle()
    {
        $teams = DB::table('teams')->get();
        
        foreach ($teams as $team) {
            for ($i = 0; $i < 20; $i++) {
                DB::table('team_game_logs')->insert([
                    'team_id' => $team->id,
                    'game_date' => now()->subDays($i)->format('Y-m-d'),
                    'offensive_ppp' => rand(1050, 1200) / 1000,
                    'defensive_ppp' => rand(1050, 1200) / 1000,
                    'pace' => rand(95, 105),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            $this->info("Seeded 20 games for: {$team->name}");
        }
        $this->info('🚀 Database memory fully populated!');
    }
}