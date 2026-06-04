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
    Schema::table('team_game_logs', function (Blueprint $table) {
        $table->boolean('is_home')->default(true)->after('team_id');
    });
}

public function down()
{
    Schema::table('team_game_logs', function (Blueprint $table) {
        $table->dropColumn('is_home');
    });
}
};
