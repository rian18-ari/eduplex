<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentService
{
    /**
     * Create a new student and associate with a user.
     *
     * @param array $data
     * @return Student
     */
    public function createStudent(array $data)
    {
        return DB::transaction(function () use ($data) {
            $student = Student::create([
                'nisn' => $data['nisn'],
                'gender' => $data['gender'],
                'birth_place' => $data['birth_place'],
                'birth_date' => $data['birth_date'],
                'address' => $data['address'],
                'class_id' => $data['class_id'] ?? null,
            ]);

            $student->user()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'Siswa',
            ]);

            return $student;
        });
    }

    /**
     * Update student and user data.
     *
     * @param Student $student
     * @param array $data
     * @return Student
     */
    public function updateStudent(Student $student, array $data)
    {
        return DB::transaction(function () use ($student, $data) {
            $student->update(array_filter([
                'nisn' => $data['nisn'] ?? null,
                'gender' => $data['gender'] ?? null,
                'birth_place' => $data['birth_place'] ?? null,
                'birth_date' => $data['birth_date'] ?? null,
                'address' => $data['address'] ?? null,
                'class_id' => $data['class_id'] ?? null,
            ]));

            if (isset($data['name']) || isset($data['email']) || isset($data['password'])) {
                $userData = array_filter([
                    'name' => $data['name'] ?? null,
                    'email' => $data['email'] ?? null,
                ]);

                if (isset($data['password'])) {
                    $userData['password'] = Hash::make($data['password']);
                }

                $student->user->update($userData);
            }

            return $student;
        });
    }
}
