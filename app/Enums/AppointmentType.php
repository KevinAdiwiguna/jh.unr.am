<?php

namespace App\Enums;

enum AppointmentType: string
{
    case Academic = 'academic';
    case Leadership = 'leadership';
    case Professional = 'professional';
    case Visiting = 'visiting';
    case Affiliation = 'affiliation';

    public function label(): string
    {
        return match ($this) {
            self::Academic => 'Academic appointment',
            self::Leadership => 'Leadership position',
            self::Professional => 'Professional experience',
            self::Visiting => 'Visiting position',
            self::Affiliation => 'Research affiliation',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type) => [$type->value => $type->label()])
            ->all();
    }
}
