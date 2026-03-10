<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use App\Models\CourseOffering;
use App\Models\Course;
use App\Models\Semester;

class CourseOfferingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:course_offerings.view')->only(['index', 'show']);
        $this->middleware('permission:course_offerings.manage')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $offerings = CourseOffering::with(['course', 'semester'])
            ->orderByDesc('id')
            ->get()
            ->map(function ($offering) {
                return [
                    'id'              => $offering->id,
                    'course_name'     => [$offering->course->code ?? '', $offering->course->name ?? '', $offering->course->name_ar ?? ''],
                    'semester_name'   => $offering->semester->name ?? 'N/A',
                    'capacity'        => $offering->capacity,
                    'enrolled_count'  => $offering->enrolled_count,
                    'available_seats' => $offering->capacity - $offering->enrolled_count,
                    'status'          => $offering->status,
                ];
            });

        return Inertia::render('CourseOffering/Index', [
            'courses' => $offerings,
        ]);
    }

    public function create()
    {
        $courses   = Course::orderBy('name')->get(['id', 'code', 'name', 'name_ar']);
        $semesters = Semester::orderByDesc('start_date')->get(['id', 'name', 'status']);

        return Inertia::render('CourseOffering/Create', [
            'courses'   => $courses,
            'semesters' => $semesters,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_id'   => ['required', 'exists:courses,id'],
                'semester_id' => ['required', 'exists:semesters,id'],
                'capacity'    => ['required', 'integer', 'min:1', 'max:500'],
                'status'      => ['sometimes', 'in:open,closed'],
            ]);

            // Prevent duplicate offerings for same course+semester
            $exists = CourseOffering::where('course_id', $validated['course_id'])
                ->where('semester_id', $validated['semester_id'])
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'This course is already offered in the selected semester.');
            }

            $validated['enrolled_count'] = 0;
            $validated['status'] = $validated['status'] ?? 'open';

            CourseOffering::create($validated);

            return redirect()->route('CourseOffering.index')
                ->with('success', 'Course offering created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create course offering. Please try again.');
        }
    }

    public function show($id)
    {
        $offering = CourseOffering::with(['course', 'semester', 'professors'])->findOrFail($id);

        return Inertia::render('CourseOffering/Show', [
            'offering' => [
                'id'              => $offering->id,
                'course'          => $offering->course,
                'semester'        => $offering->semester,
                'capacity'        => $offering->capacity,
                'enrolled_count'  => $offering->enrolled_count,
                'status'          => $offering->status,
                'professors'      => $offering->professors->map(fn($p) => ['id' => $p->id, 'name' => $p->name]),
            ],
        ]);
    }

    public function edit($id)
    {
        $offering  = CourseOffering::findOrFail($id);
        $courses   = Course::orderBy('name')->get(['id', 'code', 'name', 'name_ar']);
        $semesters = Semester::orderByDesc('start_date')->get(['id', 'name', 'status']);

        return Inertia::render('CourseOffering/Edit', [
            'offering'  => $offering,
            'courses'   => $courses,
            'semesters' => $semesters,
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'course_id'   => ['required', 'exists:courses,id'],
                'semester_id' => ['required', 'exists:semesters,id'],
                'capacity'    => ['required', 'integer', 'min:1', 'max:500'],
                'status'      => ['required', 'in:open,closed'],
            ]);

            $offering = CourseOffering::findOrFail($id);

            // Check duplicate (excluding current)
            $exists = CourseOffering::where('course_id', $validated['course_id'])
                ->where('semester_id', $validated['semester_id'])
                ->where('id', '<>', $offering->id)
                ->exists();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'This course is already offered in the selected semester.');
            }

            // Don't allow capacity below current enrollment
            if ($validated['capacity'] < $offering->enrolled_count) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Capacity cannot be less than current enrollment count ('.$offering->enrolled_count.').');
            }

            $offering->update($validated);

            return redirect()->route('CourseOffering.index')
                ->with('success', 'Course offering updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update course offering. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $offering = CourseOffering::findOrFail($id);

            if ($offering->enrolled_count > 0) {
                return redirect()->back()
                    ->with('error', 'Cannot delete offering with active enrollments.');
            }

            $offering->delete();

            return redirect()->route('CourseOffering.index')
                ->with('success', 'Course offering deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete course offering. Please try again.');
        }
    }
}
