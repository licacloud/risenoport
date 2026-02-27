<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'applicable_id',
        'applicable_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applicable()
    {
        return $this->morphTo();
    }

    public function selections()
    {
        return $this->hasMany(Selection::class);
    }

    public function selection()
    {
        return $this->hasOne(Selection::class)->latestOfMany();
    }
}
