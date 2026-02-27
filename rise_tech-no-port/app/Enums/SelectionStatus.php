<?php

namespace App\Enums;

enum SelectionStatus: string
{
    case DOCUMENT_SCREENING = 'document_screening'; // 書類選考
    case FIRST_INTERVIEW = 'first_interview'; // 一次面接
    case SECOND_INTERVIEW = 'second_interview'; // 二次面接
    case FINAL_INTERVIEW = 'final_interview'; // 最終面接
    case OFFER = 'offer'; // 内定

    public function label(): string
    {
        return match ($this) {
            self::DOCUMENT_SCREENING => '書類選考',
            self::FIRST_INTERVIEW => '一次面接',
            self::SECOND_INTERVIEW => '二次面接',
            self::FINAL_INTERVIEW => '最終面接',
            self::OFFER => '内定',
        };
    }
}
