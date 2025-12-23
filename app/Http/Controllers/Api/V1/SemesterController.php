<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSemesterRequest;
use App\Http\Requests\UpdateSemesterRequest;
use App\Http\Resources\SemesterResource;
use App\Models\SchoolYear;

class SemesterController extends Controller
{
    public function store(SchoolYear $schoolYear, StoreSemesterRequest $request)
    {
        $semester = $schoolYear
            ->semesters()
            ->create($request->validated());
        return new SemesterResource($semester);
    }

    public function show(SchoolYear $schoolYear, string $semesterId)
    {
        $semester = $schoolYear
            ->semesters()
            ->with(["offerings" => fn($query) => $query->withCount('enrollments')])
            ->findOrFail($semesterId);
        return new SemesterResource($semester);
    }

    public function index(SchoolYear $schoolYear)
    {
        $semesters = $schoolYear
            ->semesters()
            ->with(["offerings" => fn($query) => $query->withCount('enrollments')])
            ->orderBy('nth_semester')
            ->paginate();
        return SemesterResource::collection($semesters);
    }

    public function update(SchoolYear $schoolYear, string $semesterId, UpdateSemesterRequest $request)
    {
        $semester = $schoolYear
            ->semesters()
            ->with(["offerings" => fn($query) => $query->withCount('enrollments')])
            ->findOrFail($semesterId);
        $semester->update($request->validated());
        return new SemesterResource($semester);
    }

    public function delete(SchoolYear $schoolYear, string $semesterId)
    {
        $schoolYear
            ->semesters()
            ->findOrFail($semesterId)
            ->delete();
    }
}
