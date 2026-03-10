<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Enrollment;
use App\Models\CourseOffering;

class EnrollmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:enrollment.view|enrollment.enroll')->only(['index', 'show']);
        $this->middleware('permission:enrollment.enroll')->only(['create', 'store']);
        $this->middleware('permission:enrollment.drop|enrollment.manage')->only(['destroy']);
    }

    /**
     * List enrollments — students see own, admins see all.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Enrollment::with(['courseOffering.course', 'courseOffering.semester', 'user']);

        // Students can only see their own enrollments
        if ($user->hasRole('student')) {
            $query->where('user_id', $user->id);
        }

        $enrollments = $query->orderByDesc('enrolled_at')
            ->get()
            ->map(function ($enrollment) {
                return [
                    'id'            => $enrollment->id,
                    'student_name'  => $enrollment->user->name ?? 'N/A',
                    'student_id'    => $enrollment->user_id,
                    'course_code'   => $enrollment->courseOffering->course->code ?? '',
                    'course_name'   => $enrollment->courseOffering->course->name ?? '',
                    'semester'      => $enrollment->courseOffering->semester->name ?? '',
                    'status'        => $enrollment->status,
                    'enrolled_at'   => $enrollment->enrolled_at?->format('Y-m-d'),
                ];
            });

        return Inertia::render('Enrollments/Index', [
            'enrollments' => $enrollments,
        ]);
    }

    public function create(Request $request)
    {
        $offerings = CourseOffering::with(['course', 'semester'])
            ->open()
            ->get()
            ->map(function ($o) {
                return [
                    'id'              => $o->id,
                    'label'           => $o->course->code . ' - ' . $o->course->name . ' (' . ($o->semester->name ?? '') . ')',
                    'available_seats' => $o->capacity - $o->enrolled_count,
                ];
            })
            ->filter(fn($o) => $o['available_seats'] > 0)
            ->values();

        return Inertia::render('Enrollments/Create', [
            'offerings' => $offerings,
        ]);
    }

    /**
     * Enroll a student in an offering.
     * Students can only enroll themselves.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'course_offering_id' => ['required', 'exists:course_offerings,id'],
        ]);

        // Students can only enroll themselves
        $studentId = $user->id;

        try {
            $enrollment = DB::transaction(function () use ($validated, $studentId) {
                // Lock the offering for atomicity
                $offering = CourseOffering::lockForUpdate()->findOrFail($validated['course_offering_id']);

                // Check offering is open
                if ($offering->status !== 'open') {
                    throw new \RuntimeException('This course offering is currently closed for enrollment.');
                }

                // Check capacity
                if (!$offering->hasSpace()) {
                    throw new \RuntimeException('This course offering is full. No seats available.');
                }

                // Prevent duplicate enrollment
                $existing = Enrollment::where('user_id', $studentId)
                    ->where('course_offering_id', $offering->id)
                    ->whereIn('status', ['enrolled'])
                    ->exists();

                if ($existing) {
                    throw new \RuntimeException('You are already enrolled in this course offering.');
                }

                // Create enrollment
                $enrollment = Enrollment::create([
                    'user_id'            => $studentId,
                    'course_offering_id' => $offering->id,
                    'status'             => 'enrolled',
                    'enrolled_at'        => now(),
                ]);

                // Increment enrolled count
                $offering->increment('enrolled_count');

                return $enrollment;
            });

            Log::info('Enrollment created', ['enrollment_id' => $enrollment->id, 'user_id' => $studentId]);

            return redirect()->route('enrollments.index')
                ->with('success', 'Successfully enrolled in the course.');

        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Enrollment failed', ['user_id' => $studentId, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to enroll. Please try again.');
        }
    }

    public function show($id, Request $request)
    {
        $user = $request->user();
        $enrollment = Enrollment::with(['courseOffering.course', 'courseOffering.semester', 'user', 'grade'])
            ->findOrFail($id);

        // Students can only view their own enrollments
        if ($user->hasRole('student') && $enrollment->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Enrollments/Show', [
            'enrollment' => [
                'id'          => $enrollment->id,
                'student'     => $enrollment->user->name,
                'course_code' => $enrollment->courseOffering->course->code ?? '',
                'course_name' => $enrollment->courseOffering->course->name ?? '',
                'semester'    => $enrollment->courseOffering->semester->name ?? '',
                'status'      => $enrollment->status,
                'enrolled_at' => $enrollment->enrolled_at?->format('Y-m-d'),
                'grade'       => $enrollment->grade ? [
                    'grade'        => $enrollment->grade->grade,
                    'letter_grade' => $enrollment->grade->letter_grade,
                    'status'       => $enrollment->grade->status,
                ] : null,
            ],
        ]);
    }

    /**
     * Drop/withdraw from a course (soft withdraw).
     */
    public function destroy($id, Request $request)
    {
        $user = $request->user();
        $enrollment = Enrollment::findOrFail($id);

        // Students can only drop their own enrollments
        if ($user->hasRole('student') && $enrollment->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        if ($enrollment->status !== 'enrolled') {
            return redirect()->back()
                ->with('error', 'Only active enrollments can be withdrawn.');
        }

        try {
            DB::transaction(function () use ($enrollment) {
                $enrollment->update([
                    'status'       => 'withdrawn',
                    'withdrawn_at' => now(),
                ]);

                $offering = CourseOffering::find($enrollment->course_offering_id);
                if ($offering && $offering->enrolled_count > 0) {
                    $offering->decrement('enrolled_count');
                }
            });

            Log::info('Enrollment withdrawn', ['enrollment_id' => $enrollment->id, 'user_id' => $user->id]);

            return redirect()->route('enrollments.index')
                ->with('success', 'Successfully withdrawn from the course.');
        } catch (\Exception $e) {
            Log::error('Withdrawal failed', ['enrollment_id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Failed to withdraw. Please try again.');
        }
    }
}
