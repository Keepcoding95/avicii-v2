<?php

namespace Database\Factories;

use App\Models\DjProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DjProfile>
 */
class DjProfileFactory extends Factory
{
    protected $model = DjProfile::class;

    public function definition(): array
    {
        return [
            'name' => 'Test DJ',
            'slug' => 'test-dj',
            'tagline' => 'Test tagline',
            'bio' => 'Test bio',
            'accent_color' => '#00f0ff',
            'whatsapp_number' => '40700000000',
            'booking_enabled' => true,
            'booking_cta_label' => 'Book',
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
