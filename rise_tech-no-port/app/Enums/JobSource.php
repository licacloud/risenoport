<?php

namespace App\Enums;

enum JobSource: string
{
    case HELLO_WORK = 'hello_work'; // ハローワーク
    case JOBINS = 'jobins';       // JoBins

    public function label(): string
    {
        return match ($this) {
            self::HELLO_WORK => 'ハローワーク',
            self::JOBINS => 'JoBins',
        };
    }
}
