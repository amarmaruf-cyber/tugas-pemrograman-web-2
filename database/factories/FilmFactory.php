<?php

namespace Database\Factories;

use App\Models\film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<film>
 */
class FilmFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genres = [
            'Action',
            'Comedy',
            'Drama',
            'Horror',
            'Sci-Fi',
            'Romance',
            'Thriller'
    
        ];

        return [
            'title' => fake()->sentence(3),
            'genre' => fake()->randomElement($genres),
            'director' => fake()->name(),
            'release_date' => fake()->dateTimeBetween('-30 years', 'now')->format('Y-m-d'),
            'duration' => fake()->numberBetween(80, 180),
        ];
        
    }
}
