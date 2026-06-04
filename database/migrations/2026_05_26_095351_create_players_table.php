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
    Schema::create('players', function (Blueprint $table) {
        $table->unsignedBigInteger('id')->primary(); // The API's specific Player ID
        
        // Foreign Key linking to the teams table
        $table->unsignedBigInteger('team_id'); 
        
        $table->string('name');
        
        // EPM (Star Player Impact) - Nullable because rookies might not have data yet
        $table->decimal('epm', 3, 1)->nullable(); 
        
        // 1 = MVP, 2 = All-Star, 3 = Starter, 0 = Replaceable Role Player
        $table->integer('impact_tier')->default(0); 
        
        // Our boolean trigger for the injury middleware
        $table->boolean('is_injured')->default(false); 
        
        $table->timestamps();

        // The actual Foreign Key constraint
        // If a team gets deleted (e.g., Seattle SuperSonics), delete their players too
        $table->foreign('team_id')
              ->references('id')
              ->on('teams')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
