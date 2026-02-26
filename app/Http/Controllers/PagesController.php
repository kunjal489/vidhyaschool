<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\View\View; // Optional: use type hinting for better practice

class PagesController extends Controller
{
   public function contro()
   {
       return view('welcome');
   }

   public function store(Request $request){

        $validated = $request->validate([
            'name'    => 'required|string',
            'email'   => 'required', 
            'message' => 'required|string',
        ]);
         //post::create($Validated);
    //dd($request);
        
    $contact = new Contact();  //contact is oject
    $contact->name = $validated['name'];
    $contact->email = $validated['email'];
    $contact->message = $validated['message'];
    $contact->save();  

         return back()->with('success', 'Your message has been sent!');
   }
}
