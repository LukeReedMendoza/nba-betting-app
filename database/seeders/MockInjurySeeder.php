<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MockInjurySeeder extends Seeder
{
    public function run()
    {
        // 1. Find Wemby in the database
        $wemby = DB::table('players')->where('name', 'Victor Wembanyama')->first();

        if ($wemby) {
            // 2. Add him to today's injury report
            DB::table('injuries')->updateOrInsert(
                [
                    'player_id' => $wemby->id,
                    'game_date' => Carbon::today()->toDateString(), // Exact date today
                ],
                [
                    'status' => 'Out',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            
            $this->command->info("🚨 Alert: Victor Wembanyama has been officially marked OUT for today's games.");
        }
    }
}