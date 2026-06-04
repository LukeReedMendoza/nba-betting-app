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
    Schema::create('teams', function (Blueprint $table) {
        // We use unsignedBigInteger instead of id() to manually insert the API's ID
        $table->unsignedBigInteger('id')->primary(); 
        
        $table->string('name'); // e.g., "Los Angeles Lakers"
        $table->string('abbreviation', 3); // e.g., "LAL"
        
        // The Home Court Buff (HCA) - Defaults to +0.020 PPP
        $table->decimal('home_court_boost', 4, 3)->default(0.020); 
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
