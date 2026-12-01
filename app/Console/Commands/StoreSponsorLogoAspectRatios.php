<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Sponsors\StoreLogoAspectRatio;
use App\Models\Sponsor;
use Illuminate\Console\Command;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class StoreSponsorLogoAspectRatios extends Command
{
    protected $signature = 'sponsors:store-logo-aspect-ratios';

    protected $description = 'Store the aspect ratio of every sponsor logo that was uploaded before the ratio was saved on upload.';

    public function handle(StoreLogoAspectRatio $storeLogoAspectRatio): int
    {
        $count = 0;

        Media::query()
            ->where('model_type', (new Sponsor)->getMorphClass())
            ->where('collection_name', 'logo')
            ->each(function (Media $media) use ($storeLogoAspectRatio, &$count): void {
                $storeLogoAspectRatio->handle($media);
                $count++;
            });

        $this->info("Stored the aspect ratio of {$count} logos.");

        return self::SUCCESS;
    }
}
