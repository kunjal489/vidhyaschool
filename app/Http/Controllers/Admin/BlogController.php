<?php

namespace App\Http\Controllers\admin;
use App\Models\Admin\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
   public function index()
    {
        return view('backend.pages.blog');
    }
    public function blogstore(Request $request)
    {
     $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'required|image'
        ]);

        $image = $request->image->store('blogs', 'public');

        Blog::create([     //Blog is is model name
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $image,
        ]);

        return redirect()->back()->with('success','Blog added successfully!');
    }
}
