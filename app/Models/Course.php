<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = ["code", "descriptive_name"];

    public function semesters(): BelongsToMany
    {
        return $this->belongsToMany(Semester::class, 'semester_offerings', 'course_id', 'semester_id')
            ->withTimestamps();
    }

    public function offerings(): HasMany
    {
        return $this->hasMany(SemesterOffering::class);
    }

    public function enrollments(): HasManyThrough
    {
        return $this->hasManyThrough(Enrollment::class, SemesterOffering::class);
    }
}
