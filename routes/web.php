<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BettingEngineController;
use App\Http\Controllers\AdminTeamController;

// The Admin Dashboard Routes
Route::get('/admin/teams', [AdminTeamController::class, 'index']);
Route::post('/admin/teams', [AdminTeamController::class, 'update']);
Route::post('/admin/teams/game', [AdminTeamController::class, 'storeGame'])->name('teams.game');

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-bet', [BettingEngineController::class, 'testEngine']);
Route::get('/wipe-db', function () {
    \Illuminate\Support\Facades\DB::table('team_game_logs')->truncate();
    return "✅ Database Wiped Clean! Go back to your dashboard.";
});