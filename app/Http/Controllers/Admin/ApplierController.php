<?php
// app/Http/Controllers/Admin/ApplierController.php

namespace App\Http\Controllers\Admin;

use App\Models\Admin\applyadmin; // Note: You might want to rename this model to ApplyAdmin later too!
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplierController extends Controller 
{
    public function showAppliers()
    {
        // Change 'Contacts' to 'applyadmin' if that is the model you meant to use
        $applier = applyadmin::get(); 

        return view('backend.pages.Applier', compact('applier'));
    }
}