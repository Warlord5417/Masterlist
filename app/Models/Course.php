<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    public function semesters(): BelongsToMany
    {
        return $this->belongsToMany(Semester::class, 'semester_offerings', 'course_id', 'semester_id')
            ->withTimestamps();
    }
}
