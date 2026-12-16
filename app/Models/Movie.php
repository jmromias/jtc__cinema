<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Movie extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'actors',
        'genres',
        'score',
        'rating',
        'start_date',
        'end_date',
        'status',
        'trailer_url',
        'encoded_by'
    ];

    protected function casts(): array
    {
        return [
            'actors' => 'array',
            'genres' => 'array',
            'score' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
public function screenings()
{
    return $this->hasMany(Screening::class);
}
}



