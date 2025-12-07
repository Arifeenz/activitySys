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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->string('location');
            $table->integer('max_participants')->nullable();
            $table->string('status')->default('open'); // open, closed
            
            // Advanced Logic
            $table->string('qr_code_secret')->nullable(); // For generating secure QR
            $table->foreignId('target_team_id')->nullable()->constrained('teams')->nullOnDelete(); // If set, only for this team
            $table->boolean('is_mandatory')->default(false); // If check, auto-register target team
            
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            
            $table->dateTime('registration_date')->useCurrent();
            
            // Attendance Status
            $table->string('attendance_status')->default('pending'); // pending, present, sick_leave, personal_leave, absent
            $table->text('attendance_note')->nullable(); // Reasons
            
            // Verification Flow
            $table->boolean('verified_by_leader')->default(false);
            $table->boolean('verified_by_admin')->default(false);
            
            $table->dateTime('checked_in_at')->nullable();
            
            $table->timestamps();

            // Unique constraint: User can register only once per activity
            $table->unique(['user_id', 'activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('activities');
    }
};
