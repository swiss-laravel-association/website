<?php

namespace Database\Factories;

use App\Enums\SponsorType;
use App\Models\Sponsor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sponsor>
 */
class SponsorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => SponsorType::Founding,
            'name' => $this->faker->company(),
            'website' => 'https://example.com',
            'background_color' => '#ff6600',
            'order' => 0,
        ];
    }

    public function isFoundingSponsor(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => SponsorType::Founding,
        ]);
    }

    public function isLocationSponsor(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => SponsorType::Location,
        ]);
    }

    public function isSupporter(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => SponsorType::Supporter,
        ]);
    }

    public function isTechnologyPartner(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => SponsorType::Technology,
        ]);
    }

    public function sponsoredUntil(string $date): static
    {
        return $this->state(fn (array $attributes): array => [
            'sponsored_until' => $date,
        ]);
    }
}
