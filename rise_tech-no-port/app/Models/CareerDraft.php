<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\CareerType;
use Illuminate\Database\Eloquent\Casts\Attribute;

class CareerDraft extends Model
{
    use HasFactory;

    protected $fillable = [
        'resume_draft_id',
        'type',
        'target_date',
        'body',
    ];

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

    public function profileDraft()
    {
        return $this->belongsTo(ProfileDraft::class, 'profile_draft_id');
    }
}
