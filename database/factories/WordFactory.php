<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Word;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Word>
 */
class WordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'term_en' => fake()->unique()->word(),
            'translation_es' => fake()->word(),
            'phonetic' => '/'.fake()->word().'/',
            'cefr_level' => fake()->randomElement(['A1', 'A2', 'B1', 'B2', 'C1']),
            'country_code' => fake()->randomElement(['US', 'GB', 'AU', 'IE', 'CA']),
            'accent_code' => 'en-US',
            'example_en' => fake()->sentence(),
            'example_es' => fake()->sentence(),
            'metadata' => null,
        ];
    }
}
