<?php

namespace App\Enums;

enum ScheduleAdjustmentStatus: string
{
    case SUBMIT = 'submit'; // 送信
    case DECLINE = 'decline'; // 辞退

    public function label(): string
    {
        return match ($this) {
            self::SUBMIT => '送信',
            self::DECLINE => '辞退',
        };
    }
}