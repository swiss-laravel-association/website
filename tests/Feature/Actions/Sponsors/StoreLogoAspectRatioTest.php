<?php

use App\Models\Sponsor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
});

it('stores the aspect ratio when a logo is added to a sponsor', function (): void {
    $sponsor = Sponsor::factory()->create();

    $sponsor->addMedia(UploadedFile::fake()->createWithContent('logo.svg', '<svg viewBox="0 0 300 100"></svg>'))
        ->toMediaCollection('logo', 'public');

    expect($sponsor->getFirstMedia('logo')->getCustomProperty('aspect_ratio'))->toBe(3)
        ->and($sponsor->logoAspectRatio())->toBe(3.0);
});

it('returns null when the sponsor has no logo', function (): void {
    expect(Sponsor::factory()->create()->logoAspectRatio())->toBeNull();
});

it('backfills the aspect ratio of existing logos', function (): void {
    $sponsor = Sponsor::factory()->create();
    $media = $sponsor->addMedia(UploadedFile::fake()->createWithContent('logo.svg', '<svg viewBox="0 0 200 100"></svg>'))
        ->toMediaCollection('logo', 'public');

    $media->forgetCustomProperty('aspect_ratio');
    $media->save();

    expect($sponsor->fresh()->logoAspectRatio())->toBeNull();

    $this->artisan('sponsors:store-logo-aspect-ratios')
        ->expectsOutput('Stored the aspect ratio of 1 logos.')
        ->assertSuccessful();

    expect($sponsor->fresh()->logoAspectRatio())->toBe(2.0);
});
