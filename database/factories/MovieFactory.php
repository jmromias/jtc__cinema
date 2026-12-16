<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => ucwords($title),
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'actors' => [fake()->name(), fake()->name()],
            'genres' => [fake()->randomElement([
                'Action', 'Comedy', 'Drama', 'Horror'
            ])],
            'score' => fake()->randomFloat(2, 0, 10),
            'rating' => fake()->randomElement(['PG-13', 'R-18', 'G']),
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(14)->toDateString(),
            'status' => 'upcoming',
            'trailer_url' => 'https://example.com/trailer',
            'encoded_by' => DB::table('employees')->value('number')
                ?? throw new \RuntimeException('No employee exists.'),
        ];
    }
}