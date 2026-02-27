<?php

namespace App\Models;

use App\Enums\SelectionResult;
use App\Enums\SelectionStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Selection extends Model
{
    protected $fillable = [
        'application_id',
        'status',
        'result',
        'scheduled_interview_at',
        'interviewed_at',
        'result_confirmed_at',
        'information',
        'note',
    ];

    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => SelectionStatus::class,
            'result' => SelectionResult::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function scheduledInterviewAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date('Y-m-d H:i', strtotime($value)) : null,
            set: fn ($value) => $value ? date('Y-m-d H:i:s', strtotime($value)) : null,
        );
    }

    protected function interviewedAt(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date('Y-m-d H:i', strtotime($value)) : null,
            set: fn ($value) => $value ? date('Y-m-d H:i:s', strtotime($value)) : null,
        );
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
