<?php

namespace App\Enums;

enum CourseSubject: string
{
    case Mathematics = 'mathematics';
    case Science = 'science';
    case Reading = 'reading';

    public function label(): string
    {
        return match ($this) {
            self::Mathematics => 'Mathematics',
            self::Science => 'Science',
            self::Reading => 'Reading & Literacy',
        };
    }
}
