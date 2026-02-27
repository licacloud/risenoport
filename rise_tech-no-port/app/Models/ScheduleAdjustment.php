<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleAdjustment extends Model
{
     protected $fillable = [
        'user_id',
        'selected_date',
        'reschedule',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
