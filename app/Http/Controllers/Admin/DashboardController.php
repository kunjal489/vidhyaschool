<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Student;
use App\Models\Admin\Courses;

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ Total Fees
        $totalFees = Student::sum('fee');

        // ✅ Students Count Per Course (For Pie Chart)
        $courses = Courses::withCount('students')->get();
        $labels = $courses->pluck('course_name');
        $data = $courses->pluck('students_count');

        // ✅ Pending Students (Example: status = pending)
        $pendingStudents = Student::where('status', 'pending')->count();

        // ✅ Return ALL variables in ONE return
        return view('backend.pages.dashboard', compact(
            'totalFees',
            'labels',
            'data',
            'pendingStudents'
        ));
    }
}