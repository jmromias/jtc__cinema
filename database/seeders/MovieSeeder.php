<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Screening;
use App\Models\Seat;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample movie data
        $movies = [
            [
                'title' => 'Avengers: Doomsday',
                'description' => 'Heroes from three different worlds must unite when they\'re thrust together to confront a catastrophic danger that could destroy everything they know.',
                'actors' => ['Robert Downey Jr.', 'Pedro Pascal', 'Chris Hemsworth', 'Simu Liu', 'Tom Hiddleston'],
                'genres' => ['Action Epic', 'Adventure Epic', 'Epic', 'Sci-Fi Epic', 'Superhero'],
                'score' => 8.5,
                'rating' => 'PG-13',
                'start_date' => '2026-12-16',
                'end_date' => '2026-12-24',
                'status' => 'showing',
                'trailer_url' => 'https://youtu.be/Wb8Tq_HD4E8?si=LggLl065TOA8OScH',
                'encoded_by' => 123,
                'created_at' => Carbon::now('Asia/Manila'),
                'updated_at' => Carbon::now('Asia/Manila')
            ],
            [
                'title' => 'Dune: Part Three',
                'description' => 'Emperor Paul Atreides faces the fallout from his ascent to power as political plots and a galaxy-wide holy war endanger the future only he can see.',
                'actors' => ['Timothée Chalamet', 'Zendaya', 'Jason Momoa', 'Anya Taylor-Joy', 'Robert Pattinson'],
                'genres' => ['Action Epic', 'Space Sci-Fi', 'Epic', 'Sci-Fi Epic', 'Sci-Fi'],
                'score' => 7.9,
                'rating' => 'PG-13',
                'start_date' => '2026-12-16',
                'end_date' => '2026-12-24',
                'status' => 'showing',
                'trailer_url' => 'https://youtu.be/uJqaGLmZpGo?si=DsXdPAM2UJ2c5YQx',
                'encoded_by' => 234,
                'created_at' => Carbon::now('Asia/Manila'),
                'updated_at' => Carbon::now('Asia/Manila')
            ]
        ];

        // Sample screenings data
        $screenings = [
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-16',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-16',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-16',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-16',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-17',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-17',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-17',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-17',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-18',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-18',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-18',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-18',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-19',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-19',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-19',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-19',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-20',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-20',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-20',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-20',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-21',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-21',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-21',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-21',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-22',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-22',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-22',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-22',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-23',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-23',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-23',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-23',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-24',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-24',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-24',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 1,
                'cinema_id' => 1,
                'date' => '2026-12-24',
                'start_time' => '17:45',
                'end_time' => '20:10'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-16',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-16',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-16',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-16',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-17',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-17',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-17',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-17',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-18',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-18',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-18',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-18',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-19',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-19',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-19',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-19',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-20',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-20',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-20',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-20',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-21',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-21',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-21',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-21',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-22',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-22',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-22',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-22',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-23',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-23',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-23',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-23',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-24',
                'start_time' => '09:15',
                'end_time' => '11:50'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-24',
                'start_time' => '12:05',
                'end_time' => '14:40'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-24',
                'start_time' => '14:55',
                'end_time' => '17:30'
            ],
            [
                'movie_id' => 2,
                'cinema_id' => 2,
                'date' => '2026-12-24',
                'start_time' => '17:45',
                'end_time' => '20:20'
            ],
        ];

        // Seed movies table
        foreach($movies as $movie) {
            Movie::create($movie);
        }

        // Seed screenings table
        foreach($screenings as $screening) {
            Screening::create($screening);
        }

        // Seed screening_seat table
        $seatRows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
        $seatIds = [];

        foreach ($seatRows as $seatRow) {
            for ($seatColumn = 1; $seatColumn < 23; $seatColumn++) {
                $seatId = Seat::where('row_letter', $seatRow)
                    ->where('column_number', $seatColumn)
                    ->value('id');

                if ($seatId !== null) {
                    $seatIds[] = $seatId;
                }
            }
        }

        $screenings = Screening::all();
        foreach ($screenings as $screening) {
            $screening->seats()->sync($seatIds);
        }

        // Seed prices table
        DB::table('prices')->insertUsing(
            ['screening_id', 'seat_id', 'current_price', 'past_price', 'encoded_by'],
            DB::table('screening_seat')->select(
                'screening_id',
                'seat_id',
                DB::raw('350.00'),
                DB::raw('NULL'),
                DB::raw('123')
            )
        );
    }
}
