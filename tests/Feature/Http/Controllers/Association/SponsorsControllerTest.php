<?php

use App\Models\Sponsor;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('returns a successful response', function (): void {
    $response = $this->get(route('association.sponsors'));

    $response->assertStatus(200);
});

it('renders breadcrumbs with matching JSON-LD', function (): void {
    $response = $this->get(route('association.sponsors'));

    $response->assertStatus(200);
    $response->assertSee('data-flux-breadcrumbs', false);
    $response->assertSeeText('Sponsors');
    $response->assertSee('"@type":"BreadcrumbList"', false);
    $response->assertSee('"name":"Sponsors"', false);
});

it('shows each sponsor type in its own section', function (): void {
    Sponsor::factory()->isFoundingSponsor()->create(['name' => 'Founding Co']);
    Sponsor::factory()->isSupporter()->create(['name' => 'Supporter Co']);
    Sponsor::factory()->isLocationSponsor()->create(['name' => 'Venue Co']);
    Sponsor::factory()->isTechnologyPartner()->create(['name' => 'Hosting Co']);

    $this->get(route('association.sponsors'))
        ->assertOk()
        ->assertSeeInOrder([
            'Founding sponsors', 'title="Founding Co"',
            'Supporters', 'title="Supporter Co"',
            'Event sponsors', 'title="Venue Co"',
            'Technology partners', 'title="Hosting Co"',
        ], false);
});

it('hides the supporter and technology sections when they have no sponsors', function (): void {
    $this->get(route('association.sponsors'))
        ->assertOk()
        ->assertDontSeeText('Supporters')
        ->assertDontSeeText('Technology partners');
});

it('hides sponsors whose sponsorship has ended', function (): void {
    $this->travelTo('2026-06-15 12:00:00');

    Sponsor::factory()->isSupporter()->sponsoredUntil('2026-06-14')->create(['name' => 'Expired Co']);
    Sponsor::factory()->isSupporter()->sponsoredUntil('2026-06-15')->create(['name' => 'Last Day Co']);
    Sponsor::factory()->isSupporter()->sponsoredUntil('2027-06-15')->create(['name' => 'Current Co']);
    Sponsor::factory()->isSupporter()->create(['name' => 'Open Ended Co']);

    $this->get(route('association.sponsors'))
        ->assertOk()
        ->assertDontSee('title="Expired Co"', false)
        ->assertSee(['title="Last Day Co"', 'title="Current Co"', 'title="Open Ended Co"'], false);
});

it('renders logos at their normalised size', function (): void {
    Storage::fake('public');

    $sponsor = Sponsor::factory()->isSupporter()->create(['name' => 'Wide Co']);
    $sponsor->addMedia(UploadedFile::fake()->createWithContent('logo.svg', '<svg viewBox="0 0 600 100"></svg>'))
        ->toMediaCollection('logo', 'public');

    $this->get(route('association.sponsors'))
        ->assertOk()
        ->assertSee('style="width: 147px; height: 24px;"', false);
});

it('shows the sponsor name when there is no logo', function (): void {
    Sponsor::factory()->isTechnologyPartner()->create(['name' => 'No Logo Co']);

    $this->get(route('association.sponsors'))
        ->assertOk()
        ->assertSeeText('No Logo Co')
        ->assertDontSee('alt="No Logo Co"', false);
});
