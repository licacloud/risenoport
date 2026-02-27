<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\InterviewMethod;

class CompanySchedule extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'start_time',
        'end_time',
        'method',
    ];

    protected $casts = [
        'date' => 'date',
        'method' => 'array',

    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}
