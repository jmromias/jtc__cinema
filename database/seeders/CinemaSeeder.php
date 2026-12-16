<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\Seat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CinemaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample cinemas
        $cinemas = [
            [
                'name' => 'Cinema 1',
                'size' => 198,
                'capacity' => 198,
                'status' => 'active'
            ],
            [
                'name' => 'Cinema 2',
                'size' => 198,
                'capacity' => 198,
                'status' => 'active'
            ],
        ];

        // Seed cinemas table
        foreach($cinemas as $cinema) {
            Cinema::create($cinema);
        }

        // Seed seats table
        $seatRows = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];
        for ($cinemaId = 1; $cinemaId < 3; $cinemaId++) {
            for ($seatColumn = 1; $seatColumn < 23; $seatColumn++) {
                foreach($seatRows as $seatRow) {
                    Seat::create([
                        'cinema_id' => $cinemaId,
                        'row_letter' => $seatRow,
                        'column_number' => $seatColumn
                    ]);
                }
            }
        }

        
    }
}
