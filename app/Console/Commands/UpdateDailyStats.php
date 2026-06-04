<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Symfony\Component\DomCrawler\Crawler;

class UpdateDailyStats extends Command
{
    protected $signature = 'quant:update-stats';
    protected $description = 'Scrapes daily Pace, ORtg, and DRtg from Basketball-Reference with X-Ray diagnostics.';

    public function handle()
    {
        $this->info('Initializing Morning Data Scrape...');

        $teams = DB::table('teams')->get();
        if ($teams->count() === 0) {
            $this->error('🚨 ERROR: Your local "teams" table is totally empty! You need to seed the NBA teams into your database first.');
            return;
        }

        // 1. Stealth fetch the Advanced Stats page
        $response = Http::withoutVerifying()
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])->get('https://www.basketball-reference.com/leagues/NBA_2024.html');

        $html = $response->body();

        if (str_contains(strtolower($html), 'pardon our interruption')) {
            $this->error('🚨 ERROR: Basketball-Reference blocked us with a Captcha firewall!');
            return;
        }

        // 2. Extract the table ignoring the HTML comments
        if (preg_match('/<table[^>]*id="advanced-team"[^>]*>.*?<\/table>/is', $html, $matches)) {
            $tableHtml = $matches[0];
            $crawler = new Crawler($tableHtml);
        } else {
            $this->error('🚨 ERROR: Could not find the "advanced-team" table in the HTML.');
            return;
        }

        $this->info('✅ Table found! Extracting stats...');
        $updatedCount = 0;

        // 3. Loop through the table using BULLETPROOF SELECTORS
        $crawler->filter('tbody tr')->each(function (Crawler $node) use ($teams, &$updatedCount) {
            if ($node->attr('class') === 'thead') return;

            // FIX: Removed the strict 'td' requirement and checked for 'team'
            $teamNameNode = $node->filter('[data-stat="team"] a, [data-stat="team_name"] a')->first();
            $offRtgNode = $node->filter('[data-stat="off_rtg"]')->first();
            $defRtgNode = $node->filter('[data-stat="def_rtg"]')->first();
            $paceNode = $node->filter('[data-stat="pace"]')->first();

            // If we successfully found the columns in this row
            if ($teamNameNode->count() > 0 && $offRtgNode->count() > 0) {
                $scrapedName = trim($teamNameNode->text());
                $rawOffRtg = (float) trim($offRtgNode->text());
                $rawDefRtg = (float) trim($defRtgNode->text());
                $pace = (float) trim($paceNode->text());

                $offensivePPP = $rawOffRtg / 100;
                $defensivePPP = $rawDefRtg / 100;

             // --- THE NORMALIZER FIX ---
                // 1. Strip out B-Ref asterisks and make it lowercase
                $cleanScrapedName = strtolower(trim(str_replace('*', '', $scrapedName)));

                // 2. The Alias Dictionary (Catching notorious NBA naming bugs)
                $aliases = [
                    'los angeles clippers' => 'la clippers',
                    'la clippers' => 'los angeles clippers',
                    'portland trail blazers' => 'portland trailblazers', // Another common one!
                ];

                $searchName = isset($aliases[$cleanScrapedName]) ? $aliases[$cleanScrapedName] : $cleanScrapedName;

                // 3. Case-insensitive search using BOTH the scraped name and the alias
                $teamMatch = $teams->first(function($team) use ($cleanScrapedName, $searchName) {
                    $dbNameLower = strtolower(trim($team->name));
                    return str_contains($cleanScrapedName, $dbNameLower) || 
                           str_contains($dbNameLower, $cleanScrapedName) ||
                           str_contains($searchName, $dbNameLower) || 
                           str_contains($dbNameLower, $searchName);
                });

              if ($teamMatch) {
                    DB::table('team_game_stats')->updateOrInsert(
                        ['team_id' => $teamMatch->id],
                        [
                            'game_id' => 0,       
                            'points' => 0,        
                            'fga' => 0,     
                            'fta' => 0,     
                            'oreb' => 0,
                            'tov' => 0,
                            'possessions' => 0,
                            'ppp' => 0,
                            'offensive_ppp' => $offensivePPP,
                            'defensive_ppp' => $defensivePPP,
                            'pace' => $pace,
                            'updated_at' => now(),
                        ]
                    );
                    $this->line("🟢 Updated {$teamMatch->name}: {$offensivePPP} OFF | {$defensivePPP} DEF | {$pace} PACE");
                    $updatedCount++;
                } else {
                    $this->warn("⚠️ Mismatch: Scraped '{$cleanScrapedName}' but couldn't find it in DB.");
                }
            }
        });

        if ($updatedCount > 0) {
            $this->info("🏆 SUCCESS: {$updatedCount} Teams successfully updated!");
        } else {
            $this->error("🚨 ERROR: Still 0 teams updated. The DOM elements might be completely missing.");
        }
    }
}