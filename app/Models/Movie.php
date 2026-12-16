<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected function casts(): array
    {
        return [
            'actors' => 'array',
            'genres' => 'array'
        ];
    }
}
