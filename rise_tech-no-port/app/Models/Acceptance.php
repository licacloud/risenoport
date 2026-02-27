<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acceptance extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'status',
    ];

    /**
     * Each acceptance belongs to one user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}

