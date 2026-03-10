<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseOffering;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamSubmission;
use App\Models\Grade;
use App\Models\Program;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class UniversityDataSeeder extends Seeder
{
    /**
     * @var array<string, int>
     */
    private array $departmentIds = [];

    /**
     * @var array<string, int>
     */
    private array $programIds = [];

    /**
     * @var array<string, int>
     */
    private array $semesterIds = [];

    /**
     * @var array<string, int>
     */
    private array $courseIds = [];

    /**
     * @var array<string, int>
     */
    private array $userIds = [];

    /**
     * @var array<string, int>
     */
    private array $offeringIds = [];

    /**
     * @var array<string, int>
     */
    private array $enrollmentIds = [];

    /**
     * @var array<string, int>
     */
    private array $assignmentIds = [];

    /**
     * @var array<string, int>
     */
    private array $examIds = [];

    /**
     * @var array<string, int>
     */
    private array $examQuestionIds = [];

    /**
     * @var array<string, int>
     */
    private array $badgeIds = [];

    public function run(): void
    {
        $this->seedDepartments();
        $this->seedPrograms();
        $this->seedSemesters();
        $this->seedCourses();
        $this->seedUsers();
        $this->seedCourseOfferings();
        $this->seedCourseOfferingProfessors();
        $this->seedEnrollments();
        $this->seedGrades();
        $this->seedLessons();
        $this->seedAssignments();
        $this->seedAssignmentSubmissions();
        $this->seedExams();
        $this->seedExamQuestions();
        $this->seedExamSubmissions();
        $this->seedExamAnswers();
        $this->seedLiveClasses();
        $this->seedBadges();
        $this->seedUserBadges();
        $this->seedCertificates();
        $this->seedMessages();
        $this->seedNotifications();
    }

    private function seedDepartments(): void
    {
        $departments = [
            ['key' => 'it', 'name' => 'Information Technology', 'name_ar' => 'تكنولوجيا المعلومات', 'description' => 'Networks, systems administration, and enterprise IT.'],
            ['key' => 'cs', 'name' => 'Computer Science', 'name_ar' => 'علوم الحاسب', 'description' => 'Software engineering, algorithms, and data science.'],
            ['key' => 'plant', 'name' => 'Plant Sciences', 'name_ar' => 'علوم نباتات', 'description' => 'Plant biology, physiology, and biotechnology.'],
            ['key' => 'business', 'name' => 'Business Administration', 'name_ar' => 'إدارة الأعمال', 'description' => 'Management, finance, and organizational studies.'],
            ['key' => 'math', 'name' => 'Mathematics', 'name_ar' => 'الرياضيات', 'description' => 'Pure math, statistics, and computational modeling.'],
        ];

        foreach ($departments as $data) {
            $department = Department::query()->updateOrCreate(
                ['name' => $data['name']],
                ['name_ar' => $data['name_ar'], 'description' => $data['description']]
            );

            $this->departmentIds[$data['key']] = (int) $department->id;
        }
    }

    private function seedPrograms(): void
    {
        $programs = [
            ['key' => 'it_bsc', 'code' => 'IT-BSC', 'name' => 'BSc Information Technology', 'name_ar' => 'بكالوريوس تكنولوجيا المعلومات', 'level' => 'Bachelors', 'department_key' => 'it', 'description' => 'Undergraduate program in IT infrastructure and services.'],
            ['key' => 'cs_bsc', 'code' => 'CS-BSC', 'name' => 'BSc Computer Science', 'name_ar' => 'بكالوريوس علوم الحاسب', 'level' => 'Bachelors', 'department_key' => 'cs', 'description' => 'Undergraduate program in software and algorithms.'],
            ['key' => 'pls_bsc', 'code' => 'PLS-BSC', 'name' => 'BSc Plant Sciences', 'name_ar' => 'بكالوريوس علوم نباتات', 'level' => 'Bachelors', 'department_key' => 'plant', 'description' => 'Undergraduate studies in plant sciences and field labs.'],
            ['key' => 'btec_bsc', 'code' => 'BTEC-BSC', 'name' => 'BSc Plant Biotechnology', 'name_ar' => 'بكالوريوس التكنولوجيا الحيوية النباتية', 'level' => 'Bachelors', 'department_key' => 'plant', 'description' => 'Biotechnology applications for plant improvement.'],
            ['key' => 'mba_mas', 'code' => 'MBA-MAS', 'name' => 'Master of Business Administration', 'name_ar' => 'ماجستير إدارة الأعمال', 'level' => 'Masters', 'department_key' => 'business', 'description' => 'Graduate business and strategic management program.'],
            ['key' => 'ds_msc', 'code' => 'DS-MSC', 'name' => 'MSc Data Science', 'name_ar' => 'ماجستير علوم البيانات', 'level' => 'Masters', 'department_key' => 'math', 'description' => 'Graduate program in statistics, ML, and analytics.'],
        ];

        foreach ($programs as $data) {
            $program = Program::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'name_ar' => $data['name_ar'],
                    'level' => $data['level'],
                    'department_id' => $this->requireId($this->departmentIds, $data['department_key'], 'department'),
                    'description' => $data['description'],
                ]
            );

            $this->programIds[$data['key']] = (int) $program->id;
        }
    }

    private function seedSemesters(): void
    {
        $semesters = [
            ['key' => 'fall_2025', 'name' => 'Fall 2025', 'start_date' => '2025-09-01', 'end_date' => '2026-01-15', 'status' => 'completed'],
            ['key' => 'spring_2026', 'name' => 'Spring 2026', 'start_date' => '2026-02-01', 'end_date' => '2026-06-30', 'status' => 'active'],
            ['key' => 'fall_2026', 'name' => 'Fall 2026', 'start_date' => '2026-09-01', 'end_date' => '2027-01-15', 'status' => 'upcoming'],
        ];

        foreach ($semesters as $data) {
            $semester = Semester::query()->updateOrCreate(
                ['name' => $data['name']],
                ['start_date' => $data['start_date'], 'end_date' => $data['end_date'], 'status' => $data['status']]
            );

            $this->semesterIds[$data['key']] = (int) $semester->id;
        }
    }

    private function seedCourses(): void
    {
        $courses = [
            ['code' => 'IT101', 'name' => 'Introduction to Information Technology', 'name_ar' => 'مدخل إلى تكنولوجيا المعلومات', 'credits' => 3, 'expiry' => 5, 'program_key' => 'it_bsc', 'description' => 'Fundamentals of IT services and infrastructure.'],
            ['code' => 'IT201', 'name' => 'Database Systems', 'name_ar' => 'نظم قواعد البيانات', 'credits' => 3, 'expiry' => 5, 'program_key' => 'it_bsc', 'description' => 'Relational modeling, SQL, and transactions.'],
            ['code' => 'CS102', 'name' => 'Programming Fundamentals', 'name_ar' => 'أساسيات البرمجة', 'credits' => 4, 'expiry' => 5, 'program_key' => 'cs_bsc', 'description' => 'Procedural programming and problem solving.'],
            ['code' => 'CS210', 'name' => 'Data Structures', 'name_ar' => 'هياكل البيانات', 'credits' => 3, 'expiry' => 5, 'program_key' => 'cs_bsc', 'description' => 'Core data structures and complexity analysis.'],
            ['code' => 'PLS101', 'name' => 'General Botany', 'name_ar' => 'مبادئ علم النبات', 'credits' => 3, 'expiry' => 5, 'program_key' => 'pls_bsc', 'description' => 'Plant morphology, taxonomy, and ecology.'],
            ['code' => 'PLS220', 'name' => 'Plant Physiology', 'name_ar' => 'فسيولوجيا النبات', 'credits' => 3, 'expiry' => 5, 'program_key' => 'pls_bsc', 'description' => 'Plant growth, metabolism, and stress responses.'],
            ['code' => 'BTEC210', 'name' => 'Plant Biotechnology', 'name_ar' => 'التكنولوجيا الحيوية النباتية', 'credits' => 3, 'expiry' => 5, 'program_key' => 'btec_bsc', 'description' => 'Gene editing and tissue culture in plants.'],
            ['code' => 'MBA510', 'name' => 'Strategic Management', 'name_ar' => 'الإدارة الاستراتيجية', 'credits' => 3, 'expiry' => 6, 'program_key' => 'mba_mas', 'description' => 'Competitive strategy and business planning.'],
            ['code' => 'DS530', 'name' => 'Machine Learning for Analytics', 'name_ar' => 'تعلم الآلة للتحليلات', 'credits' => 3, 'expiry' => 6, 'program_key' => 'ds_msc', 'description' => 'Supervised and unsupervised learning workflows.'],
        ];

        foreach ($courses as $data) {
            $course = Course::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'name' => $data['name'],
                    'name_ar' => $data['name_ar'],
                    'description' => $data['description'],
                    'credits' => $data['credits'],
                    'expiry' => $data['expiry'],
                    'program_id' => $this->requireId($this->programIds, $data['program_key'], 'program'),
                ]
            );

            $this->courseIds[$data['code']] = (int) $course->id;
        }
    }

    private function seedUsers(): void
    {
        $defaultPassword = Hash::make('Password@123');

        $users = [
            [
                'key' => 'super_admin',
                'role' => 'superAdmin',
                'name' => 'Super Admin',
                'user_name' => '1406-00-001',
                'email' => 'superadmin@igsr.edu',
                'acadimic_email' => 'superadmin@igsr.edu',
                'status' => 'active',
                'department_key' => 'it',
                'program_key' => 'it_bsc',
                'national_id' => '2990101000001',
                'phone_number' => '01010000001',
            ],
            [
                'key' => 'admin_ops',
                'role' => 'admin',
                'name' => 'System Admin',
                'user_name' => '1406-00-002',
                'email' => 'admin@igsr.edu',
                'acadimic_email' => 'admin@igsr.edu',
                'status' => 'active',
                'department_key' => 'business',
                'program_key' => 'mba_mas',
                'national_id' => '2990101000002',
                'phone_number' => '01010000002',
            ],
            [
                'key' => 'prof_it',
                'role' => 'professor',
                'name' => 'Dr. Ahmed Nasser',
                'user_name' => '1406-10-001',
                'email' => 'ahmed.nasser@igsr.edu',
                'acadimic_email' => 'ahmed.nasser@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'it',
                'program_key' => 'it_bsc',
                'national_id' => '2990101000101',
                'phone_number' => '01010000101',
            ],
            [
                'key' => 'prof_cs',
                'role' => 'professor',
                'name' => 'Dr. Salma Adel',
                'user_name' => '1406-10-002',
                'email' => 'salma.adel@igsr.edu',
                'acadimic_email' => 'salma.adel@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'cs',
                'program_key' => 'cs_bsc',
                'national_id' => '2990101000102',
                'phone_number' => '01010000102',
            ],
            [
                'key' => 'prof_plant',
                'role' => 'professor',
                'name' => 'Dr. Mona Hassan',
                'user_name' => '1406-10-003',
                'email' => 'mona.hassan@igsr.edu',
                'acadimic_email' => 'mona.hassan@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'plant',
                'program_key' => 'pls_bsc',
                'national_id' => '2990101000103',
                'phone_number' => '01010000103',
            ],
            [
                'key' => 'ta_it',
                'role' => 'teachingStaff',
                'name' => 'Eng. Omar Sameh',
                'user_name' => '1406-20-001',
                'email' => 'omar.sameh@igsr.edu',
                'acadimic_email' => 'omar.sameh@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'it',
                'program_key' => 'it_bsc',
                'national_id' => '2990101000201',
                'phone_number' => '01010000201',
            ],
            [
                'key' => 'ta_cs',
                'role' => 'teachingStaff',
                'name' => 'Eng. Rana Khaled',
                'user_name' => '1406-20-002',
                'email' => 'rana.khaled@igsr.edu',
                'acadimic_email' => 'rana.khaled@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'cs',
                'program_key' => 'cs_bsc',
                'national_id' => '2990101000202',
                'phone_number' => '01010000202',
            ],
            [
                'key' => 'staff_registrar',
                'role' => 'staff',
                'name' => 'Registrar Officer',
                'user_name' => '1406-30-001',
                'email' => 'registrar@igsr.edu',
                'acadimic_email' => 'registrar@igsr.edu',
                'status' => 'active',
                'department_key' => 'business',
                'program_key' => 'mba_mas',
                'national_id' => '2990101000301',
                'phone_number' => '01010000301',
            ],
            [
                'key' => 'staff_finance',
                'role' => 'staff',
                'name' => 'Finance Officer',
                'user_name' => '1406-30-002',
                'email' => 'finance@igsr.edu',
                'acadimic_email' => 'finance@igsr.edu',
                'status' => 'active',
                'department_key' => 'business',
                'program_key' => 'mba_mas',
                'national_id' => '2990101000302',
                'phone_number' => '01010000302',
            ],
            [
                'key' => 'student_it_01',
                'role' => 'student',
                'name' => 'Youssef Ali',
                'user_name' => '1406-40-001',
                'email' => 'youssef.ali@student.igsr.edu',
                'acadimic_email' => 'youssef.ali@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'it',
                'program_key' => 'it_bsc',
                'national_id' => '2990101000401',
                'phone_number' => '01010000401',
            ],
            [
                'key' => 'student_it_02',
                'role' => 'student',
                'name' => 'Sara Emad',
                'user_name' => '1406-40-002',
                'email' => 'sara.emad@student.igsr.edu',
                'acadimic_email' => 'sara.emad@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'it',
                'program_key' => 'it_bsc',
                'national_id' => '2990101000402',
                'phone_number' => '01010000402',
            ],
            [
                'key' => 'student_cs_01',
                'role' => 'student',
                'name' => 'Kareem Tarek',
                'user_name' => '1406-40-003',
                'email' => 'kareem.tarek@student.igsr.edu',
                'acadimic_email' => 'kareem.tarek@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'cs',
                'program_key' => 'cs_bsc',
                'national_id' => '2990101000403',
                'phone_number' => '01010000403',
            ],
            [
                'key' => 'student_cs_02',
                'role' => 'student',
                'name' => 'Mariam Atef',
                'user_name' => '1406-40-004',
                'email' => 'mariam.atef@student.igsr.edu',
                'acadimic_email' => 'mariam.atef@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'cs',
                'program_key' => 'cs_bsc',
                'national_id' => '2990101000404',
                'phone_number' => '01010000404',
            ],
            [
                'key' => 'student_plant_01',
                'role' => 'student',
                'name' => 'Hassan Mostafa',
                'user_name' => '1406-40-005',
                'email' => 'hassan.mostafa@student.igsr.edu',
                'acadimic_email' => 'hassan.mostafa@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'plant',
                'program_key' => 'pls_bsc',
                'national_id' => '2990101000405',
                'phone_number' => '01010000405',
            ],
            [
                'key' => 'student_plant_02',
                'role' => 'student',
                'name' => 'Nouran Fathy',
                'user_name' => '1406-40-006',
                'email' => 'nouran.fathy@student.igsr.edu',
                'acadimic_email' => 'nouran.fathy@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'plant',
                'program_key' => 'btec_bsc',
                'national_id' => '2990101000406',
                'phone_number' => '01010000406',
            ],
            [
                'key' => 'student_biz_01',
                'role' => 'student',
                'name' => 'Mahmoud Hany',
                'user_name' => '1406-40-007',
                'email' => 'mahmoud.hany@student.igsr.edu',
                'acadimic_email' => 'mahmoud.hany@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'business',
                'program_key' => 'mba_mas',
                'national_id' => '2990101000407',
                'phone_number' => '01010000407',
            ],
            [
                'key' => 'student_ds_01',
                'role' => 'student',
                'name' => 'Laila Samir',
                'user_name' => '1406-40-008',
                'email' => 'laila.samir@student.igsr.edu',
                'acadimic_email' => 'laila.samir@acad.igsr.edu',
                'status' => 'active',
                'department_key' => 'math',
                'program_key' => 'ds_msc',
                'national_id' => '2990101000408',
                'phone_number' => '01010000408',
            ],
        ];

        foreach ($users as $data) {
            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'user_name' => $data['user_name'],
                    'acadimic_email' => $data['acadimic_email'],
                    'status' => $data['status'],
                    'password' => $defaultPassword,
                    'program_id' => $this->requireId($this->programIds, $data['program_key'], 'program'),
                    'department_id' => $this->requireId($this->departmentIds, $data['department_key'], 'department'),
                    'national_id' => $data['national_id'],
                    'phone_number' => $data['phone_number'],
                    'email_verified_at' => now(),
                ]
            );

            $role = Role::query()->where('name', $data['role'])->first();
            if ($role) {
                $user->syncRoles([$role->name]);
            }

            $this->userIds[$data['key']] = (int) $user->id;
        }
    }

    private function seedCourseOfferings(): void
    {
        $offerings = [
            ['key' => 'IT101_FALL25', 'course_code' => 'IT101', 'semester_key' => 'fall_2025', 'capacity' => 80, 'status' => 'closed'],
            ['key' => 'PLS101_FALL25', 'course_code' => 'PLS101', 'semester_key' => 'fall_2025', 'capacity' => 70, 'status' => 'closed'],
            ['key' => 'IT101_SPR26', 'course_code' => 'IT101', 'semester_key' => 'spring_2026', 'capacity' => 80, 'status' => 'open'],
            ['key' => 'IT201_SPR26', 'course_code' => 'IT201', 'semester_key' => 'spring_2026', 'capacity' => 60, 'status' => 'open'],
            ['key' => 'CS102_SPR26', 'course_code' => 'CS102', 'semester_key' => 'spring_2026', 'capacity' => 70, 'status' => 'open'],
            ['key' => 'CS210_SPR26', 'course_code' => 'CS210', 'semester_key' => 'spring_2026', 'capacity' => 60, 'status' => 'open'],
            ['key' => 'PLS101_SPR26', 'course_code' => 'PLS101', 'semester_key' => 'spring_2026', 'capacity' => 75, 'status' => 'open'],
            ['key' => 'PLS220_SPR26', 'course_code' => 'PLS220', 'semester_key' => 'spring_2026', 'capacity' => 55, 'status' => 'open'],
            ['key' => 'BTEC210_SPR26', 'course_code' => 'BTEC210', 'semester_key' => 'spring_2026', 'capacity' => 45, 'status' => 'open'],
            ['key' => 'MBA510_SPR26', 'course_code' => 'MBA510', 'semester_key' => 'spring_2026', 'capacity' => 35, 'status' => 'open'],
            ['key' => 'DS530_SPR26', 'course_code' => 'DS530', 'semester_key' => 'spring_2026', 'capacity' => 30, 'status' => 'open'],
        ];

        foreach ($offerings as $data) {
            $offering = CourseOffering::query()->updateOrCreate(
                [
                    'course_id' => $this->requireId($this->courseIds, $data['course_code'], 'course'),
                    'semester_id' => $this->requireId($this->semesterIds, $data['semester_key'], 'semester'),
                ],
                [
                    'capacity' => $data['capacity'],
                    'enrolled_count' => 0,
                    'status' => $data['status'],
                ]
            );

            $this->offeringIds[$data['key']] = (int) $offering->id;
        }
    }

    private function seedCourseOfferingProfessors(): void
    {
        $pivot = [
            ['offering_key' => 'IT101_SPR26', 'professor_key' => 'prof_it', 'role' => 'lead'],
            ['offering_key' => 'IT101_SPR26', 'professor_key' => 'ta_it', 'role' => 'assistant'],
            ['offering_key' => 'IT201_SPR26', 'professor_key' => 'prof_it', 'role' => 'lead'],
            ['offering_key' => 'IT201_SPR26', 'professor_key' => 'ta_it', 'role' => 'assistant'],
            ['offering_key' => 'CS102_SPR26', 'professor_key' => 'prof_cs', 'role' => 'lead'],
            ['offering_key' => 'CS102_SPR26', 'professor_key' => 'ta_cs', 'role' => 'assistant'],
            ['offering_key' => 'CS210_SPR26', 'professor_key' => 'prof_cs', 'role' => 'lead'],
            ['offering_key' => 'PLS101_SPR26', 'professor_key' => 'prof_plant', 'role' => 'lead'],
            ['offering_key' => 'PLS220_SPR26', 'professor_key' => 'prof_plant', 'role' => 'lead'],
            ['offering_key' => 'BTEC210_SPR26', 'professor_key' => 'prof_plant', 'role' => 'lead'],
            ['offering_key' => 'MBA510_SPR26', 'professor_key' => 'admin_ops', 'role' => 'coordinator'],
            ['offering_key' => 'DS530_SPR26', 'professor_key' => 'prof_cs', 'role' => 'coordinator'],
        ];

        $now = now();
        foreach ($pivot as $data) {
            DB::table('course_offering_professors')->updateOrInsert(
                [
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                    'professor_id' => $this->requireId($this->userIds, $data['professor_key'], 'user'),
                ],
                [
                    'role' => $data['role'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedEnrollments(): void
    {
        $enrollments = [
            ['key' => 'enr_it01_it101', 'user_key' => 'student_it_01', 'offering_key' => 'IT101_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-02 10:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_it02_it101', 'user_key' => 'student_it_02', 'offering_key' => 'IT101_SPR26', 'status' => 'withdrawn', 'enrolled_at' => '2026-02-02 10:30:00', 'withdrawn_at' => '2026-02-15 10:00:00'],
            ['key' => 'enr_it01_it201', 'user_key' => 'student_it_01', 'offering_key' => 'IT201_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-03 09:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_it02_it201', 'user_key' => 'student_it_02', 'offering_key' => 'IT201_SPR26', 'status' => 'passed', 'enrolled_at' => '2026-02-03 09:20:00', 'withdrawn_at' => null],
            ['key' => 'enr_cs01_cs102', 'user_key' => 'student_cs_01', 'offering_key' => 'CS102_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-03 11:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_cs02_cs102', 'user_key' => 'student_cs_02', 'offering_key' => 'CS102_SPR26', 'status' => 'failed', 'enrolled_at' => '2026-02-03 11:20:00', 'withdrawn_at' => null],
            ['key' => 'enr_cs01_cs210', 'user_key' => 'student_cs_01', 'offering_key' => 'CS210_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-04 09:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_cs02_cs210', 'user_key' => 'student_cs_02', 'offering_key' => 'CS210_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-04 09:30:00', 'withdrawn_at' => null],
            ['key' => 'enr_pl01_pls101', 'user_key' => 'student_plant_01', 'offering_key' => 'PLS101_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-04 12:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_pl02_pls101', 'user_key' => 'student_plant_02', 'offering_key' => 'PLS101_SPR26', 'status' => 'passed', 'enrolled_at' => '2026-02-04 12:30:00', 'withdrawn_at' => null],
            ['key' => 'enr_pl01_pls220', 'user_key' => 'student_plant_01', 'offering_key' => 'PLS220_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-05 10:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_pl02_pls220', 'user_key' => 'student_plant_02', 'offering_key' => 'PLS220_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-05 10:30:00', 'withdrawn_at' => null],
            ['key' => 'enr_pl02_btec210', 'user_key' => 'student_plant_02', 'offering_key' => 'BTEC210_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-05 14:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_mba01_mba510', 'user_key' => 'student_biz_01', 'offering_key' => 'MBA510_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-06 09:00:00', 'withdrawn_at' => null],
            ['key' => 'enr_ds01_ds530', 'user_key' => 'student_ds_01', 'offering_key' => 'DS530_SPR26', 'status' => 'enrolled', 'enrolled_at' => '2026-02-06 10:00:00', 'withdrawn_at' => null],
        ];

        foreach ($enrollments as $data) {
            $enrollment = Enrollment::query()->updateOrCreate(
                [
                    'user_id' => $this->requireId($this->userIds, $data['user_key'], 'user'),
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                ],
                [
                    'status' => $data['status'],
                    'enrolled_at' => Carbon::parse($data['enrolled_at']),
                    'withdrawn_at' => $data['withdrawn_at'] ? Carbon::parse($data['withdrawn_at']) : null,
                ]
            );

            $this->enrollmentIds[$data['key']] = (int) $enrollment->id;
        }

        foreach ($this->offeringIds as $offeringId) {
            $count = Enrollment::query()
                ->where('course_offering_id', $offeringId)
                ->whereIn('status', ['enrolled', 'passed', 'failed'])
                ->count();

            CourseOffering::query()->whereKey($offeringId)->update(['enrolled_count' => $count]);
        }
    }

    private function seedGrades(): void
    {
        $gradeRows = [
            ['enrollment_key' => 'enr_it01_it101', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_it01_it201', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_it02_it201', 'numeric' => 89.50, 'remarks' => 'Excellent performance'],
            ['enrollment_key' => 'enr_cs01_cs102', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_cs02_cs102', 'numeric' => 47.00, 'remarks' => 'Needs remedial work'],
            ['enrollment_key' => 'enr_cs01_cs210', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_cs02_cs210', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_pl01_pls101', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_pl02_pls101', 'numeric' => 92.00, 'remarks' => 'Top practical work'],
            ['enrollment_key' => 'enr_pl01_pls220', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_pl02_pls220', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_pl02_btec210', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_mba01_mba510', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
            ['enrollment_key' => 'enr_ds01_ds530', 'numeric' => null, 'remarks' => 'Ongoing coursework'],
        ];

        foreach ($gradeRows as $row) {
            $numeric = $row['numeric'];
            $status = 'in_progress';
            $letter = null;

            if (is_float($numeric)) {
                $letter = Grade::numericToLetter($numeric);
                $status = $numeric >= 50 ? 'completed' : 'failed';
            }

            Grade::query()->updateOrCreate(
                ['enrollment_id' => $this->requireId($this->enrollmentIds, $row['enrollment_key'], 'enrollment')],
                [
                    'grade' => $numeric,
                    'letter_grade' => $letter,
                    'remarks' => $row['remarks'],
                    'status' => $status,
                ]
            );
        }
    }

    private function seedLessons(): void
    {
        $lessons = [
            ['offering_key' => 'IT101_SPR26', 'title' => 'IT Infrastructure Basics', 'description' => 'Core concepts of enterprise hardware and software.', 'type' => 'article', 'file_url' => null, 'video_url' => null, 'order_index' => 1],
            ['offering_key' => 'IT101_SPR26', 'title' => 'Network Topologies', 'description' => 'LAN/WAN topologies and deployment examples.', 'type' => 'video', 'file_url' => null, 'video_url' => 'https://meet.igsr.edu/videos/it101-network-topologies', 'order_index' => 2],
            ['offering_key' => 'IT201_SPR26', 'title' => 'Normalization Workshop', 'description' => 'Hands-on normalization with SQL exercises.', 'type' => 'pdf', 'file_url' => 'https://cdn.igsr.edu/materials/it201-normalization.pdf', 'video_url' => null, 'order_index' => 1],
            ['offering_key' => 'CS210_SPR26', 'title' => 'Linked Lists and Trees', 'description' => 'Visual explanation of linked lists and trees.', 'type' => 'video', 'file_url' => null, 'video_url' => 'https://meet.igsr.edu/videos/cs210-linked-lists-trees', 'order_index' => 1],
            ['offering_key' => 'PLS220_SPR26', 'title' => 'Photosynthesis Lab Prep', 'description' => 'Pre-lab reading and tools checklist.', 'type' => 'pdf', 'file_url' => 'https://cdn.igsr.edu/materials/pls220-photosynthesis-lab.pdf', 'video_url' => null, 'order_index' => 1],
            ['offering_key' => 'DS530_SPR26', 'title' => 'Model Evaluation Metrics', 'description' => 'Precision, recall, ROC-AUC and practical tradeoffs.', 'type' => 'article', 'file_url' => null, 'video_url' => null, 'order_index' => 1],
        ];

        foreach ($lessons as $data) {
            CourseLesson::query()->updateOrCreate(
                [
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                    'title' => $data['title'],
                ],
                [
                    'description' => $data['description'],
                    'type' => $data['type'],
                    'file_url' => $data['file_url'],
                    'video_url' => $data['video_url'],
                    'order_index' => $data['order_index'],
                ]
            );
        }
    }

    private function seedAssignments(): void
    {
        $assignments = [
            ['key' => 'asg_it201_sql', 'offering_key' => 'IT201_SPR26', 'title' => 'SQL Transactions Lab', 'description' => 'Design tables and implement ACID transaction cases.', 'due_date' => '2026-03-20 23:59:00', 'max_score' => 100],
            ['key' => 'asg_cs210_ds', 'offering_key' => 'CS210_SPR26', 'title' => 'Binary Tree Implementation', 'description' => 'Implement insertion, traversal, and search operations.', 'due_date' => '2026-03-24 23:59:00', 'max_score' => 100],
            ['key' => 'asg_pls220_lab', 'offering_key' => 'PLS220_SPR26', 'title' => 'Plant Stress Response Report', 'description' => 'Submit analysis report based on controlled lab experiment.', 'due_date' => '2026-03-28 23:59:00', 'max_score' => 100],
            ['key' => 'asg_ds530_model', 'offering_key' => 'DS530_SPR26', 'title' => 'Regression Model Benchmark', 'description' => 'Compare regression models and justify metric choices.', 'due_date' => '2026-03-29 23:59:00', 'max_score' => 100],
        ];

        foreach ($assignments as $data) {
            $assignment = Assignment::query()->updateOrCreate(
                [
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                    'title' => $data['title'],
                ],
                [
                    'description' => $data['description'],
                    'due_date' => Carbon::parse($data['due_date']),
                    'max_score' => $data['max_score'],
                ]
            );

            $this->assignmentIds[$data['key']] = (int) $assignment->id;
        }
    }

    private function seedAssignmentSubmissions(): void
    {
        $submissions = [
            ['assignment_key' => 'asg_it201_sql', 'student_key' => 'student_it_01', 'file_url' => 'https://cdn.igsr.edu/submissions/it201/youssef.sql.zip', 'answer_text' => null, 'score' => 88],
            ['assignment_key' => 'asg_it201_sql', 'student_key' => 'student_it_02', 'file_url' => 'https://cdn.igsr.edu/submissions/it201/sara.sql.zip', 'answer_text' => null, 'score' => 91],
            ['assignment_key' => 'asg_cs210_ds', 'student_key' => 'student_cs_01', 'file_url' => null, 'answer_text' => 'Implemented AVL and basic BST traversal set.', 'score' => 85],
            ['assignment_key' => 'asg_cs210_ds', 'student_key' => 'student_cs_02', 'file_url' => null, 'answer_text' => 'Implemented BST with iterative traversal.', 'score' => 74],
            ['assignment_key' => 'asg_pls220_lab', 'student_key' => 'student_plant_01', 'file_url' => 'https://cdn.igsr.edu/submissions/pls220/hassan-lab-report.pdf', 'answer_text' => null, 'score' => 90],
            ['assignment_key' => 'asg_pls220_lab', 'student_key' => 'student_plant_02', 'file_url' => 'https://cdn.igsr.edu/submissions/pls220/nouran-lab-report.pdf', 'answer_text' => null, 'score' => 95],
            ['assignment_key' => 'asg_ds530_model', 'student_key' => 'student_ds_01', 'file_url' => null, 'answer_text' => 'Compared ridge and random forest with cross-validation.', 'score' => 92],
        ];

        foreach ($submissions as $data) {
            AssignmentSubmission::query()->updateOrCreate(
                [
                    'assignment_id' => $this->requireId($this->assignmentIds, $data['assignment_key'], 'assignment'),
                    'user_id' => $this->requireId($this->userIds, $data['student_key'], 'user'),
                ],
                [
                    'file_url' => $data['file_url'],
                    'answer_text' => $data['answer_text'],
                    'score' => $data['score'],
                ]
            );
        }
    }

    private function seedExams(): void
    {
        $exams = [
            ['key' => 'exam_it201_mid', 'offering_key' => 'IT201_SPR26', 'title' => 'IT201 Midterm', 'start_time' => '2026-03-30 10:00:00', 'end_time' => '2026-03-30 11:30:00', 'duration' => 90],
            ['key' => 'exam_cs210_mid', 'offering_key' => 'CS210_SPR26', 'title' => 'CS210 Midterm', 'start_time' => '2026-03-31 11:00:00', 'end_time' => '2026-03-31 12:30:00', 'duration' => 90],
            ['key' => 'exam_pls220_quiz', 'offering_key' => 'PLS220_SPR26', 'title' => 'PLS220 Quiz 1', 'start_time' => '2026-04-02 09:30:00', 'end_time' => '2026-04-02 10:15:00', 'duration' => 45],
        ];

        foreach ($exams as $data) {
            $exam = Exam::query()->updateOrCreate(
                [
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                    'title' => $data['title'],
                ],
                [
                    'start_time' => Carbon::parse($data['start_time']),
                    'end_time' => Carbon::parse($data['end_time']),
                    'duration' => $data['duration'],
                ]
            );

            $this->examIds[$data['key']] = (int) $exam->id;
        }
    }

    private function seedExamQuestions(): void
    {
        $questions = [
            [
                'key' => 'exam_it201_mid_q1',
                'exam_key' => 'exam_it201_mid',
                'question_text' => 'Which SQL command starts a transaction block?',
                'type' => 'mcq',
                'options' => ['BEGIN', 'START', 'OPEN', 'INIT'],
                'correct_answer' => 'BEGIN',
                'marks' => 2,
            ],
            [
                'key' => 'exam_it201_mid_q2',
                'exam_key' => 'exam_it201_mid',
                'question_text' => 'A deadlock can be resolved by rollback of one transaction.',
                'type' => 'true_false',
                'options' => ['true', 'false'],
                'correct_answer' => 'true',
                'marks' => 2,
            ],
            [
                'key' => 'exam_it201_mid_q3',
                'exam_key' => 'exam_it201_mid',
                'question_text' => 'Explain isolation levels and their impact on concurrency.',
                'type' => 'essay',
                'options' => null,
                'correct_answer' => null,
                'marks' => 6,
            ],
            [
                'key' => 'exam_cs210_mid_q1',
                'exam_key' => 'exam_cs210_mid',
                'question_text' => 'What is the average-case time complexity of binary search?',
                'type' => 'mcq',
                'options' => ['O(n)', 'O(log n)', 'O(n log n)', 'O(1)'],
                'correct_answer' => 'O(log n)',
                'marks' => 2,
            ],
            [
                'key' => 'exam_cs210_mid_q2',
                'exam_key' => 'exam_cs210_mid',
                'question_text' => 'Stacks follow FIFO order.',
                'type' => 'true_false',
                'options' => ['true', 'false'],
                'correct_answer' => 'false',
                'marks' => 2,
            ],
            [
                'key' => 'exam_cs210_mid_q3',
                'exam_key' => 'exam_cs210_mid',
                'question_text' => 'Describe differences between arrays and linked lists.',
                'type' => 'essay',
                'options' => null,
                'correct_answer' => null,
                'marks' => 6,
            ],
            [
                'key' => 'exam_pls220_quiz_q1',
                'exam_key' => 'exam_pls220_quiz',
                'question_text' => 'Which pigment absorbs light most effectively in photosynthesis?',
                'type' => 'mcq',
                'options' => ['Carotene', 'Chlorophyll a', 'Xanthophyll', 'Anthocyanin'],
                'correct_answer' => 'Chlorophyll a',
                'marks' => 2,
            ],
            [
                'key' => 'exam_pls220_quiz_q2',
                'exam_key' => 'exam_pls220_quiz',
                'question_text' => 'Stomata opening is influenced by guard cell turgor pressure.',
                'type' => 'true_false',
                'options' => ['true', 'false'],
                'correct_answer' => 'true',
                'marks' => 2,
            ],
            [
                'key' => 'exam_pls220_quiz_q3',
                'exam_key' => 'exam_pls220_quiz',
                'question_text' => 'List two plant adaptations to drought conditions.',
                'type' => 'essay',
                'options' => null,
                'correct_answer' => null,
                'marks' => 6,
            ],
        ];

        foreach ($questions as $data) {
            $question = ExamQuestion::query()->updateOrCreate(
                [
                    'exam_id' => $this->requireId($this->examIds, $data['exam_key'], 'exam'),
                    'question_text' => $data['question_text'],
                ],
                [
                    'type' => $data['type'],
                    'options' => $data['options'],
                    'correct_answer' => $data['correct_answer'],
                    'marks' => $data['marks'],
                ]
            );

            $this->examQuestionIds[$data['key']] = (int) $question->id;
        }
    }

    private function seedExamSubmissions(): void
    {
        $submissions = [
            ['exam_key' => 'exam_it201_mid', 'student_key' => 'student_it_01', 'score' => 84],
            ['exam_key' => 'exam_it201_mid', 'student_key' => 'student_it_02', 'score' => 90],
            ['exam_key' => 'exam_cs210_mid', 'student_key' => 'student_cs_01', 'score' => 79],
            ['exam_key' => 'exam_cs210_mid', 'student_key' => 'student_cs_02', 'score' => 62],
            ['exam_key' => 'exam_pls220_quiz', 'student_key' => 'student_plant_01', 'score' => 87],
            ['exam_key' => 'exam_pls220_quiz', 'student_key' => 'student_plant_02', 'score' => 93],
        ];

        foreach ($submissions as $data) {
            ExamSubmission::query()->updateOrCreate(
                [
                    'exam_id' => $this->requireId($this->examIds, $data['exam_key'], 'exam'),
                    'user_id' => $this->requireId($this->userIds, $data['student_key'], 'user'),
                ],
                [
                    'score' => $data['score'],
                ]
            );
        }
    }

    private function seedExamAnswers(): void
    {
        $answers = [
            ['question_key' => 'exam_it201_mid_q1', 'student_key' => 'student_it_01', 'answer_text' => 'BEGIN', 'is_correct' => true],
            ['question_key' => 'exam_it201_mid_q2', 'student_key' => 'student_it_01', 'answer_text' => 'true', 'is_correct' => true],
            ['question_key' => 'exam_it201_mid_q3', 'student_key' => 'student_it_01', 'answer_text' => 'Serializable prevents phantom reads but reduces concurrency.', 'is_correct' => null],
            ['question_key' => 'exam_it201_mid_q1', 'student_key' => 'student_it_02', 'answer_text' => 'BEGIN', 'is_correct' => true],
            ['question_key' => 'exam_it201_mid_q2', 'student_key' => 'student_it_02', 'answer_text' => 'true', 'is_correct' => true],
            ['question_key' => 'exam_it201_mid_q3', 'student_key' => 'student_it_02', 'answer_text' => 'Isolation controls visibility of uncommitted data and lock conflicts.', 'is_correct' => null],
            ['question_key' => 'exam_cs210_mid_q1', 'student_key' => 'student_cs_01', 'answer_text' => 'O(log n)', 'is_correct' => true],
            ['question_key' => 'exam_cs210_mid_q2', 'student_key' => 'student_cs_01', 'answer_text' => 'false', 'is_correct' => true],
            ['question_key' => 'exam_cs210_mid_q3', 'student_key' => 'student_cs_01', 'answer_text' => 'Arrays are contiguous; linked lists trade memory locality for flexible insertion.', 'is_correct' => null],
            ['question_key' => 'exam_cs210_mid_q1', 'student_key' => 'student_cs_02', 'answer_text' => 'O(n)', 'is_correct' => false],
            ['question_key' => 'exam_cs210_mid_q2', 'student_key' => 'student_cs_02', 'answer_text' => 'false', 'is_correct' => true],
            ['question_key' => 'exam_cs210_mid_q3', 'student_key' => 'student_cs_02', 'answer_text' => 'Linked lists are dynamic while arrays are fixed-size.', 'is_correct' => null],
            ['question_key' => 'exam_pls220_quiz_q1', 'student_key' => 'student_plant_01', 'answer_text' => 'Chlorophyll a', 'is_correct' => true],
            ['question_key' => 'exam_pls220_quiz_q2', 'student_key' => 'student_plant_01', 'answer_text' => 'true', 'is_correct' => true],
            ['question_key' => 'exam_pls220_quiz_q3', 'student_key' => 'student_plant_01', 'answer_text' => 'Deep roots and reduced leaf area.', 'is_correct' => null],
            ['question_key' => 'exam_pls220_quiz_q1', 'student_key' => 'student_plant_02', 'answer_text' => 'Chlorophyll a', 'is_correct' => true],
            ['question_key' => 'exam_pls220_quiz_q2', 'student_key' => 'student_plant_02', 'answer_text' => 'true', 'is_correct' => true],
            ['question_key' => 'exam_pls220_quiz_q3', 'student_key' => 'student_plant_02', 'answer_text' => 'Waxy cuticle and CAM metabolism.', 'is_correct' => null],
        ];

        $now = now();
        foreach ($answers as $data) {
            DB::table('exam_answers')->updateOrInsert(
                [
                    'exam_question_id' => $this->requireId($this->examQuestionIds, $data['question_key'], 'exam_question'),
                    'user_id' => $this->requireId($this->userIds, $data['student_key'], 'user'),
                ],
                [
                    'answer_text' => $data['answer_text'],
                    'is_correct' => $data['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedLiveClasses(): void
    {
        $classes = [
            ['offering_key' => 'IT201_SPR26', 'professor_key' => 'prof_it', 'title' => 'IT201 Live SQL Session', 'meeting_link' => 'https://meet.igsr.edu/it201-week6', 'start_time' => '2026-03-18 10:00:00', 'end_time' => '2026-03-18 11:30:00'],
            ['offering_key' => 'CS210_SPR26', 'professor_key' => 'prof_cs', 'title' => 'CS210 Recitation', 'meeting_link' => 'https://meet.igsr.edu/cs210-week5', 'start_time' => '2026-03-19 12:00:00', 'end_time' => '2026-03-19 13:00:00'],
            ['offering_key' => 'PLS220_SPR26', 'professor_key' => 'prof_plant', 'title' => 'PLS220 Lab Orientation', 'meeting_link' => 'https://meet.igsr.edu/pls220-week4', 'start_time' => '2026-03-20 09:00:00', 'end_time' => '2026-03-20 10:00:00'],
        ];

        $now = now();
        foreach ($classes as $data) {
            DB::table('live_classes')->updateOrInsert(
                [
                    'course_offering_id' => $this->requireId($this->offeringIds, $data['offering_key'], 'course_offering'),
                    'title' => $data['title'],
                ],
                [
                    'professor_id' => $this->requireId($this->userIds, $data['professor_key'], 'user'),
                    'meeting_link' => $data['meeting_link'],
                    'start_time' => Carbon::parse($data['start_time']),
                    'end_time' => Carbon::parse($data['end_time']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedBadges(): void
    {
        $badges = [
            ['key' => 'badge_honor', 'name' => 'Honor Student', 'icon' => 'star', 'description' => 'Awarded for excellent academic results.'],
            ['key' => 'badge_attendance', 'name' => 'Perfect Attendance', 'icon' => 'calendar-check', 'description' => 'Awarded for attending all sessions in the semester.'],
            ['key' => 'badge_lab', 'name' => 'Lab Excellence', 'icon' => 'flask', 'description' => 'Awarded for top practical lab performance.'],
        ];

        $now = now();
        foreach ($badges as $data) {
            DB::table('badges')->updateOrInsert(
                ['name' => $data['name']],
                [
                    'icon' => $data['icon'],
                    'description' => $data['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $badgeId = DB::table('badges')->where('name', $data['name'])->value('id');
            if ($badgeId) {
                $this->badgeIds[$data['key']] = (int) $badgeId;
            }
        }
    }

    private function seedUserBadges(): void
    {
        $rows = [
            ['user_key' => 'student_plant_02', 'badge_key' => 'badge_honor'],
            ['user_key' => 'student_it_02', 'badge_key' => 'badge_attendance'],
            ['user_key' => 'student_plant_01', 'badge_key' => 'badge_lab'],
        ];

        $now = now();
        foreach ($rows as $data) {
            DB::table('user_badges')->updateOrInsert(
                [
                    'user_id' => $this->requireId($this->userIds, $data['user_key'], 'user'),
                    'badge_id' => $this->requireId($this->badgeIds, $data['badge_key'], 'badge'),
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedCertificates(): void
    {
        $certificates = [
            ['user_key' => 'student_it_02', 'course_code' => 'IT201', 'certificate_url' => 'https://cdn.igsr.edu/certificates/IT201-SARA-2026.pdf', 'issued_at' => '2026-02-28'],
            ['user_key' => 'student_plant_02', 'course_code' => 'PLS101', 'certificate_url' => 'https://cdn.igsr.edu/certificates/PLS101-NOURAN-2026.pdf', 'issued_at' => '2026-02-28'],
        ];

        $now = now();
        foreach ($certificates as $data) {
            DB::table('certificates')->updateOrInsert(
                [
                    'user_id' => $this->requireId($this->userIds, $data['user_key'], 'user'),
                    'course_id' => $this->requireId($this->courseIds, $data['course_code'], 'course'),
                ],
                [
                    'certificate_url' => $data['certificate_url'],
                    'issued_at' => $data['issued_at'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedMessages(): void
    {
        $messages = [
            ['sender_key' => 'staff_registrar', 'receiver_key' => 'student_it_01', 'content' => 'Your semester registration is complete.', 'is_read' => true],
            ['sender_key' => 'prof_it', 'receiver_key' => 'student_it_01', 'content' => 'Please submit the SQL assignment before deadline.', 'is_read' => false],
            ['sender_key' => 'prof_cs', 'receiver_key' => 'student_cs_02', 'content' => 'Attend extra support session this week.', 'is_read' => false],
            ['sender_key' => 'prof_plant', 'receiver_key' => 'student_plant_01', 'content' => 'Lab report format updated in course materials.', 'is_read' => true],
            ['sender_key' => 'admin_ops', 'receiver_key' => 'staff_finance', 'content' => 'Please review tuition reconciliation report.', 'is_read' => false],
        ];

        $now = now();
        foreach ($messages as $data) {
            DB::table('messages')->updateOrInsert(
                [
                    'sender_id' => $this->requireId($this->userIds, $data['sender_key'], 'user'),
                    'receiver_id' => $this->requireId($this->userIds, $data['receiver_key'], 'user'),
                    'content' => $data['content'],
                ],
                [
                    'is_read' => $data['is_read'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    private function seedNotifications(): void
    {
        $notifications = [
            [
                'user_key' => 'student_it_01',
                'type' => 'App\\Notifications\\AssignmentDueSoon',
                'data' => [
                    'title' => 'Assignment Deadline',
                    'message' => 'SQL Transactions Lab is due on March 20, 2026.',
                    'route' => '/assignments',
                ],
                'read_at' => null,
            ],
            [
                'user_key' => 'student_cs_02',
                'type' => 'App\\Notifications\\AcademicAlert',
                'data' => [
                    'title' => 'Academic Alert',
                    'message' => 'You failed CS102 Midterm. Please contact your advisor.',
                    'route' => '/grading',
                ],
                'read_at' => null,
            ],
            [
                'user_key' => 'prof_it',
                'type' => 'App\\Notifications\\CourseEnrollmentUpdated',
                'data' => [
                    'title' => 'Enrollment Updated',
                    'message' => 'Enrollment count changed for IT201 Spring 2026.',
                    'route' => '/course-offerings',
                ],
                'read_at' => now(),
            ],
            [
                'user_key' => 'staff_registrar',
                'type' => 'App\\Notifications\\SystemReminder',
                'data' => [
                    'title' => 'Registration Reminder',
                    'message' => 'New add/drop window opens next Monday.',
                    'route' => '/enrollment',
                ],
                'read_at' => null,
            ],
        ];

        $now = now();
        foreach ($notifications as $data) {
            $notifiableId = $this->requireId($this->userIds, $data['user_key'], 'user');
            $encodedData = json_encode($data['data'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $exists = DB::table('notifications')
                ->where('type', $data['type'])
                ->where('notifiable_type', User::class)
                ->where('notifiable_id', $notifiableId)
                ->where('data', $encodedData)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('notifications')->insert([
                'id' => (string) Str::uuid(),
                'type' => $data['type'],
                'notifiable_type' => User::class,
                'notifiable_id' => $notifiableId,
                'data' => $encodedData,
                'read_at' => $data['read_at'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * @param  array<string, int>  $map
     */
    private function requireId(array $map, string $key, string $type): int
    {
        if (! array_key_exists($key, $map)) {
            throw new \RuntimeException("Missing {$type} ID for key [{$key}] in university seeder.");
        }

        return $map[$key];
    }
}
