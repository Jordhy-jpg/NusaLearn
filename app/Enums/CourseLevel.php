<?php

namespace App\Enums;

enum CourseLevel: string
{
    case Elementary = 'elementary';
    case JuniorHigh = 'junior_high';
    case SeniorHigh = 'senior_high';

    public function label(): string
    {
        return match ($this) {
            self::Elementary => 'Elementary',
            self::JuniorHigh => 'Junior High',
            self::SeniorHigh => 'Senior High',
        };
    }
}
