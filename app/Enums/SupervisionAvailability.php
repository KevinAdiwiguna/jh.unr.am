<?php

namespace App\Enums;

enum SupervisionAvailability: string
{
    case Open = 'open';
    case Limited = 'limited';
    case FullyBooked = 'fully_booked';
    case Unavailable = 'unavailable';
    case ContactForInquiry = 'contact_for_inquiry';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::Limited => 'Limited availability',
            self::FullyBooked => 'Fully booked',
            self::Unavailable => 'Currently unavailable',
            self::ContactForInquiry => 'Contact for inquiry',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Open => 'positive',
            self::Limited => 'caution',
            self::FullyBooked, self::Unavailable => 'closed',
            self::ContactForInquiry => 'neutral',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $availability) => [$availability->value => $availability->label()])
            ->all();
    }
}
