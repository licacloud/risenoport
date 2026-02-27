<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class WorkProjectHistoryDraft extends Model
{
    protected $fillable = [
        'work_company_history_draft_id',
        'start_date',
        'end_date',
        'body',
    ];

    protected function startDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => date('Y-m', strtotime($value)),
            set: fn ($value) => date('Y-m-d', strtotime($value.'-01')),
        );
    }

    protected function endDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? date('Y-m', strtotime($value)) : null,
            set: fn ($value) => $value ? date('Y-m-d', strtotime($value.'-01')) : null,
        );
    }

    public function workCompanyHistoryDraft()
    {
        return $this->belongsTo(WorkCompanyHistoryDraft::class);
    }
}
