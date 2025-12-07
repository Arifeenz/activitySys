<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activity_team', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['activity_id', 'team_id']);
        });

        // Optional: Remove old column from activities?
        // Schema::table('activities', function (Blueprint $table) {
        //     $table->dropForeign(['target_team_id']);
        //     $table->dropColumn('target_team_id');
        // });
        // Keeping it for now might be safer or just ignore it. 
        // Let's ignore it in code, creating a hybrid for now is messy. 
        // Ideally we drop it, but let's just use the new table.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_team');
    }
};
