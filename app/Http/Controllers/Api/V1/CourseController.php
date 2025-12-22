<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;

class CourseController extends Controller
{
    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());
        return new CourseResource($course);
    }

    public function index()
    {
        $courses = Course::paginate();
        return CourseResource::collection($courses);
    }

    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    public function update(Course $course, UpdateCourseRequest $request)
    {
        $course->update($request->validated());
        return new CourseResource($course);
    }

    public function delete(Course $course)
    {
        $course->delete();
    }
}
