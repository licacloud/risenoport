<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobinsJob extends Model
{
    protected $fillable = [
        'kjno',
        'jobins_company_id',
        'jobins_agent',
        'title',
        'employment_type',
        'contract_period',
        'required_experience',
        'welcome_experience',
        'description',
        'description_remark',
        'background',
        'prefecture',
        'address',
        'workspace_remark',
        'worktime',
        'way_of_working',
        'holiday',
        'overtime_work',
        'trial_period',
        'transfer_range',
        'smoking_measures',
        'salary_min',
        'salary_max',
        'salary_remarks',
        'welfare_benefits',
        'bonus',
        'posted_at',
    ];

    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_remote' => 'boolean',
            'posted_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(JobinsCompany::class, 'jobins_company_id');
    }

    public function applications()
    {
        return $this->morphMany(Application::class, 'applicable');
    }

    /**
     * 年収の表示用文字列を取得
     */
    public function getAnnualSalaryDisplayAttribute()
    {
        $salary = '';
        if ($this->salary_min) {
            $salary .= $this->salary_min.'万';
        }
        $salary .= '〜';
        if ($this->salary_max) {
            $salary .= $this->salary_max.'万';
        }

        return $salary;
    }
}
