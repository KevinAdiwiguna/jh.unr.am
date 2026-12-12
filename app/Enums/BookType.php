<?php

namespace App\Enums;

enum BookType: string
{
    case Book = 'book';
    case Chapter = 'chapter';
    case EditedVolume = 'edited_volume';
    case Report = 'report';

    public function label(): string
    {
        return match ($this) {
            self::Book => 'Book',
            self::Chapter => 'Book chapter',
            self::EditedVolume => 'Edited volume',
            self::Report => 'Academic report',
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
