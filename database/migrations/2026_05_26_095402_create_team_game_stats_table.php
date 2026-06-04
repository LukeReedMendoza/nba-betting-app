<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('team_game_stats', function (Blueprint $table) {
        $table->id();
        $table->foreignId('game_id');
        $table->foreignId('team_id');
        $table->integer('points');
        $table->integer('fga'); // Field Goal Attempts
        $table->integer('fta'); // Free Throw Attempts
        $table->integer('oreb'); // Offensive Rebounds
        $table->integer('tov'); // Turnovers
        $table->decimal('possessions', 5, 2); // Calculated loops
        $table->decimal('ppp', 4, 3); // Points Per Possession rating
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_game_stats');
    }
    
};
