<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkHistory extends Model
{
    protected $fillable = [
        'user_id',
        'summary',
        'skills',
        'license',
        'appeal',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workCompanyHistories()
    {
        return $this->hasMany(WorkCompanyHistory::class);
    }
}
