<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HelloWorkCompany extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'hojin_no',
        'city_id',
        'zip_code_id',
        'name',
        'founded',
        'capital',
        'employees',
        'headquarters',
        'business_content',
        'features',
        'website_url',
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

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function jobs()
    {
        return $this->hasMany(HelloWorkJob::class);
    }
}
