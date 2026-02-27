<?php

namespace App\Enums;

enum SelectionResult: string
{
    case PASS = 'pass'; // 合格
    case FAIL = 'fail'; // 不合格
    case PENDING = 'pending'; // 保留
    case WITHDRAWN = 'withdrawn'; // 辞退

    public function label(): string
    {
        return match ($this) {
            self::PASS => '合格',
            self::FAIL => '不合格',
            self::PENDING => '保留',
            self::WITHDRAWN => '辞退',
        };
    }
}
