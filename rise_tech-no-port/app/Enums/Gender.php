<?php

namespace App\Enums;

enum Gender: string
{
    case MALE = 'male';
    case FEMALE = 'female';
    case OTHER = 'other';

    /**
     * 日本語名のマッピング
     */
    private static function labels(): array
    {
        return [
            self::MALE->value => '男',
            self::FEMALE->value => '女',
            self::OTHER->value => 'その他',
        ];
    }

    /**
     * 日本語名を取得
     */
    public function label(): string
    {
        return self::labels()[$this->value] ?? $this->value;
    }
}
