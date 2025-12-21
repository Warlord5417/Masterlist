<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSemesterRequest;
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
            ->findOrFail($semesterId);
        return new SemesterResource($semester);
    }

    public function index(SchoolYear $schoolYear)
    {
        $semesters = $schoolYear
            ->semesters()
            ->with('schoolYear')
            ->orderBy('nth_semester')
            ->paginate();
        return SemesterResource::collection($semesters);
    }
}
