<?php

use App\Models\Sponsor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('is not available outside the local environment', function (): void {
    $this->get(route('association.sponsors.logo-preview'))->assertNotFound();
});

it('renders every active sponsor in each style', function (): void {
    $this->app['env'] = 'local';

    Sponsor::factory()->isSupporter()->create(['name' => 'Acme']);
    Sponsor::factory()->isSupporter()->sponsoredUntil('2000-01-01')->create(['name' => 'Expired Co']);

    $this->get(route('association.sponsors.logo-preview'))
        ->assertOk()
        ->assertSee(['A — Current', 'B — Light tiles', 'C — Light tiles', 'D — Dark tiles'])
        ->assertSee('alt="Acme"', false)
        ->assertDontSee('Expired Co');
});

it('sizes logos by their aspect ratio', function (): void {
    $this->app['env'] = 'local';
    Storage::fake('public');

    $sponsor = Sponsor::factory()->create(['name' => 'Wide Co']);
    $sponsor->addMedia(UploadedFile::fake()->createWithContent('logo.svg', '<svg viewBox="0 0 600 100"></svg>'))
        ->toMediaCollection('logo', 'public');

    // sqrt(3600 * 6) = 147, sqrt(3600 / 6) = 24.5
    $this->get(route('association.sponsors.logo-preview'))
        ->assertOk()
        ->assertSee('width: 147px; height: 24px;', false);
});
