<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FetchNbaStats extends Command
{
    protected $signature = 'nba:fetch-stats {date?}';
    protected $description = 'Generates mock box scores to test the betting math engine.';

    public function handle()
    {
        $targetDate = $this->argument('date') ?? Carbon::yesterday()->format('Y-m-d');
        $this->info("Generating mock NBA stats for: {$targetDate}");

        // Grab two random teams from the database to simulate a game
        $teams = DB::table('teams')->inRandomOrder()->take(2)->get();

        if ($teams->count() < 2) {
            $this->error("No teams found! Did you seed your teams table?");
            return;
        }

        $gameId = rand(10000, 99999); // Fake game ID

        foreach ($teams as $team) {
            // Generate realistic random NBA team stats
            $points = rand(95, 125);
            $fga = rand(80, 95);
            $fta = rand(15, 30);
            $oreb = rand(8, 15);
            $tov = rand(10, 18);

            // Our official Possession Formula
            $possessions = $fga + (0.44 * $fta) - $oreb + $tov;
            
            // Calculate PPP
            $ppp = $possessions > 0 ? ($points / $possessions) : 0;

            // Save to database
            DB::table('team_game_stats')->insert([
                'game_id' => $gameId,
                'team_id' => $team->id,
                'points' => $points,
                'fga' => $fga,
                'fta' => $fta,
                'oreb' => $oreb,
                'tov' => $tov,
                'possessions' => round($possessions, 2),
                'ppp' => round($ppp, 3),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->line("Mocked Game {$gameId} | Team {$team->abbreviation} | PPP: " . round($ppp, 3));
        }

        $this->info("✅ Database successfully updated with mock advanced stats!");
    }
}