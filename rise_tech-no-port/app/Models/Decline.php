<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decline extends Model
{
    protected $fillable = [
        'user_id',
        'reason',
        'message',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
