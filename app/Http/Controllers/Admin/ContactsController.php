<?php

namespace App\Http\Controllers\Admin;
use App\Models\Contacts;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
    public function showContact()
    {
        // Retrieve all records from the table
        $show = Contacts::get();    //Contacts = Model
// dd($show);
        // Pass the data to the view
        return view('backend.pages.contacts', compact('show'));
    }

    public function destroy($id)
{
    Contact::findOrFail($id)->delete();

    return redirect()->route('show.contacts')
                     ->with('success', 'Contact deleted successfully');
}


}
