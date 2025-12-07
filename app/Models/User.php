<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'citizen_id',
        'name',
        'password',
        'position',
        'work_group',
        'religion',
        'team_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relationships
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
    
    public function ledTeam()
    {
        return $this->hasOne(Team::class, 'leader_id');
    }

    // Check role helpers
    public function isAdmin() {
        return $this->role === 'admin';
    }
    
    public function isLeader() {
        // Explicit role 'leader' OR is the leader of a team
        return $this->role === 'leader' || Team::where('leader_id', $this->id)->exists();
    }
}
