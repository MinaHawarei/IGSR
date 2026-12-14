<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use App\Models\Exam;
use App\Models\CourseOffering;

class ExamController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:exams.view')->only(['index', 'show']);
        $this->middleware('permission:exams.manage')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('student')) {
            $enrolledOfferingIds = $user->enrollments()
                ->where('status', 'enrolled')
                ->pluck('course_offering_id');

            $exams = Exam::with('courseOffering.course')
                ->whereIn('course_offering_id', $enrolledOfferingIds)
                ->orderBy('start_time')
                ->get()
                ->map(fn($e) => $this->formatExam($e));
        } else {
            $exams = Exam::with('courseOffering.course')
                ->orderByDesc('start_time')
                ->get()
                ->map(fn($e) => $this->formatExam($e));
        }

        return Inertia::render('Exams/Index', [
            'exams' => $exams,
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

        return Inertia::render('Exams/Create', [
            'offerings' => $offerings,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'course_offering_id' => ['required', 'exists:course_offerings,id'],
                'title'              => ['required', 'string', 'max:255'],
                'start_time'         => ['required', 'date'],
                'end_time'           => ['required', 'date', 'after:start_time'],
                'duration'           => ['required', 'integer', 'min:1', 'max:600'],
            ]);

            Exam::create($validated);

            return redirect()->route('exams.index')
                ->with('success', 'Exam created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create exam. Please try again.');
        }
    }

    public function show($id)
    {
        $user = request()->user();
        $exam = Exam::with(['courseOffering.course', 'questions'])->findOrFail($id);

        if ($user?->hasRole('student')) {
            $canAccess = $user->enrollments()
                ->where('course_offering_id', $exam->course_offering_id)
                ->whereIn('status', ['enrolled', 'passed', 'failed'])
                ->exists();

            if (! $canAccess) {
                abort(403, 'Unauthorized');
            }
        }

        return Inertia::render('Exams/Show', [
            'exam' => [
                'id'              => $exam->id,
                'title'           => $exam->title,
                'course'          => $exam->courseOffering->course->name ?? '',
                'start_time'      => $exam->start_time?->format('Y-m-d H:i'),
                'end_time'        => $exam->end_time?->format('Y-m-d H:i'),
                'duration'        => $exam->duration,
                'questions_count' => $exam->questions->count(),
            ],
        ]);
    }

    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        $offerings = CourseOffering::with('course')
            ->get()
            ->map(fn($o) => [
                'id'    => $o->id,
                'label' => ($o->course->code ?? '') . ' - ' . ($o->course->name ?? ''),
            ]);

        return Inertia::render('Exams/Edit', [
            'exam'      => $exam,
            'offerings' => $offerings,
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'course_offering_id' => ['required', 'exists:course_offerings,id'],
                'title'              => ['required', 'string', 'max:255'],
                'start_time'         => ['required', 'date'],
                'end_time'           => ['required', 'date', 'after:start_time'],
                'duration'           => ['required', 'integer', 'min:1', 'max:600'],
            ]);

            $exam = Exam::findOrFail($id);
            $exam->update($validated);

            return redirect()->route('exams.show', $id)
                ->with('success', 'Exam updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update exam. Please try again.');
        }
    }

    public function destroy($id)
    {
        try {
            $exam = Exam::findOrFail($id);
            $exam->delete();

            return redirect()->route('exams.index')
                ->with('success', 'Exam deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete exam. Please try again.');
        }
    }

    private function formatExam(Exam $e): array
    {
        return [
            'id'         => $e->id,
            'title'      => $e->title,
            'course'     => $e->courseOffering->course->name ?? '',
            'start_time' => $e->start_time?->format('Y-m-d H:i'),
            'end_time'   => $e->end_time?->format('Y-m-d H:i'),
            'duration'   => $e->duration,
        ];
    }
}
