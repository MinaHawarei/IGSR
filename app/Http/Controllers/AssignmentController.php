<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\CourseOffering;
use \Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:assignments.view')->only(['index', 'show']);
        $this->middleware('permission:assignments.manage')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('student')) {
            // Students see assignments for their enrolled offerings
            $enrolledOfferingIds = $user->enrollments()
                ->where('status', 'enrolled')
                ->pluck('course_offering_id');

            $assignments = Assignment::with('courseOffering.course')
                ->whereIn('course_offering_id', $enrolledOfferingIds)
                ->orderBy('due_date')
                ->get()
                ->map(fn($a) => $this->formatAssignment($a));
        } else {
            $assignments = Assignment::with('courseOffering.course')
                ->orderByDesc('created_at')
                ->get()
                ->map(fn($a) => $this->formatAssignment($a));
        }

        return Inertia::render('Assignments/Index', [
            'assignments' => $assignments,
        ]);
    }

    public function create()
    {
        $offerings = CourseOffering::with('course')
            ->get()
            ->map(fn($o) => [
                'id'    => $o->id,
                'label' => ($o->course->code ?? '') . ' - ' . ($o->course->name ?? ''),
            ]);

        return Inertia::render('Assignments/Create', [
            'offerings' => $offerings,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_offering_id' => ['required', 'exists:course_offerings,id'],
                'title'              => ['required', 'string', 'max:255'],
                'description'        => ['nullable', 'string', 'max:2000'],
                'due_date'           => ['required', 'date', 'after:now'],
                'max_score'          => ['required', 'integer', 'min:1', 'max:1000'],
            ]);

            Assignment::create($validated);

            return redirect()->route('assignments.index')
                ->with('success', 'Assignment created successfully.');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create assignment. Please try again.');
        }
    }

    public function show($id, Request $request)
    {
        $user = $request->user();
        $assignment = Assignment::with(['courseOffering.course', 'submissions.user'])->findOrFail($id);

        if ($user->hasRole('student')) {
            $canAccess = $user->enrollments()
                ->where('course_offering_id', $assignment->course_offering_id)
                ->whereIn('status', ['enrolled', 'passed', 'failed'])
                ->exists();

            if (! $canAccess) {
                abort(403, 'Unauthorized');
            }
        }

        return Inertia::render('Assignments/Show', [
            'assignment' => [
                'id'                 => $assignment->id,
                'title'              => $assignment->title,
                'description'        => $assignment->description,
                'due_date'           => $assignment->due_date?->format('Y-m-d H:i'),
                'max_score'          => $assignment->max_score,
                'course'             => $assignment->courseOffering->course->name ?? '',
                'submissions_count'  => $assignment->submissions->count(),
            ],
        ]);
    }

    public function edit($id)
    {
        $assignment = Assignment::findOrFail($id);
        $offerings = CourseOffering::with('course')
            ->get()
            ->map(fn($o) => [
                'id'    => $o->id,
                'label' => ($o->course->code ?? '') . ' - ' . ($o->course->name ?? ''),
            ]);

        return Inertia::render('Assignments/Edit', [
            'assignment' => $assignment,
            'offerings'  => $offerings,
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'course_offering_id' => ['required', 'exists:course_offerings,id'],
                'title'              => ['required', 'string', 'max:255'],
                'description'        => ['nullable', 'string', 'max:2000'],
                'due_date'           => ['required', 'date'],
                'max_score'          => ['required', 'integer', 'min:1', 'max:1000'],
            ]);

            $assignment = Assignment::findOrFail($id);
            $assignment->update($validated);

            return redirect()->route('assignments.show', $id)
                ->with('success', 'Assignment updated successfully.');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update assignment. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $assignment = Assignment::findOrFail($id);
                $assignment->delete();
            });
            return redirect()->route('assignments.index')
                ->with('success', 'Assignment deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete assignment. Please try again.');
        }
    }

    private function formatAssignment(Assignment $a): array
    {
        return [
            'id'        => $a->id,
            'title'     => $a->title,
            'course'    => $a->courseOffering->course->name ?? '',
            'due_date'  => $a->due_date?->format('Y-m-d H:i'),
            'max_score' => $a->max_score,
        ];
    }
}
