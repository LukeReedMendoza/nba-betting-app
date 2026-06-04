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
        Schema::create('team_game_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id'); 
            $table->date('game_date'); // CRITICAL: So we can sort by newest!
            $table->decimal('offensive_ppp', 5, 3);
            $table->decimal('defensive_ppp', 5, 3);
            $table->decimal('pace', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_game_logs');
    }
};
