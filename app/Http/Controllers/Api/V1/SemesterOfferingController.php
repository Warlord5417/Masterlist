<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSemesterOfferingRequest;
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
            ->findOrFail($offeringId);
        return new SemesterOfferingResource($offering);
    }

    public function index(Semester $semester)
    {
        $offerings = $semester
            ->offerings()
            ->paginate();
        return SemesterOfferingResource::collection($offerings);
    }

    public function delete(Semester $semester, string $offeringId)
    {
        $semester
            ->offerings()
            ->findOrFail($offeringId)
            ->delete();
    }
}
