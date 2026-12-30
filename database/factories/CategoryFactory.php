<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'type' => fake()->randomElement(['topic', 'dialect', 'country']),
            'icon' => fake()->randomElement(['🌍', '💬', '✈️', '💼', '🎬']),
        ];
    }

    public function topic(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'topic',
        ]);
    }

    public function dialect(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'dialect',
        ]);
    }

    public function country(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'country',
        ]);
    }
}
