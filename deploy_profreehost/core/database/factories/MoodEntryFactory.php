<?php

namespace Database\Factories;

use App\Models\MoodEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MoodEntry>
 */
class MoodEntryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mood_type' => fake()->randomElement(['happy', 'sad', 'angry', 'relaxed']),
            'mood_level' => fake()->numberBetween(1, 5),
            'note' => fake()->sentence(),
            'entry_date' => fake()->date(),
            'visibility' => fake()->randomElement(['private', 'psychologist', 'public']),
            'user_id' => null
        ];
    }
}
