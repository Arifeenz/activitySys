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
        // 1. Create Teams table first (so users can reference it)
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('leader_id')->nullable(); // Circular dependency, add FK later if needed or loosen strictness
            $table->timestamps();
        });

        // 2. Create Users table (Customized for Thai Application)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('citizen_id')->unique(); // Login ID
            $table->string('name');
            $table->string('password');
            
            // Personal Info
            $table->string('position')->nullable();    // ตำแหน่ง
            $table->string('work_group')->nullable();  // กลุ่มงาน
            $table->string('religion')->nullable();    // ศาสนา
            
            // Relations
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            
            // Roles: 'admin', 'user'. Leader is determined by teams.leader_id
            $table->string('role')->default('user'); 
            
            $table->rememberToken();
            $table->timestamps();
        });

        // 3. Password Reset Tokens (Standard Laravel)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Laravel auth might need email for resets, but we use citizen_id. 
            // We might skip this table or adapt it. Keeping it for standard auth compatibility if we add email later.
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 4. Sessions (Standard Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('teams');
    }
};
