<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Courses;
use Illuminate\Http\Request;

class CoursesController extends Controller
{
    public function index()
    {
        $courses = Courses::latest()->get();
        return view('backend.pages.courses.index', compact('courses'));
    }
 
  public function edit($id)
{
    $course = Courses::findOrFail($id);
    return view('backend.pages.courses.edit', compact('course'));
}

public function destroy($id)
{
    $course = \App\Models\Admin\Courses::findOrFail($id);
    $course->delete();

    return redirect()->route('admin.courses.index')
                     ->with('success', 'Course deleted successfully!');
}


public function update(Request $request, $id)
{
    $request->validate([
        'course_name' => 'required|string|max:255',
        'description' => 'required',
        'duration'    => 'nullable|string',
        'fees'        => 'nullable|numeric',
        'status'      => 'required|in:active,inactive',
    ]);

    $course = Courses::findOrFail($id);

    $course->update([
        'course_name' => $request->course_name,
        'description' => $request->description,
        'duration'    => $request->duration,
        'fees'        => $request->fees,
        'status'      => $request->status,
    ]);

    return redirect()
        ->route('admin.courses.index')
        ->with('success', 'Course updated successfully');
}



   public function create()
{
    return view('backend.pages.courses.create');
}
    public function store(Request $request)
    {
        $request->validate([
            'course_name' => 'required|string|max:255',
            'duration'    => 'nullable|string',
            'fees'        => 'nullable|numeric',
            'status'      => 'required'
        ]);

        Courses::create($request->all());

        return redirect()->route('admin.courses.index')
                         ->with('success', 'Course added successfully');
    }
    
}
