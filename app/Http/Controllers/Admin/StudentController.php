<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Student;
use App\Models\Admin\Courses;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('course')->latest()->get();
        return view('backend.pages.students.index', compact('students'));
    }

    public function create()
    {
        $courses = Courses::where('status', 'active')->get();
        return view('backend.pages.students.create', compact('courses'));
    }

    public function getCourseFee($id)
    {
        $course = Courses::find($id);

        if (!$course) {
            return response()->json(['fees' => 0]);
        }

        return response()->json([
            'fees' => $course->fees
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'name'      => 'required',
            'email'     => 'required|email|unique:students,email',
            'phone'     => 'required',
            'gender'    => 'required',
        ]);

        $course = Courses::findOrFail($request->course_id);

        Student::create([
            'course_id'     => $request->course_id,
            'fee'           => $course->fees, // secure from DB
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'gender'        => $request->gender,
            'dob'           => $request->dob,
            'address'       => $request->address,
            'admission_date'=> $request->admission_date,
            'status'        => $request->status ?? 'active',
        ]);

        return redirect()->route('admin.students.index')
                         ->with('success', 'Student Created Successfully');
    }

    public function edit($id)
{
    $student = Student::findOrFail($id);
    $courses = Courses::all();

    return view('backend.pages.students.edit',
        compact('student', 'courses'));
}

public function update(Request $request, $id)
{
    $student = Student::findOrFail($id);

    $request->validate([
        'course_id' => 'required',
        'name' => 'required',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'phone' => 'required',
    ]);

    $course = Courses::findOrFail($request->course_id);

    $student->update([
        'course_id' => $request->course_id,
        'fee' => $course->fees,
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.students.index')
                     ->with('success', 'Student Updated Successfully');
}

public function destroy($id)
{
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect()->route('admin.students.index')
                     ->with('success', 'Student Deleted Successfully');
}
}