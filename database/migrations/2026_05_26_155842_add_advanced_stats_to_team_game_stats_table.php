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
        Schema::table('team_game_stats', function (Blueprint $table) {
            // Adding specific offensive and defensive ratings
            $table->decimal('offensive_ppp', 5, 3)->after('ppp')->nullable();
            $table->decimal('defensive_ppp', 5, 3)->after('offensive_ppp')->nullable();
        });
    }

    public function down()
    {
        Schema::table('team_game_stats', function (Blueprint $table) {
            $table->dropColumn(['offensive_ppp', 'defensive_ppp']);
        });
    }
};
