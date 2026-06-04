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
        Schema::create('injuries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->onDelete('cascade');
            $table->date('game_date'); // The specific day they are out
            $table->string('status'); // 'Out', 'Questionable', 'Doubtful'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('injuries');
    }
};
