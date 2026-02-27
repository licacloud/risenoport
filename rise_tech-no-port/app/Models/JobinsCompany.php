<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobinsCompany extends Model
{
    protected $fillable = [
        'name',
        'listed',
        'sales',
        'capital',
        'employees',
        'founded',
        'description',
        'headquarters',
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

    public function jobs()
    {
        return $this->hasMany(JobinsJob::class);
    }
}
