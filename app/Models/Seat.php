<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    // Disables Laravel implicilty trying to find the "created_at" and "updated_at" columns in the seats table
    public $timestamps = false;

    // Defines the many-to-many relationship with the screenings table
    public function screenings()
    {
        return $this->belongsToMany(Screening::class);
    }
}
