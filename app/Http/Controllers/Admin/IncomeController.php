<?php

namespace App\Http\Controllers\Admin;
use App\Models\Admin\Income;
use App\Models\Admin\IncomeCategory;
use App\Http\Controllers\Controller;
use App\Models\Admin\Student;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::with('category', 'student')
                        ->latest()
                        ->get();

        return view('backend.pages.income.index', compact('incomes'));
    }


    public function store(Request $request)
{
   Income::create($request->all());

    return back()->with('success', 'Income Added Successfully');
}

public function create()
{
    $categories = IncomeCategory::where('status', 1)->get();
    $students = Student::all();

    return view('backend.pages.income.create', compact('categories', 'students'));
}

}
