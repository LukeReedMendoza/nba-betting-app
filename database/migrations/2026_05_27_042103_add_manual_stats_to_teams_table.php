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
    Schema::table('teams', function (Blueprint $table) {
        $table->decimal('manual_off_ppp', 5, 3)->default(1.150);
        $table->decimal('manual_def_ppp', 5, 3)->default(1.150);
        $table->decimal('manual_pace', 5, 2)->default(100.00);
    });
}

public function down()
{
    Schema::table('teams', function (Blueprint $table) {
        $table->dropColumn(['manual_off_ppp', 'manual_def_ppp', 'manual_pace']);
    });
}
};
