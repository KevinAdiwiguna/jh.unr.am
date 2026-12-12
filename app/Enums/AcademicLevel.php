<?php

namespace App\Enums;

enum AcademicLevel: string
{
    case Undergraduate = 'undergraduate';
    case Graduate = 'graduate';
    case Doctoral = 'doctoral';

    public function label(): string
    {
        return match ($this) {
            self::Undergraduate => 'Undergraduate',
            self::Graduate => 'Graduate',
            self::Doctoral => 'Doctoral',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $level) => [$level->value => $level->label()])
            ->all();
    }
}
