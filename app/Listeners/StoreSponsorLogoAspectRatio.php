<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Actions\Sponsors\StoreLogoAspectRatio;
use App\Models\Sponsor;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;

class StoreSponsorLogoAspectRatio
{
    public function __construct(private readonly StoreLogoAspectRatio $storeLogoAspectRatio) {}

    public function handle(MediaHasBeenAddedEvent $event): void
    {
        if ($event->media->model_type !== (new Sponsor)->getMorphClass() || $event->media->collection_name !== 'logo') {
            return;
        }

        $this->storeLogoAspectRatio->handle($event->media);
    }
}
