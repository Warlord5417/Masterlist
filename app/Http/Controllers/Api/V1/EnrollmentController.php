<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Resources\EnrollmentResource;
use App\Models\Cadet;

class EnrollmentController extends Controller
{
    //
    public function store(StoreEnrollmentRequest $request, Cadet $cadet)
    {
        $enrollment = $cadet
            ->enrollments()
            ->create($request->validated());
        return new EnrollmentResource($enrollment);
    }
}
