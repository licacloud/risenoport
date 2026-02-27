<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkHistoryDraft extends Model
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

    public function workCompanyHistoryDrafts()
    {
        return $this->hasMany(WorkCompanyHistoryDraft::class);
    }

}
