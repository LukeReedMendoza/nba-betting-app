<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ScrapeGameLogs extends Command
{
    protected $signature = 'quant:scrape-logs';
    protected $description = 'Pulls 100% REAL historical advanced game logs via Official NBA API';

    public function handle()
    {
        $this->info('Starting Pro Quant API: Fetching REAL JSON data from stats.nba.com...');

        // Step 1: Wipe the fake dummy data we seeded earlier
        DB::table('team_game_logs')->truncate();
        $this->line('🗑️ Cleared out all fake dummy data.');

        // Step 2: Hit the official NBA Advanced Stats JSON API (Last 20 Games per team)
        $url = 'https://stats.nba.com/stats/teamgamelogs?DateFrom=&DateTo=&GameSegment=&LastNGames=20&LeagueID=00&Location=&MeasureType=Advanced&Month=0&OpponentTeamID=0&Outcome=&PORound=0&PaceAdjust=N&PerMode=Totals&Period=0&PlusMinus=N&Rank=N&Season=2023-24&SeasonSegment=&SeasonType=Regular+Season&ShotClockRange=&TeamID=';

        $this->line('📡 Contacting NBA Servers (This takes a few seconds)...');

        // We MUST pass these exact headers or the NBA server will reject the connection
        $response = Http::withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
            'Referer' => 'https://www.nba.com/',
            'Origin' => 'https://www.nba.com',
            'Accept' => 'application/json, text/plain, */*',
        ])->timeout(30)->get($url);

        if ($response->failed()) {
            $this->error('Failed to reach NBA API. Check your internet connection.');
            return;
        }

        $data = $response->json();

        if (!isset($data['resultSets'][0])) {
            $this->error('Invalid JSON received from NBA API.');
            return;
        }

        // The NBA returns a single array of headers, and a massive array of rows
        $headers = $data['resultSets'][0]['headers'];
        $rows = $data['resultSets'][0]['rowSet'];

        // Dynamically find the column indexes so it never breaks
        $teamNameIdx = array_search('TEAM_NAME', $headers);
        $dateIdx = array_search('GAME_DATE', $headers);
        $offIdx = array_search('OFF_RATING', $headers);
        $defIdx = array_search('DEF_RATING', $headers);
        $paceIdx = array_search('PACE', $headers);

        $insertedCount = 0;
        $dbTeams = DB::table('teams')->get();

        foreach ($rows as $row) {
            $teamName = $row[$teamNameIdx];
            
            // Bulletproof matching logic
            $team = $dbTeams->first(function($t) use ($teamName) {
                $dbName = strtolower(trim($t->name));
                $apiName = strtolower(trim($teamName));
                
                if ($apiName === 'la clippers' && str_contains($dbName, 'los angeles clippers')) return true;
                
                return str_contains($dbName, $apiName) || str_contains($apiName, $dbName);
            });

            if (!$team) continue;

            $date = Carbon::parse($row[$dateIdx])->format('Y-m-d');
            
            // WMA Data Transformation: ORtg (Per 100) -> PPP (Per 1)
            $offPpp = (float)$row[$offIdx] / 100;
            $defPpp = (float)$row[$defIdx] / 100;
            $pace = (float)$row[$paceIdx];

            DB::table('team_game_logs')->updateOrInsert(
                ['team_id' => $team->id, 'game_date' => $date],
                [
                    'offensive_ppp' => $offPpp,
                    'defensive_ppp' => $defPpp,
                    'pace' => $pace,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
            $insertedCount++;
        }

        $this->info("🚀 SUCCESS: {$insertedCount} REAL NBA games successfully loaded into your database's memory!");
    }
}