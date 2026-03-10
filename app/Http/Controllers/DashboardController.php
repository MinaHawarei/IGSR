<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\CourseOffering;
use App\Models\User;

class DashboardController extends BaseController
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $capabilities = $this->capabilitiesFor($user);

        // Build stats based on role
        $stats = $this->buildStats($user);

        return Inertia::render('dashboard', [
            'user' => [
                'id'        => $user->id,
                'name'      => $user->name,
                'user_name' => $user->user_name,
            ],
            'capabilities'         => $capabilities,
            'totalCourses'         => $stats['totalCourses'],
            'completedAssignments' => $stats['completedAssignments'],
            'pendingExams'         => $stats['pendingExams'],
            'upcomingSchedule'     => $stats['upcomingSchedule'],
            'messagesCount'        => 0,
            'notificationsCount'   => 0,
        ]);
    }

    private function buildStats($user): array
    {
        if ($user->hasRole(['superAdmin', 'admin'])) {
            return [
                'totalCourses'         => Course::count(),
                'completedAssignments' => Assignment::where('due_date', '<', now())->count(),
                'pendingExams'         => Exam::where('start_time', '>', now())->count(),
                'upcomingSchedule'     => CourseOffering::where('status', 'open')->count() . ' active offerings',
            ];
        }

        if ($user->hasRole('student')) {
            $enrolledOfferingIds = $user->enrollments()
                ->where('status', 'enrolled')
                ->pluck('course_offering_id');

            return [
                'totalCourses'         => $enrolledOfferingIds->count(),
                'completedAssignments' => Assignment::whereIn('course_offering_id', $enrolledOfferingIds)
                    ->where('due_date', '<', now())->count(),
                'pendingExams'         => Exam::whereIn('course_offering_id', $enrolledOfferingIds)
                    ->where('start_time', '>', now())->count(),
                'upcomingSchedule'     => $enrolledOfferingIds->count() . ' enrolled courses',
            ];
        }

        // Professor / staff
        if ($user->hasRole(['professor', 'teachingStaff'])) {
            $teachingOfferingIds = $user->teachingOfferings()->pluck('course_offerings.id');

            return [
                'totalCourses'         => $teachingOfferingIds->count(),
                'completedAssignments' => Assignment::whereIn('course_offering_id', $teachingOfferingIds)->count(),
                'pendingExams'         => Exam::whereIn('course_offering_id', $teachingOfferingIds)
                    ->where('start_time', '>', now())->count(),
                'upcomingSchedule'     => $teachingOfferingIds->count() . ' teaching courses',
            ];
        }

        return [
            'totalCourses' => 0,
            'completedAssignments' => 0,
            'pendingExams' => 0,
            'upcomingSchedule' => 'No upcoming events',
        ];
    }

    protected function capabilitiesFor($user): array
    {
        $cacheKey = "capabilities:{$user->id}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($user) {
            $roles = $user->getRoleNames()->values()->all();
            $permissions = $user->getAllPermissions()->pluck('name')->values()->all();

            $widgets = [];

            // Admin widgets
            if ($user->hasRole(['superAdmin', 'admin'])) {
                $widgets = ['departments', 'programs', 'courses', 'students', 'grades', 'enrollments'];
            } elseif ($user->hasRole('professor') || $user->hasRole('teachingStaff')) {
                $widgets = ['courses', 'grades', 'assignments'];
            } elseif ($user->hasRole('student')) {
                $widgets = ['courses', 'grades'];
            }

            return compact('roles', 'permissions', 'widgets');
        });
    }

    public static function clearCapabilitiesCacheFor(int $userId): void
    {
        Cache::forget("capabilities:{$userId}");
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
