<?php

namespace App\Enums;

enum ActivityType: string
{
    case Keynote = 'keynote';
    case InvitedLecture = 'invited_lecture';
    case InternationalConference = 'international_conference';
    case Workshop = 'workshop';
    case Symposium = 'symposium';
    case Seminar = 'seminar';
    case Institutional = 'institutional';

    public function label(): string
    {
        return match ($this) {
            self::Keynote => 'Keynote address',
            self::InvitedLecture => 'Invited lecture',
            self::InternationalConference => 'International conference',
            self::Workshop => 'Workshop',
            self::Symposium => 'Symposium',
            self::Seminar => 'Academic seminar',
            self::Institutional => 'Institutional activity',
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
