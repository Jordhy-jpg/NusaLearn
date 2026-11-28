<?php

namespace App\Enums;

enum StepType: string
{
    case Content = 'content';
    case MultipleChoice = 'multiple_choice';

    public function label(): string
    {
        return match ($this) {
            self::Content => 'Content',
            self::MultipleChoice => 'Multiple Choice',
        };
    }
}
