<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function offerings(): BelongsToMany
    {
        return $this->belongsToMany(SemesterOffering::class, 'enrollments');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    #[Scope]
    protected function female(Builder $query)
    {
        $query->where('sex', 'Female');
    }

    #[Scope]
    protected function male(Builder $query)
    {
        $query->where('sex', 'Male');
    }
}
