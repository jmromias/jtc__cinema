<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Disables Laravel implicilty trying to find the "created_at" and "updated_at" columns in the employees table
    public $timestamps = false;
}
