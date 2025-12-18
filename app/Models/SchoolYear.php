<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class SchoolYear extends Model
{
    /** @use HasFactory<\Database\Factories\SchoolYearFactory> */
    use HasFactory;
    protected $fillable = ['start', 'end'];

    public function semesters(): HasMany
    {
        return $this
            ->hasMany(Semester::class);
    }

    public function semesterOfferings(): HasManyThrough
    {
        return $this
            ->hasManyThrough(SemesterOffering::class, Semester::class);
    }
}
