<?php

namespace App\Enums;

enum CareerType: string
{
    case EDUCATION = 'education';
    case WORK = 'work';
    case LICENSE = 'license';

    /**
     * 日本語名のマッピング
     */
    private static function labels(): array
    {
        return [
            self::EDUCATION->value => '学歴',
            self::WORK->value => '職歴',
            self::LICENSE->value => '資格',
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
