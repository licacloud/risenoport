<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class WorkCompanyHistoryDraft extends Model
{
    protected $fillable = [
        'work_history_draft_id',
        'company_name',
        'start_date',
        'end_date',
        'start_date',
        'employment_type',
        'business_content',
        'capital',
        'employees',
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

    public function workHistoryDraft()
    {
        return $this->belongsTo(WorkHistoryDraft::class);
    }

    public function workProjectHistoryDrafts()
    {
        return $this->hasMany(WorkProjectHistoryDraft::class);
    }

    
}