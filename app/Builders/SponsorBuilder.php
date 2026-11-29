<?php

namespace App\Builders;

use App\Enums\SponsorType;
use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TModelClass of Model&Sponsor
 *
 * @extends Builder<TModelClass>
 */
class SponsorBuilder extends Builder
{
    /**
     * @return self<Sponsor>
     */
    public function founding(): self
    {
        return $this->where('type', SponsorType::Founding);
    }

    /**
     * @return self<Sponsor>
     */
    public function location(): self
    {
        return $this->where('type', SponsorType::Location);
    }

    /**
     * @return self<Sponsor>
     */
    public function supporter(): self
    {
        return $this->where('type', SponsorType::Supporter);
    }

    /**
     * @return self<Sponsor>
     */
    public function technology(): self
    {
        return $this->where('type', SponsorType::Technology);
    }

    /**
     * Sponsors without an end date, or whose end date is today or later.
     *
     * @return self<Sponsor>
     */
    public function active(): self
    {
        return $this->where(fn (Builder $query): Builder => $query
            ->whereNull('sponsored_until')
            ->orWhereDate('sponsored_until', '>=', today()));
    }
}
