<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cadet extends Model
{
    /** @use HasFactory<\Database\Factories\CadetFactory> */
    use HasFactory;

    protected $fillable = [
        "edp_number",
        "serial_number",
        "first_name",
        "middle_name",
        "last_name",
        "sex",
        "date_of_birth",
        "height_in_meters",
        "weight_in_kilograms",
        "blood_type"
    ];
}
