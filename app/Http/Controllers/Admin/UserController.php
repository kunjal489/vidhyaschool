<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin\Expense;
use App\Models\Admin\ExpenseCcategory;
use App\Models\Admin\Income;
use App\Models\Admin\IncomeCategory;
use App\Models\Admin\Student;
use App\Models\Admin\Courses;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
      public function index()
    {
        // ✅ Total Fees
        $totalFees = Student::sum('fee');

        // ✅ Total Income
        $totalIncome = Income::sum('amount');   

        // ✅ Total Expense (optional if using)
        $totalExpense = Expense::sum('amount');

        // ✅ Net Profit Calculation
        $netProfit = $totalIncome - $totalExpense;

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
            'netProfit', 
            'totalExpense',  // optional
            'labels',
            'data',
            'pendingStudents'
        ));
    }



    // ================= LOGIN PAGE =================
    public function showLogin()
    {
        return view('backend.pages.login');
    }

    // ================= LOGIN PROCESS =================
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $admin = User::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            session([
                'admin_id'   => $admin->id,
                'admin_name' => $admin->name,
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // ================= CREATE USER (ADMIN SIDE) =================
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'User Created Successfully');
    }

    // ================= DASHBOARD =================
    public function dashboard()
    {
        return view('backend.pages.dashboard');
    }

    // ================= LOGOUT =================
    public function logout(Request $request)
    {
        session()->flush();          
        session()->invalidate();     
        session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}