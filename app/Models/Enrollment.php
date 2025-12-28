<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    /** @use HasFactory<\Database\Factories\EnrollmentFactory> */
    use HasFactory;

    protected $fillable = ["semester_offering_id"];

    public function semesterOffering(): BelongsTo
    {
        return $this->belongsTo(SemesterOffering::class);
    }

    public function cadet(): BelongsTo
    {
        return $this->belongsTo(Cadet::class);
    }


    #[Scope]
    public function male(Builder $query)
    {
        $query
            ->whereHas('cadet', fn($query) => $query->where('sex', 'Male'));
    }

    #[Scope]
    public function female(Builder $query)
    {
        $query
            ->whereHas('cadet', fn($query) => $query->where('sex', 'Female'));
    }
}
