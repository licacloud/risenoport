<?php

namespace App\Models;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'profile_image',
        'last_name',
        'first_name',
        'last_name_kana',
        'first_name_kana',
        'birth_date',
        'gender',
        'phone_number',
        'email',
        'zip_code',
        'address',
        'address_kana',
        'contact_zip_code',
        'contact_address',
        'contact_address_kana',
        'contact_phone_number',
        'appeal',
        'requirements',
    ];

    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function careers()
    {
        return $this->hasMany(Career::class);
    }
}
