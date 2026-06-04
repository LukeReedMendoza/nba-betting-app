<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Symfony\Component\DomCrawler\Crawler;
use Carbon\Carbon;

class ScanLiveOdds extends Command
{
    protected $signature = 'quant:scan';
    protected $description = 'Scrapes injuries, calculates EPM true power, and finds +EV bets.';

    public function handle()
    {
        $this->info('Starting Quantitative Scan...');

        // Step 1: Scrape Live Injuries
        $this->scrapeInjuries();

        // Step 2: Fetch Pinnacle Odds (We will paste your Engine Controller math here next)
        $this->info('Injuries updated. Ready to scan Pinnacle odds...');
        
        // (Odds logic placeholder - we will move the math here after the webhook is ready!)

        $this->info('Scan Complete!');
    }

    /**
     * The Web Scraper: Visits CBS Sports and updates the local database
     */
   /**
     * The Web Scraper: Visits Basketball-Reference and updates the local database
     */
    private function scrapeInjuries()
    {
        $this->info('CBS blocked us. Pivoting to Basketball-Reference...');

        // 1. Hit the developer-friendly quant database
        $response = Http::withoutVerifying()
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0 Safari/537.36'
            ])->get('https://www.basketball-reference.com/friv/injuries.fcgi');

        if ($response->failed()) {
            $this->error('Failed to connect to Basketball-Reference.');
            return;
        }

        // 2. Load the HTML into the Crawler
        $html = $response->body();
        $crawler = new Crawler($html);

        // 3. Get all the top-tier players from our database
        $trackedPlayers = DB::table('players')->get();

        // 4. Wipe today's current injury board clean before scanning
        DB::table('injuries')->whereDate('game_date', Carbon::today())->delete();

        // 5. Hunt for the names in the Basketball-Reference table
        // B-Ref stores players in a table with the ID "injuries"
        $crawler->filter('#injuries tbody tr')->each(function (Crawler $node) use ($trackedPlayers) {
            $playerNameNode = $node->filter('th[data-stat="player"]');
            $statusNode = $node->filter('td[data-stat="note"]');

            if ($playerNameNode->count() > 0 && $statusNode->count() > 0) {
                $scrapedName = trim($playerNameNode->text());
                $scrapedStatus = trim($statusNode->text());

                // If B-Ref says they are Out or Day-to-Day, we trigger the penalty
                if (str_contains(strtolower($scrapedStatus), 'out') || str_contains(strtolower($scrapedStatus), 'day-to-day') || str_contains(strtolower($scrapedStatus), 'day to day')) {
                    $playerMatch = $trackedPlayers->firstWhere('name', $scrapedName);
                    
                    if ($playerMatch) {
                        DB::table('injuries')->insert([
                            'player_id' => $playerMatch->id,
                            'game_date' => Carbon::today()->toDateString(),
                            'status' => 'Out',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $this->warn("🚨 INJURY DETECTED: {$scrapedName} is marked OUT on B-Ref.");
                    }
                }
            }
        });

        $this->info('Injury scrape finished perfectly.');
    }
}