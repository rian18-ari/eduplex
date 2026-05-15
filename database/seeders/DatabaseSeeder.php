<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\Assignment;
use App\Models\Staff;
use App\Models\SchoolParent;
use App\Models\Exam;
use App\Models\Grade;
use App\Models\Material;
use App\Models\Submission;
use App\Models\Attendance;
use App\Models\TuitionFee;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Salary;
use App\Models\DormRoom;
use App\Models\DormResident;
use App\Models\Message;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Academic Years
        $academicYears = AcademicYear::factory(5)->create();
        $activeYear = $academicYears->first();
        $activeYear->update(['is_active' => true]);

        // 2. Default Admin User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3. Staff
        $staff = Staff::factory(100)->create()->each(function ($s) {
            User::factory()->create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => 'staff',
                'userable_id' => $s->id,
                'userable_type' => Staff::class,
            ]);
        });

        // 4. Teachers
        $teachers = Teacher::factory(100)->create()->each(function ($teacher) {
            User::factory()->create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => 'guru',
                'userable_id' => $teacher->id,
                'userable_type' => Teacher::class,
            ]);
        });

        // 5. Classes
        $classes = SchoolClass::factory(100)->create([
            'academic_year_id' => $activeYear->id,
            'teacher_id' => fn() => $teachers->random()->id,
        ]);

        // 6. Subjects
        $subjects = Subject::factory(100)->create();

        // 7. Students
        $students = Student::factory(100)->create()->each(function ($student) use ($classes) {
            $student->update(['class_id' => $classes->random()->id]);
            User::factory()->create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'userable_id' => $student->id,
                'userable_type' => Student::class,
            ]);
        });

        // 8. Parents
        $parents = SchoolParent::factory(100)->create()->each(function ($parent) use ($students) {
            $parent->students()->attach($students->random(rand(1, 2)));
            User::factory()->create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('password'),
                'role' => 'ortu',
                'userable_id' => $parent->id,
                'userable_type' => SchoolParent::class,
            ]);
        });

        // 9. Schedules
        for ($i = 0; $i < 100; $i++) {
            Schedule::factory()->create([
                'class_id' => $classes->random()->id,
                'subject_id' => $subjects->random()->id,
                'teacher_id' => $teachers->random()->id,
            ]);
        }
        $schedules = Schedule::all();

        // 10. Exams
        for ($i = 0; $i < 100; $i++) {
            Exam::factory()->create([
                'subject_id' => $subjects->random()->id,
                'teacher_id' => $teachers->random()->id,
            ]);
        }

        // 11. Grades
        for ($i = 0; $i < 100; $i++) {
            Grade::factory()->create([
                'student_id' => $students->random()->id,
                'subject_id' => $subjects->random()->id,
                'academic_year_id' => $activeYear->id,
            ]);
        }

        // 12. Materials
        for ($i = 0; $i < 100; $i++) {
            Material::factory()->create([
                'subject_id' => $subjects->random()->id,
                'teacher_id' => $teachers->random()->id,
            ]);
        }

        // 13. Assignments
        for ($i = 0; $i < 100; $i++) {
            Assignment::factory()->create([
                'subject_id' => $subjects->random()->id,
                'teacher_id' => $teachers->random()->id,
                'class_id' => $classes->random()->id,
            ]);
        }
        $assignments = Assignment::all();

        // 14. Submissions
        for ($i = 0; $i < 100; $i++) {
            try {
                Submission::factory()->create([
                    'assignment_id' => $assignments->random()->id,
                    'student_id' => $students->random()->id,
                ]);
            } catch (\Exception $e) {
                // Ignore unique constraint violations
            }
        }

        // 15. Attendance
        for ($i = 0; $i < 100; $i++) {
            try {
                Attendance::factory()->create([
                    'student_id' => $students->random()->id,
                    'schedule_id' => $schedules->random()->id,
                    'date' => now()->subDays(rand(0, 30)),
                ]);
            } catch (\Exception $e) {
                // Ignore unique constraint violations for random seeding
            }
        }

        // 16. Tuition Fees
        $tuitionFees = [];
        for ($i = 0; $i < 100; $i++) {
            $tuitionFees[] = TuitionFee::factory()->create([
                'academic_year_id' => $activeYear->id,
            ]);
        }
        $tuitionFees = collect($tuitionFees);

        // 17. Invoices
        for ($i = 0; $i < 100; $i++) {
            Invoice::factory()->create([
                'student_id' => $students->random()->id,
                'tuition_fee_id' => $tuitionFees->random()->id,
            ]);
        }
        $invoices = Invoice::all();

        // 18. Payments
        for ($i = 0; $i < 100; $i++) {
            Payment::factory()->create([
                'invoice_id' => $invoices->random()->id,
            ]);
        }

        // 19. Salaries
        foreach ($teachers->random(50) as $t) {
            Salary::factory()->create([
                'salaryable_id' => $t->id,
                'salaryable_type' => Teacher::class,
            ]);
        }
        foreach ($staff->random(50) as $s) {
            Salary::factory()->create([
                'salaryable_id' => $s->id,
                'salaryable_type' => Staff::class,
            ]);
        }

        // 20. Dorm Rooms
        $dormRooms = DormRoom::factory(100)->create();

        // 21. Dorm Residents
        for ($i = 0; $i < 100; $i++) {
            DormResident::factory()->create([
                'student_id' => $students->random()->id,
                'dorm_room_id' => $dormRooms->random()->id,
            ]);
        }

        // 22. Messages
        $users = User::all();
        for ($i = 0; $i < 100; $i++) {
            Message::factory()->create([
                'sender_id' => $users->random()->id,
                'receiver_id' => $users->random()->id,
            ]);
        }
        
        // Final test user for login convenience
        $testStudent = Student::factory()->create([
            'class_id' => $classes->first()->id,
        ]);
        User::factory()->create([
            'name' => 'Taylor',
            'email' => 'taylor@example.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'userable_id' => $testStudent->id,
            'userable_type' => Student::class,
        ]);
    }
}
