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

it('sizes logos so wide and square logos cover a similar area', function (string $viewBox, array $expected): void {
    $sponsor = Sponsor::factory()->create();
    $sponsor->addMedia(UploadedFile::fake()->createWithContent('logo.svg', "<svg viewBox=\"{$viewBox}\"></svg>"))
        ->toMediaCollection('logo', 'public');

    expect($sponsor->logoDisplaySize())->toBe($expected);
})->with([
    '6:1' => ['0 0 600 100', ['width' => 147, 'height' => 24]],
    'square, capped by max height' => ['0 0 100 100', ['width' => 56, 'height' => 56]],
    '20:1, capped by max width' => ['0 0 2000 100', ['width' => 170, 'height' => 9]],
]);

it('uses a 3:1 ratio when the logo ratio is unknown', function (): void {
    expect(Sponsor::factory()->create()->logoDisplaySize())->toBe(['width' => 104, 'height' => 35]);
});
