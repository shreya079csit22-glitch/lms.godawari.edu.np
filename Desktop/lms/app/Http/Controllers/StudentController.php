<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /* ================= SHOW ALL STUDENTS ================= */
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    /* ================= SHOW CREATE FORM ================= */
    public function create()
    {
        $faculties = Department::all();

        return view('students.create', compact('faculties'));
    }

    /* ================= STORE STUDENT ================= */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'roll_no'  => 'required|unique:students,roll_no',
            'email'    => 'required|email|unique:students,email',
            'password' => 'nullable|min:6',
            'faculty'  => 'required|string',
        ]);

        Student::create([
            'name'     => $request->name,
            'roll_no'  => $request->roll_no,
            'email'    => $request->email,
            'password' => $request->password
                            ? Hash::make($request->password)
                            : null,
            'faculty'  => $request->faculty,
        ]);

        return redirect()->route('student.index')
                         ->with('success', 'Student added successfully!');
    }

    /* ================= SHOW EDIT FORM ================= */
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        $faculties = [
            '11 Science',
            '11 Management',
            '11 Hotel Management',
            '12 Science',
            '12 Management',
            '12 Hotel Management',
            'BBS',
            'BCA',
            'BSCCSIT',
            'MBA',
            'BBA'
        ];

        return view('students.edit', compact('student', 'faculties'));
    }

    /* ================= UPDATE STUDENT ================= */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name'     => 'required|string',
            'roll_no'  => 'required|unique:students,roll_no,' . $student->id,
            'email'    => 'required|email|unique:students,email,' . $student->id,
            'password' => 'nullable|min:6',
            'faculty'  => 'required|string',
        ]);

        $student->update([
            'name'     => $request->name,
            'roll_no'  => $request->roll_no,
            'email'    => $request->email,
            'faculty'  => $request->faculty,
            'password' => $request->password
                            ? Hash::make($request->password)
                            : $student->password,
        ]);

        return redirect()->route('student.index')
                         ->with('success', 'Student updated successfully!');
    }

    /* ================= DELETE STUDENT ================= */
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();

        return redirect()->route('student.index')
                         ->with('success', 'Student deleted successfully!');
    }
}
