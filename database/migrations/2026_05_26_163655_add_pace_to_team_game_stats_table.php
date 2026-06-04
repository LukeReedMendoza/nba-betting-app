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
        // Adding pace right after our defensive stats
        $table->decimal('pace', 5, 2)->after('defensive_ppp')->nullable();
    });
}

public function down()
{
    Schema::table('team_game_stats', function (Blueprint $table) {
        $table->dropColumn('pace');
    });
}
};
