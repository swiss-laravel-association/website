<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum SponsorType: string implements HasLabel
{
    case Founding = 'founding';
    case Location = 'location';
    case Supporter = 'supporter';
    case Technology = 'technology';

    public function getLabel(): string
    {
        return match ($this) {
            self::Founding => 'Founding Sponsor',
            self::Location => 'Location Sponsor',
            self::Supporter => 'Supporter',
            self::Technology => 'Technology Partner',
        };
    }
}
