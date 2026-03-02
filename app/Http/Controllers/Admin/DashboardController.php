<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Student;
use App\Models\Admin\Courses;
use App\Models\Admin\Income;     // ✅ ADD THIS
use App\Models\Admin\Expense;    // (optional if using expense)

class DashboardController extends Controller
{
    public function index()
    {
        // ✅ Total Fees
        $totalFees = Student::sum('fee');

        // ✅ Total Income
        $totalIncome = Income::sum('amount');   

        // ✅ Total Expense (optional if using)
        $totalExpense = Expense::sum('amount');

        // ✅ Students Count Per Course (For Pie Chart)
        $courses = Courses::withCount('students')->get();
        $labels = $courses->pluck('course_name');
        $data = $courses->pluck('students_count');

        // ✅ Pending Students
        $pendingStudents = Student::where('status', 'pending')->count();

        // ✅ Return ALL variables
        return view('backend.pages.dashboard', compact(
            'totalFees',
            'totalIncome',   // ✅ ADD THIS
            'totalExpense',  // optional
            'labels',
            'data',
            'pendingStudents'
        ));
    }
}