<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class WorkProjectHistory extends Model
{
    protected $fillable = [
        'work_company_history_id',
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

    public function workCompanyHistory()
    {
        return $this->belongsTo(WorkCompanyHistory::class);
    }
}
