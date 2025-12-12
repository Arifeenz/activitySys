<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'start_time', 'end_time', 'location', 
        'status', 'qr_code_secret', 'is_mandatory',
        'assessment_round_id', 'allow_interested'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_mandatory' => 'boolean',
        'allow_interested' => 'boolean',
    ];

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'activity_team');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function assessmentRound()
    {
        return $this->belongsTo(AssessmentRound::class);
    }
}
