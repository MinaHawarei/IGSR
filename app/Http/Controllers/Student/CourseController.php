<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use App\Models\Course;
use App\Models\Program;
use App\Models\CourseOffering;


class CourseController extends Controller
{
     public function __construct()
    {
        $this->middleware('permission:enrollment.enroll')->only(['index','show','create','store','edit','update']);
        $this->middleware('permission:enrollment.drop')->only(['destroy']);
    }

    public function index()
    {
        $courses = CourseOffering::with(['course', 'semester'])
            ->where('status', 'open')
            ->get()
            ->map(function ($offering) {
                return [
                    'id' => $offering->id,
                    'course_name' => [$offering->course->code, $offering->course->name, $offering->course->name_ar],
                    'capacity' => $offering->capacity,
                    'enrolled_count' => $offering->enrolled_count,
                    'available_seats' => $offering->capacity - $offering->enrolled_count,
                ];
            });
        return Inertia::render('StudentCourses/Index', [
            'courses' => $courses,
        ]);
    }

    public function show($id, Request $request)
    {
        $user = $request->user();

        $offering = CourseOffering::with(['course.program.department', 'semester'])
            ->findOrFail($id);

        if ($user->hasRole('student')) {
            $isEnrolled = $user->enrollments()
                ->where('course_offering_id', $offering->id)
                ->whereIn('status', ['enrolled', 'passed', 'failed'])
                ->exists();

            if (! $isEnrolled && $offering->status !== 'open') {
                abort(403, 'Unauthorized');
            }
        }

        return Inertia::render('StudentCourses/Show', [
            'course' => [
                'id' => $offering->course?->id,
                'name' => $offering->course?->name,
                'name_ar' => $offering->course?->name_ar,
                'code' => $offering->course?->code,
                'description' => $offering->course?->description,
            ],
        ]);
    }
}
