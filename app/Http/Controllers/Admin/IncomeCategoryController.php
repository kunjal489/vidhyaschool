<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\IncomeCategory;
use Illuminate\Http\Request;

class IncomeCategoryController extends Controller
{
    public function index()
    {
        $categories = IncomeCategory::latest()->get();
        return view('backend.pages.income.category', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        IncomeCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => 1
        ]);

        return back()->with('success', 'Income Category Added Successfully');
    }

     public function destroy($id)
    {
        IncomeCategory::findOrFail($id)->delete();

        return back()->with('success', 'Category Deleted Successfully');
    }

}