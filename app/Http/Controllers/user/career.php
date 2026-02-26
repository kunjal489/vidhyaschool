<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\user\apply;

class career extends Controller
{
     public function career(Request $request)
    {
        // Validate form
        $request->validate([
            'firstname'     => 'required|string|max:255',
            'lastname'      => 'required|string|max:255',
            'phone'         => 'required|string|max:15',
            'email'         => 'required',
            'qualification' => 'required|string',
            'document'      => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        // File upload
        $filePath = null;
        if ($request->hasFile('document')) {
            $filePath = $request->file('document')->store('documents', 'public');
        }

        // Save data
        apply::create([        //apply is model name
            'firstname'     => $request->firstname,
            'lastname'      => $request->lastname,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'qualification' => $request->qualification,
            'document'      => $filePath,
        ]);

        return redirect()->back()->with('success', 'Applied successfully!');
    }
     }

