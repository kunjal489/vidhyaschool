<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    // 🔹 Show Category List
    public function index()
    {
        $categories = ExpenseCategory::latest()->get();

        return view('backend.pages.expense.category', compact('categories'));
    }

    // 🔹 Store New Category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        ExpenseCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 1
        ]);

        return back()->with('success', 'Expense Category Added Successfully');
    }

    // 🔹 Delete Category
    public function destroy($id)
    {
        ExpenseCategory::findOrFail($id)->delete();

        return back()->with('success', 'Category Deleted Successfully');
    }
}