<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelloWorkJob extends Model
{
    protected $fillable = [
        'kjno',
        'hello_work_company_id',
        'zip_code_id',
        'title',
        'description',
        'employment_type',
        'contract_period',
        'trial_period',
        'address',
        'station',
        'workspace_remark',
        'smoking_measures',
        'is_remote',
        'transfer_range',
        'salary_min',
        'salary_max',
        'base_salary',
        'base_salary_remarks',
        'pay_raise',
        'bonus',
        'allowance1',
        'allowance2',
        'allowance3',
        'allowance4',
        'allowance_remarks',
        'commuting_allowance',
        'fixed_overtime_pay',
        'fixed_overtime_pay_remarks',
        'number_of_working_days',
        'worktime1',
        'worktime2',
        'worktime3',
        'worktime_remarks',
        'overtime_work',
        'annual_leave',
        'holiday',
        'leave',
        'insurance_coverage',
        'required_experience',
        'required_pc_skill',
        'posted_at',
        'is_published',
    ];

    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function company()
    {
        return $this->belongsTo(HelloWorkCompany::class, 'hello_work_company_id');
    }

    public function applications()
    {
        return $this->morphMany(Application::class, 'applicable');
    }

    /**
     * 年収の下限を取得（月給×12）
     */
    public function getAnnualSalaryMinAttribute()
    {
        return $this->salary_min ? $this->salary_min * 12 : null;
    }

    /**
     * 年収の上限を取得（月給×12）
     */
    public function getAnnualSalaryMaxAttribute()
    {
        return $this->salary_max ? $this->salary_max * 12 : null;
    }

    /**
     * 年収の表示用文字列を取得
     */
    public function getAnnualSalaryDisplayAttribute()
    {
        if ($this->annual_salary_min && $this->annual_salary_max) {
            return '¥'.number_format($this->annual_salary_min).'〜¥'.number_format($this->annual_salary_max);
        } elseif ($this->annual_salary_min) {
            return '¥'.number_format($this->annual_salary_min).'〜';
        } elseif ($this->annual_salary_max) {
            return '〜¥'.number_format($this->annual_salary_max);
        }

        return null;
    }
}
