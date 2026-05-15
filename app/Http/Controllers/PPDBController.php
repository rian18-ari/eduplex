<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PPDBController extends Controller
{
    public function showRegistrationForm()
    {
        return view('ppdb.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:registrations,email|unique:users,email',
            'phone' => 'required|string',
            'nisn' => 'required|string|unique:registrations,nisn|unique:students,nisn',
            'gender' => 'required|in:L,P',
            'birth_place' => 'required|string',
            'birth_date' => 'required|date',
            'address' => 'required|string',
        ]);

        Registration::create($request->all());

        return redirect()->route('ppdb.register')->with('success', 'Pendaftaran berhasil dikirim. Tunggu konfirmasi dari admin.');
    }

    public function index()
    {
        $registrations = Registration::orderBy('created_at', 'desc')->get();
        $classes = SchoolClass::all();
        return view('ppdb.index', compact('registrations', 'classes'));
    }

    public function accept(Request $request, $id)
    {
        $registration = Registration::findOrFail($id);
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        // 1. Create Student
        $student = Student::create([
            'nisn' => $registration->nisn,
            'gender' => $registration->gender,
            'birth_place' => $registration->birth_place,
            'birth_date' => $registration->birth_date,
            'address' => $registration->address,
            'class_id' => $request->class_id,
            'status' => 'Active',
        ]);

        // 2. Create User
        User::create([
            'name' => $registration->full_name,
            'email' => $registration->email,
            'password' => Hash::make('password'), // default password
            'role' => 'siswa',
            'userable_id' => $student->id,
            'userable_type' => Student::class,
        ]);

        // 3. Update Registration Status
        $registration->update(['status' => 'Accepted']);

        return redirect()->back()->with('success', 'Calon siswa berhasil diterima.');
    }
}
