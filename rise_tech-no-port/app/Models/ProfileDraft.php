<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\Gender;

class ProfileDraft extends Model
{
    use HasFactory;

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

    public function careerdrafts()
    {
        return $this->hasMany(CareerDraft::class);
    }
}