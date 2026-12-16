<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Screening extends Model
{
    // Disables Laravel implicilty trying to find the "created_at" and "updated_at" columns in the screenings table
    public $timestamps = false;

    // Defines the many-to-many relationship with the seats table
    public function seats()
    {
        return $this->belongsToMany(Seat::class);
    }
}
