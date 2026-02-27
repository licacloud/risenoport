<?php

namespace App\Enums;

enum InterviewMethod: string
{
    case ONLINE = 'online'; // オンライン
    case IN_PERSON = 'in_person'; // 対面
    case PHONE = 'phone'; // 電話

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'オンライン',
            self::IN_PERSON => '対面',
            self::PHONE => '電話',
        };
    }
}