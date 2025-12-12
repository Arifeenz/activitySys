<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'registration_date' => 'datetime',
        'checked_in_at' => 'datetime',
        'verified_by_leader' => 'boolean',
        'verified_by_admin' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function getRegistrationTypeAttribute()
    {
        // Safe check if relations are loaded, otherwise might need lazy load or return default
        if (!$this->relationLoaded('activity') || !$this->relationLoaded('user')) {
            // Ideally we should ensure these are loaded. 
            // If strictly needed, we can load them or return 'unknown'.
            // For now, assume loaded or handle nulls.
            return 'interested'; 
        }

        if ($this->activity->is_mandatory) {
            // If teams related is loaded
            if ($this->activity->relationLoaded('teams')) {
                 if ($this->activity->teams->contains('id', $this->user->team_id)) {
                     return 'mandatory';
                 }
            } else {
                // Determine via DB query if critical? Or default to interested?
                // Better to assume if is_mandatory is true, check teams.
                // To avoid N+1 in loops, we rely on eager loading. 
                // If not eager loaded, this access will cause N+1.
                // Let's check IDs if available without full load?
                // $this->activity->teams()->where('team_id', $this->user->team_id)->exists()
                // using db query if missing relation
                if ($this->activity->teams()->where('id', $this->user->team_id)->exists()) {
                    return 'mandatory';
                }
            }
        }
        
        return 'interested';
    }
}
