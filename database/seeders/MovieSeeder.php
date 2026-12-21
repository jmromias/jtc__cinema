<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        Movie::firstOrCreate(
            ['slug' => 'avengers-doomsday'],
            [
                'title' => 'Avengers: Doomsday',
                'description' => 'Heroes from three different worlds unite against a catastrophic danger.',
                'actors' => [
                    'Robert Downey Jr.',
                    'Pedro Pascal',
                    'Chris Hemsworth',
                    'Simu Liu',
                    'Tom Hiddleston',
                ],
                'genres' => ['Action', 'Adventure', 'Sci-Fi'],
                'score' => 8.5,
                'rating' => 'PG-13',
                'start_date' => '2026-12-16',
                'end_date' => '2026-12-24',
                'status' => 'showing',
                'trailer_url' => 'https://youtu.be/Wb8Tq_HD4E8',
                'encoded_by' => 123,
            ]
        );
    }
}
