<?php

declare(strict_types=1);

namespace App\Actions\Sponsors;

use App\Helpers\ImageAspectRatio;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Reads the width / height ratio of a logo file once and stores it as the `aspect_ratio` custom property.
 */
class StoreLogoAspectRatio
{
    public function handle(Media $media): void
    {
        $aspectRatio = ImageAspectRatio::forFile($media->getPath());

        if ($aspectRatio === null) {
            return;
        }

        $media->setCustomProperty('aspect_ratio', round($aspectRatio, 4));
        $media->save();
    }
}
