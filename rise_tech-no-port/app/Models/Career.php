<?php

namespace App\Models;

use App\Enums\CareerType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [
        'profile_id',
        'type',
        'target_date',
        'body',
    ];

    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => CareerType::class,
            'target_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    protected function targetDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('Y-m', strtotime($value)),
            set: fn ($value) => date('Y-m-d', strtotime($value.'-01')),
        );
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
