<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentRound extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'start_date', 'end_date', 'min_activity_count'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'min_activity_count' => 'integer',
    ];

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function getThaiDateRangeAttribute()
    {
        $months = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน',
            7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        ];

        $start = $this->start_date;
        $end = $this->end_date;

        $startStr = $start->day . ' ' . $months[$start->month] . ' ' . ($start->year + 543);
        $endStr = $end->day . ' ' . $months[$end->month] . ' ' . ($end->year + 543);

        return "$startStr - $endStr";
    }
}
