<?php

namespace App\Enums;

enum PublicationType: string
{
    case InternationalJournal = 'international_journal';
    case DomesticJournal = 'domestic_journal';
    case InternationalConference = 'international_conference';
    case DomesticConference = 'domestic_conference';
    case Book = 'book';
    case BookChapter = 'book_chapter';
    case ResearchReport = 'research_report';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::InternationalJournal => 'International journal',
            self::DomesticJournal => 'Domestic journal',
            self::InternationalConference => 'International conference',
            self::DomesticConference => 'Domestic conference',
            self::Book => 'Book',
            self::BookChapter => 'Book chapter',
            self::ResearchReport => 'Research report',
            self::Other => 'Other',
        };
    }

    public function isJournal(): bool
    {
        return in_array($this, [self::InternationalJournal, self::DomesticJournal], true);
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
