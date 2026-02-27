<?php

namespace App\Models;

use App\Enums\Prefecture;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    /**
     * キャストする属性を取得
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prefecture' => Prefecture::class,
        ];
    }
}
