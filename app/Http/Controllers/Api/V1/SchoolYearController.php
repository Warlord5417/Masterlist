<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSchoolYearRequest;
use App\Http\Requests\UpdateSchoolYearRequest;
use App\Http\Resources\SchoolYearResource;
use App\Models\SchoolYear;

class SchoolYearController extends Controller
{
    //
    public function store(StoreSchoolYearRequest $request)
    {
        return new SchoolYearResource(SchoolYear::create($request->validated()));
    }

    public function index()
    {
        $schoolYears = SchoolYear::withCount('semesters')->paginate();
        return SchoolYearResource::collection($schoolYears);
    }

    public function show(SchoolYear $schoolYear)
    {
        return new SchoolYearResource($schoolYear);
    }

    public function update(SchoolYear $schoolYear, UpdateSchoolYearRequest $request)
    {
        $schoolYear->update($request->validated());
        return new SchoolYearResource($schoolYear);
    }

    public function delete(SchoolYear $schoolYear)
    {
        $schoolYear->delete();
    }
}
