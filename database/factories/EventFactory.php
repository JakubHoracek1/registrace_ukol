<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Továrna na testovací akce (faker generuje náhodná data).
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'location' => fake()->city(),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+3 months'),
            'capacity' => fake()->numberBetween(5, 100),
            'published' => true,
        ];
    }

    /** Stav: nepublikovaná akce (koncept). */
    public function unpublished(): static
    {
        return $this->state(fn () => ['published' => false]);
    }

    /** Stav: akce, která už proběhla. */
    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => fake()->dateTimeBetween('-3 months', '-1 day')]);
    }
}
