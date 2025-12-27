<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SemesterOffering extends Model
{
    /** @use HasFactory<\Database\Factories\SemesterOfferingFactory> */
    use HasFactory;

    protected $fillable = ["course_id"];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function cadets(): BelongsToMany
    {
        return $this->belongsToMany(Cadet::class, 'enrollments');
    }
}
