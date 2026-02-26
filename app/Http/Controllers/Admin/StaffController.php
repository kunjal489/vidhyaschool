<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::all();
        return view('backend.pages.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('backend.pages.staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:staff',
            'role'  => 'required',
        ]);

        Staff::create($request->all());

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff added successfully');
    }

    public function edit(Staff $staff)
    {
        return view('backend.pages.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'role'  => 'required',
        ]);

        $staff->update($request->all());

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff updated successfully');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff deleted successfully');
    }
}
