<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BettingEngineController extends Controller
{
    public function testEngine()
    {
        $totalBankrollPhp = 10000; 
        $analyzedGames = []; 
        $tiredTeamsToday = $this->getTeamsOnB2B();

        // 1. Fetch live NBA spreads
        $response = Http::get('https://api.the-odds-api.com/v4/sports/basketball_nba/odds', [
            'apiKey' => env('ODDS_API_KEY'),
            'regions' => 'us',
            'markets' => 'spreads',
            'bookmakers' => 'pinnacle',
        ]);

        if ($response->failed()) {
            return "Failed to fetch live odds. Check your API key!";
        }

        $liveGames = $response->json();
        $globalInjuries = $this->fetchGlobalInjuries();

        foreach ($liveGames as $game) {
            $homeTeamName = $game['home_team'];
            $awayTeamName = $game['away_team'];

            $bookieSpread = 0;
            $bookieDecimalOdds = 1.0;
            
            if (empty($game['bookmakers'])) continue;
            
            $outcomes = $game['bookmakers'][0]['markets'][0]['outcomes'];
            foreach ($outcomes as $outcome) {
                if ($outcome['name'] == $homeTeamName) {
                    $bookieSpread = $outcome['point'] ?? 0; 
                    $bookieDecimalOdds = $outcome['price'] ?? 1.0; 
                }
            }

            $homeStats = $this->getAdvancedTeamStats($homeTeamName);
            $awayStats = $this->getAdvancedTeamStats($awayTeamName);

            $homeExpectedRawPPP = ($homeStats['off'] + $awayStats['def']) / 2;
            $awayExpectedRawPPP = ($awayStats['off'] + $homeStats['def']) / 2;

            $homeInjuryPenalty = $this->getInjuryPenalty($homeTeamName, $globalInjuries);
            $awayInjuryPenalty = $this->getInjuryPenalty($awayTeamName, $globalInjuries);
            
            $homeB2BPenalty = $this->getScheduleFatigue($homeTeamName, $tiredTeamsToday);
            $awayB2BPenalty = $this->getScheduleFatigue($awayTeamName, $tiredTeamsToday);
            
            $homeHCA = 0.020; 
            $homeTruePower = $homeExpectedRawPPP + $homeHCA - $homeInjuryPenalty - $homeB2BPenalty;
            $awayTruePower = $awayExpectedRawPPP - $awayInjuryPenalty - $awayB2BPenalty;

            $homePace = $homeStats['pace'];
            $awayPace = $awayStats['pace'];
            $expectedGamePace = ($homePace + $awayPace) / 2; 
            
            $systemProjectedMargin = ($homeTruePower - $awayTruePower) * $expectedGamePace;
            $isPlusEV = $systemProjectedMargin > abs($bookieSpread) && $bookieSpread < 0;
            
            $suggestedBet = 0;
            if ($isPlusEV) {
                $trueProb = ($homeTruePower / ($homeTruePower + $awayTruePower));
                $kellyPercentage = (($trueProb * $bookieDecimalOdds) - 1) / ($bookieDecimalOdds - 1);
                $safeKellyPercentage = max(0, $kellyPercentage / 4); 
                $suggestedBet = $totalBankrollPhp * $safeKellyPercentage;
                
                $suggestedBet = round($suggestedBet / 50) * 50;
                if ($suggestedBet < 100) {
                    $isPlusEV = false; 
                    $suggestedBet = 0;
                }

                if ($isPlusEV && $suggestedBet > 0) {
                    $webhookUrl = env('DISCORD_WEBHOOK_URL');
                    if ($webhookUrl) {
                        Http::post($webhookUrl, [
                            'embeds' => [[
                                'title' => '🚨 +EV EDGE DETECTED 🚨',
                                'color' => 65384, 
                                'fields' => [
                                    ['name' => 'Matchup', 'value' => $awayTeamName . ' @ ' . $homeTeamName, 'inline' => false],
                                    ['name' => 'System Spread', 'value' => (string) round($systemProjectedMargin, 2), 'inline' => true],
                                    ['name' => 'Bookie Line', 'value' => (string) $bookieSpread, 'inline' => true],
                                    ['name' => 'Suggested Kelly Bet', 'value' => '₱' . number_format($suggestedBet, 2), 'inline' => false]
                                ],
                                'footer' => ['text' => 'Pro Quant Engine • Live Matrix'],
                                'timestamp' => now()->toIso8601String()
                            ]]
                        ]);
                    }
                }
            }

            $analyzedGames[] = [
                'homeTeam' => $homeTeamName,
                'awayTeam' => $awayTeamName,
                'homeTruePower' => $homeTruePower,
                'awayTruePower' => $awayTruePower,
                'expectedPace' => round($expectedGamePace, 1),
                'projectedSpread' => round($systemProjectedMargin, 2),
                'bookieSpread' => abs($bookieSpread),
                'isPlusEV' => $isPlusEV,
                'suggestedBet' => $suggestedBet
            ];
        }

        $teams = DB::table('teams')->orderBy('name')->get();
        $teamLogs = [];
        foreach ($teams as $team) {
            $recentGames = DB::table('team_game_logs')->where('team_id', $team->id)->orderBy('game_date', 'desc')->limit(20)->get();
            $team->manual_off_ppp = $recentGames->isEmpty() ? 1.150 : $recentGames->avg('offensive_ppp');
            $team->manual_def_ppp = $recentGames->isEmpty() ? 1.150 : $recentGames->avg('defensive_ppp');
            $team->manual_pace = $recentGames->isEmpty() ? 100.0 : $recentGames->avg('pace');
            $teamLogs[$team->id] = $recentGames;
        }

        $starWeights = DB::table('players')->pluck('epm', 'name')->toArray();

        return view('nba-dashboard', [
            'games' => $analyzedGames,
            'teams' => $teams,
            'teamLogs' => $teamLogs,
            'globalInjuries' => $globalInjuries,
            'starWeights' => $starWeights
        ]);
    }

    private function fetchGlobalInjuries()
    {
        return Cache::remember('global_nba_injuries', 3600, function () {
            try {
                $response = Http::timeout(5)->get('https://site.web.api.espn.com/apis/common/v3/sports/basketball/nba/injuries');
                $injuries = [];
                
                if ($response->successful() && isset($response->json()['injuries'])) {
                    foreach ($response->json()['injuries'] as $teamNode) {
                        $teamName = $teamNode['team']['displayName'] ?? 'Unknown';
                        if (isset($teamNode['injuries'])) {
                            foreach ($teamNode['injuries'] as $inj) {
                                $status = $inj['status'] ?? 'Unknown';
                                if (in_array($status, ['Out', 'Day-To-Day'])) {
                                    $injuries[] = [
                                        'player_name' => $inj['athlete']['displayName'] ?? 'Unknown',
                                        'team_name' => $teamName,
                                        'status' => $status
                                    ];
                                }
                            }
                        }
                    }
                    return $injuries;
                }
            } catch (\Exception $e) {
                Log::error("Injury API Failed: " . $e->getMessage());
            }

            // FAILSAVE: Return an empty array. No fake data. 
            return [];
        });
    }

    private function getInjuryPenalty($teamName, $globalInjuries)
    {
        $penalty = 0;
        $teamInjuries = array_filter($globalInjuries, function($inj) use ($teamName) {
            return strtolower($inj['team_name']) === strtolower($teamName) && $inj['status'] === 'Out';
        });

        $stars = DB::table('players')
            ->join('teams', 'players.team_id', '=', 'teams.id')
            ->where('teams.name', $teamName)
            ->pluck('epm', 'players.name')
            ->toArray();

        foreach ($teamInjuries as $injuredPlayer) {
            $playerName = $injuredPlayer['player_name'];
            if (array_key_exists($playerName, $stars)) {
                $penalty += $stars[$playerName];
            }
        }
        return $penalty;
    }

    private function getAdvancedTeamStats($teamName)
    {
        $team = DB::table('teams')->where('name', $teamName)->first();
        if (!$team) return ['off' => 1.150, 'def' => 1.150, 'pace' => 100.0];
        $recentGames = DB::table('team_game_logs')->where('team_id', $team->id)->orderBy('game_date', 'desc')->limit(20)->get();
        if ($recentGames->isEmpty()) return ['off' => 1.150, 'def' => 1.150, 'pace' => 100.0];

        return [
            'off' => round($recentGames->avg('offensive_ppp'), 3),
            'def' => round($recentGames->avg('defensive_ppp'), 3),
            'pace' => round($recentGames->avg('pace'), 1)
        ];
    }

    private function getTeamsOnB2B()
    {
        $yesterday = now()->timezone('America/New_York')->subDay()->format('Ymd');
        $response = Http::get("https://site.api.espn.com/apis/site/v2/sports/basketball/nba/scoreboard?dates={$yesterday}");
        if ($response->failed()) return [];

        $games = $response->json()['events'] ?? [];
        $b2bTeams = [];
        foreach ($games as $game) {
            if (isset($game['competitions'][0]['competitors'])) {
                foreach ($game['competitions'][0]['competitors'] as $competitor) {
                    $b2bTeams[] = strtolower(trim($competitor['team']['displayName']));
                }
            }
        }
        return $b2bTeams;
    }

    private function getScheduleFatigue($teamName, $tiredTeamsToday)
    {
        $cleanName = strtolower(trim($teamName));
        $aliases = ['la clippers' => 'los angeles clippers', 'los angeles clippers' => 'la clippers', 'portland trail blazers' => 'portland trailblazers'];
        $searchName = isset($aliases[$cleanName]) ? $aliases[$cleanName] : $cleanName;
        if (in_array($cleanName, $tiredTeamsToday) || in_array($searchName, $tiredTeamsToday)) return 0.020; 
        return 0; 
    }
}