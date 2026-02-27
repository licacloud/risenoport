<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    protected $fillable = [
        'user_id',
        'reason',
        'message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
