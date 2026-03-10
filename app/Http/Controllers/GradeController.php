<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use App\Models\Grade;
use App\Models\Enrollment;
use App\Models\CourseOffering;
use Illuminate\Support\Facades\DB;
use \Illuminate\Validation\ValidationException;

class GradeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:grading.view')->only(['index', 'show']);
        $this->middleware('permission:grading.grade')->only(['create', 'store', 'edit', 'update']);
    }

    /**
     * List grades — students see own, professors/admins see all.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Grade::with([
            'enrollment.user',
            'enrollment.courseOffering.course',
            'enrollment.courseOffering.semester',
        ]);

        if ($user->hasRole('student')) {
            $query->whereHas('enrollment', fn($q) => $q->where('user_id', $user->id));
        }

        $grades = $query->orderByDesc('updated_at')
            ->get()
            ->map(function ($grade) {
                $enrollment = $grade->enrollment;
                return [
                    'id'           => $grade->id,
                    'student_name' => $enrollment->user->name ?? 'N/A',
                    'course_code'  => $enrollment->courseOffering->course->code ?? '',
                    'course_name'  => $enrollment->courseOffering->course->name ?? '',
                    'semester'     => $enrollment->courseOffering->semester->name ?? '',
                    'grade'        => $grade->grade,
                    'letter_grade' => $grade->letter_grade,
                    'status'       => $grade->status,
                    'remarks'      => $grade->remarks,
                ];
            });

        return Inertia::render('Grades/Index', [
            'grades' => $grades,
        ]);
    }

    public function create(Request $request)
    {
        // Show enrollments that don't yet have a grade
        $enrollments = Enrollment::with(['user', 'courseOffering.course'])
            ->where('status', 'enrolled')
            ->doesntHave('grade')
            ->get()
            ->map(fn($e) => [
                'id'    => $e->id,
                'label' => ($e->user->name ?? '') . ' — ' . ($e->courseOffering->course->name ?? ''),
            ]);

        return Inertia::render('Grades/Create', [
            'enrollments' => $enrollments,
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'enrollment_id' => ['required', 'exists:enrollments,id', 'unique:grades,enrollment_id'],
                'grade'         => ['required', 'numeric', 'min:0', 'max:100'],
                'remarks'       => ['nullable', 'string', 'max:255'],
            ]);

            // Auto-compute letter grade & status
            $letterGrade = Grade::numericToLetter((float) $validated['grade']);
            $status = ((float) $validated['grade'] >= 65) ? 'completed' : 'failed';
            DB::transaction(function () use ($validated, $letterGrade, $status) {
                Grade::create([
                    'enrollment_id' => $validated['enrollment_id'],
                    'grade'         => $validated['grade'],
                    'letter_grade'  => $letterGrade,
                    'remarks'       => $validated['remarks'] ?? null,
                    'status'        => $status,
                ]);
                // Update enrollment status
                $enrollment = Enrollment::find($validated['enrollment_id']);
                if ($enrollment) {
                    $enrollment->update(['status' => $status === 'completed' ? 'passed' : 'failed']);
                }
            });

            Log::info('Grade recorded', ['enrollment_id' => $validated['enrollment_id'], 'grade' => $validated['grade']]);

            return redirect()->route('grades.index')
            ->with('success', 'Grade recorded successfully.');


        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to record grade. Please try again.');
        }
    }

    public function show($id, Request $request)
    {

        $user = $request->user();
        $grade = Grade::with([
            'enrollment.user',
            'enrollment.courseOffering.course',
            'enrollment.courseOffering.semester',
        ])->findOrFail($id);

        // Students can only view their own grades
        if ($user->hasRole('student') && $grade->enrollment->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Grades/Show', [
            'grade' => [
                'id'           => $grade->id,
                'student_name' => $grade->enrollment->user->name ?? '',
                'course_name'  => $grade->enrollment->courseOffering->course->name ?? '',
                'semester'     => $grade->enrollment->courseOffering->semester->name ?? '',
                'grade'        => $grade->grade,
                'letter_grade' => $grade->letter_grade,
                'gpa_points'   => Grade::letterToGpa($grade->letter_grade ?? 'F'),
                'status'       => $grade->status,
                'remarks'      => $grade->remarks,
            ],
        ]);
    }

    public function edit($id)
    {
        $grade = Grade::with('enrollment.user', 'enrollment.courseOffering.course')->findOrFail($id);

        return Inertia::render('Grades/Edit', [
            'grade' => [
                'id'            => $grade->id,
                'enrollment_id' => $grade->enrollment_id,
                'student_name'  => $grade->enrollment->user->name ?? '',
                'course_name'   => $grade->enrollment->courseOffering->course->name ?? '',
                'grade'         => $grade->grade,
                'remarks'       => $grade->remarks,
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'grade'   => ['required', 'numeric', 'min:0', 'max:100'],
                'remarks' => ['nullable', 'string', 'max:255'],
            ]);
            DB::transaction(function () use ($validated, $id) {
                $grade = Grade::findOrFail($id);
                $letterGrade = Grade::numericToLetter((float) $validated['grade']);
                $status = ((float) $validated['grade'] >= 65) ? 'completed' : 'failed';

                $grade->update([
                    'grade'        => $validated['grade'],
                    'letter_grade' => $letterGrade,
                    'remarks'      => $validated['remarks'] ?? null,
                    'status'       => $status,
                ]);

                // Update enrollment status
                $enrollment = Enrollment::find($grade->enrollment_id);
                if ($enrollment) {
                    $enrollment->update(['status' => $status === 'completed' ? 'passed' : 'failed']);
                }

            });

            Log::info('Grade updated', ['grade_id' => $id, 'new_grade' => $validated['grade']]);

            return redirect()->route('grades.show', $id)
                ->with('success', 'Grade updated successfully.');
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update grade. Please try again.');
        }
    }

    private function formatGrade(Grade $g): array
    {
        return [
            'id'           => $g->id,
            'grade'        => $g->grade,
            'letter_grade' => $g->letter_grade,
            'status'       => $g->status,
        ];
    }
}
