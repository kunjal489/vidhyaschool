<?php

namespace App\Http\Controllers\Admin;
use App\Models\Admin\Expense;
use App\Models\Admin\ExpenseCcategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{

public function index()
{
    $expenses = Expense::with('category')->latest()->get();
    return view('backend.pages.expense.index', compact('expenses'));
}

public function create()
{
    $categories = ExpenseCategory::where('status', 1)->get();

    return view('backend.pages.expense.create', compact('categories'));
}

    public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required',
        'title' => 'required',
        'amount' => 'required|numeric',
        'expense_date' => 'required|date'
    ]);

    Expense::create([
        'category_id' => $request->category_id,
        'title' => $request->title,
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
        'reference_no' => $request->reference_no,
        'expense_date' => $request->expense_date,
        'description' => $request->description,
        'added_by' => auth()->id(),
    ]);

    return redirect()->route('admin.expense.index')
        ->with('success', 'Expense Added Successfully');
}

}
