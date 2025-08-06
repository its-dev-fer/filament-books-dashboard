<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'author' => $this->faker->name(),
            'isbn' => $this->faker->isbn13(),
            'published_at' => $this->faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'is_favorite' => $this->faker->boolean(20),
        ];
    }
}
