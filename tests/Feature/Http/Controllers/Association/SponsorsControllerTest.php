<?php

use App\Models\Sponsor;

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
            'Founding sponsors', 'alt="Founding Co"',
            'Supporters', 'alt="Supporter Co"',
            'Event sponsors', 'alt="Venue Co"',
            'Technology partners', 'alt="Hosting Co"',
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
        ->assertDontSee('alt="Expired Co"', false)
        ->assertSee(['alt="Last Day Co"', 'alt="Current Co"', 'alt="Open Ended Co"'], false);
});
