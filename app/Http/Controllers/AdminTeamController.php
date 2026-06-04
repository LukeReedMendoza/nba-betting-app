<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTeamController extends Controller
{
    public function index()
    {
        $teams = DB::table('teams')->orderBy('name')->get();
        return view('admin.teams', compact('teams'));
    }

    public function update(Request $request)
    {
        foreach ($request->stats as $teamId => $stat) {
            if (empty($stat['pts']) || empty($stat['opp_pts'])) {
                continue;
            }

            $offPossessions = $stat['fga'] - $stat['oreb'] + $stat['tov'] + (0.44 * $stat['fta']);
            $offensivePpp = $offPossessions > 0 ? ($stat['pts'] / $offPossessions) : 0;

            $defPossessions = $stat['opp_fga'] - $stat['opp_oreb'] + $stat['opp_tov'] + (0.44 * $stat['opp_fta']);
            $defensivePpp = $defPossessions > 0 ? ($stat['opp_pts'] / $defPossessions) : 0;

            $calculatedPace = ($offPossessions + $defPossessions) / 2;

            DB::table('team_game_logs')->insert([
                'team_id' => $teamId,
                'game_date' => now(), 
                'offensive_ppp' => round($offensivePpp, 3),
                'defensive_ppp' => round($defensivePpp, 3),
                'pace' => round($calculatedPace, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect('/test-bet')->with('success', 'New Game Logged! PPP & Pace Automatically Calculated.');
    }

    public function storeGame(Request $request)
    {
        $homeData = $request->home;
        $awayData = $request->away;

        if (empty($homeData['team_id']) || empty($awayData['team_id']) || $homeData['team_id'] == $awayData['team_id']) {
            return redirect()->back()->with('error', 'Please select two different teams!');
        }

        $homePoss = $homeData['fga'] - $homeData['oreb'] + $homeData['tov'] + (0.44 * $homeData['fta']);
        $homeOffPpp = $homePoss > 0 ? ($homeData['pts'] / $homePoss) : 0;

        $awayPoss = $awayData['fga'] - $awayData['oreb'] + $awayData['tov'] + (0.44 * $awayData['fta']);
        $awayOffPpp = $awayPoss > 0 ? ($awayData['pts'] / $awayPoss) : 0;

        $matchPace = ($homePoss + $awayPoss) / 2;
        $timestamp = now();

        // Insert Home Team log
        DB::table('team_game_logs')->insert([
            'team_id' => $homeData['team_id'],
            'is_home' => true,
            'game_date' => $timestamp,
            'offensive_ppp' => round($homeOffPpp, 3),
            'defensive_ppp' => round($awayOffPpp, 3), 
            'pace' => round($matchPace, 1),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert Away Team log
        DB::table('team_game_logs')->insert([
            'team_id' => $awayData['team_id'],
            'is_home' => false,
            'game_date' => clone $timestamp, 
            'offensive_ppp' => round($awayOffPpp, 3),
            'defensive_ppp' => round($homeOffPpp, 3), 
            'pace' => round($matchPace, 1),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/test-bet')->with('success', 'Master Head-to-Head Box Score Processed for Both Teams!');
    }
}