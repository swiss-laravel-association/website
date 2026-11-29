<?php

namespace App\Models;

use App\Builders\SponsorBuilder;
use App\Enums\SponsorType;
use Carbon\CarbonImmutable;
use Database\Factories\SponsorFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property int $id
 * @property SponsorType $type
 * @property string $name
 * @property string $website
 * @property int $order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $background_color
 * @property string|null $ulid
 * @property CarbonImmutable|null $sponsored_until
 * @property-read MediaCollection<int, Media> $media
 * @property-read int|null $media_count
 *
 * @method static SponsorBuilder<static>|Sponsor active()
 * @method static \Database\Factories\SponsorFactory factory($count = null, $state = [])
 * @method static SponsorBuilder<static>|Sponsor founding()
 * @method static SponsorBuilder<static>|Sponsor location()
 * @method static SponsorBuilder<static>|Sponsor newModelQuery()
 * @method static SponsorBuilder<static>|Sponsor newQuery()
 * @method static SponsorBuilder<static>|Sponsor query()
 * @method static SponsorBuilder<static>|Sponsor supporter()
 * @method static SponsorBuilder<static>|Sponsor technology()
 * @method static SponsorBuilder<static>|Sponsor whereBackgroundColor($value)
 * @method static SponsorBuilder<static>|Sponsor whereCreatedAt($value)
 * @method static SponsorBuilder<static>|Sponsor whereId($value)
 * @method static SponsorBuilder<static>|Sponsor whereName($value)
 * @method static SponsorBuilder<static>|Sponsor whereOrder($value)
 * @method static SponsorBuilder<static>|Sponsor whereSponsoredUntil($value)
 * @method static SponsorBuilder<static>|Sponsor whereType($value)
 * @method static SponsorBuilder<static>|Sponsor whereUlid($value)
 * @method static SponsorBuilder<static>|Sponsor whereUpdatedAt($value)
 * @method static SponsorBuilder<static>|Sponsor whereWebsite($value)
 *
 * @mixin \Eloquent
 */
class Sponsor extends Model implements HasMedia
{
    /** @use HasFactory<SponsorFactory> */
    use HasFactory;

    use HasUlids;
    use InteractsWithMedia;

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    protected function casts(): array
    {
        return [
            'type' => SponsorType::class,
            'sponsored_until' => 'immutable_date',
        ];
    }

    /**
     * @return SponsorBuilder<Sponsor>
     */
    #[Override]
    public function newEloquentBuilder($query): SponsorBuilder
    {
        return new SponsorBuilder($query);
    }

    #[Override]
    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('logo')
            ->registerMediaConversions(function (Media $media): void {
                if ($media->mime_type === 'image/svg+xml') {
                    return;
                }

                $this
                    ->addMediaConversion('thumb')
                    ->keepOriginalImageFormat()
                    ->height(100 * 2);
            });
    }

    /**
     * Width divided by height of the logo, stored on upload by StoreSponsorLogoAspectRatio.
     * Returns null when there is no logo or the ratio has not been stored yet.
     */
    public function logoAspectRatio(): ?float
    {
        $aspectRatio = $this->getFirstMedia('logo')?->getCustomProperty('aspect_ratio');

        return is_numeric($aspectRatio) ? (float) $aspectRatio : null;
    }
}
