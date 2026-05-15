<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DashboardDummySeeder extends Seeder
{
    public function run(): void
    {
        $academicYearId = Str::uuid();
        DB::table('academic_years')->insert([
            'id' => $academicYearId,
            'name' => '2023/2024',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $teacherId1 = Str::uuid();
        DB::table('teachers')->insert([
            'id' => $teacherId1,
            'nip' => '198001012005011001',
            'specialization' => 'Science',
            'address' => 'Jl. Pendidikan No. 1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId1 = Str::uuid();
        DB::table('users')->insert([
            'id' => $userId1,
            'name' => 'Michael Andrew',
            'email' => 'michael@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guru',
            'userable_type' => 'App\Models\Teacher',
            'userable_id' => $teacherId1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $teacherId2 = Str::uuid();
        DB::table('teachers')->insert([
            'id' => $teacherId2,
            'nip' => '198202022006022002',
            'specialization' => 'Art',
            'address' => 'Jl. Seni No. 2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId2 = Str::uuid();
        DB::table('users')->insert([
            'id' => $userId2,
            'name' => 'Natalia Vaman',
            'email' => 'natalia@example.com',
            'password' => Hash::make('password'),
            'role' => 'Guru',
            'userable_type' => 'App\Models\Teacher',
            'userable_id' => $teacherId2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $classId = Str::uuid();
        DB::table('classes')->insert([
            'id' => $classId,
            'name' => 'X-IPA-1',
            'academic_year_id' => $academicYearId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $studentId = Str::uuid();
        DB::table('students')->insert([
            'id' => $studentId,
            'nisn' => '0012345678',
            'gender' => 'L',
            'birth_place' => 'Jakarta',
            'birth_date' => '2005-01-01',
            'address' => 'Jl. Siswa No. 1',
            'class_id' => $classId,
            'status' => 'Active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $userId3 = Str::uuid();
        DB::table('users')->insert([
            'id' => $userId3,
            'name' => 'Taylor',
            'email' => 'taylor@example.com',
            'password' => Hash::make('password'),
            'role' => 'Siswa',
            'userable_type' => 'App\Models\Student',
            'userable_id' => $studentId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $subjectId1 = Str::uuid();
        $subjectId2 = Str::uuid();
        $subjectId3 = Str::uuid();

        DB::table('subjects')->insert([
            ['id' => $subjectId1, 'name' => 'Design System', 'code' => 'DS101', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $subjectId2, 'name' => 'Typography', 'code' => 'TYP102', 'created_at' => now(), 'updated_at' => now()],
            ['id' => $subjectId3, 'name' => 'Color Style', 'code' => 'COL103', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('schedules')->insert([
            ['id' => Str::uuid(), 'class_id' => $classId, 'subject_id' => $subjectId1, 'teacher_id' => $teacherId1, 'day' => 'Monday', 'start_time' => '08:00:00', 'end_time' => '09:30:00', 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'class_id' => $classId, 'subject_id' => $subjectId2, 'teacher_id' => $teacherId2, 'day' => 'Monday', 'start_time' => '10:00:00', 'end_time' => '11:30:00', 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'class_id' => $classId, 'subject_id' => $subjectId3, 'teacher_id' => $teacherId1, 'day' => 'Tuesday', 'start_time' => '08:00:00', 'end_time' => '09:30:00', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('assignments')->insert([
            ['id' => Str::uuid(), 'subject_id' => $subjectId1, 'teacher_id' => $teacherId1, 'class_id' => $classId, 'title' => 'Methods of data', 'description' => 'Research methods of data collection.', 'deadline' => Carbon::now()->addDays(2), 'file_path' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'subject_id' => $subjectId2, 'teacher_id' => $teacherId2, 'class_id' => $classId, 'title' => 'Market Research', 'description' => 'Analyze the market for typography trends.', 'deadline' => Carbon::now()->subDays(1), 'file_path' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => Str::uuid(), 'subject_id' => $subjectId3, 'teacher_id' => $teacherId1, 'class_id' => $classId, 'title' => 'Data Collection', 'description' => 'Collect data on color psychology.', 'deadline' => Carbon::now()->addDays(5), 'file_path' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
