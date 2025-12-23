<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSemesterOfferingRequest;
use App\Http\Requests\UpdateSemesterOfferingRequest;
use App\Http\Resources\SemesterOfferingResource;
use App\Models\Semester;

class SemesterOfferingController extends Controller
{
    public function store(Semester $semester, StoreSemesterOfferingRequest $request)
    {
        $offering = $semester
            ->offerings()
            ->create($request->validated());
        return new SemesterOfferingResource($offering);
    }

    public function show(Semester $semester, string $offeringId)
    {
        $offering = $semester
            ->offerings()
            ->withCount('enrollments')
            ->findOrFail($offeringId);
        return new SemesterOfferingResource($offering);
    }

    public function index(Semester $semester)
    {
        $offerings = $semester
            ->offerings()
            ->withCount('enrollments')
            ->paginate();
        return SemesterOfferingResource::collection($offerings);
    }

    public function update(Semester $semester, string $offeringId, UpdateSemesterOfferingRequest $request)
    {
        $offering = $semester
            ->offerings()
            ->withCount('enrollments')
            ->findOrFail($offeringId);
        $offering->update($request->validated());
        return new SemesterOfferingResource($offering);
    }

    public function delete(Semester $semester, string $offeringId)
    {
        $semester
            ->offerings()
            ->findOrFail($offeringId)
            ->delete();
    }
}
