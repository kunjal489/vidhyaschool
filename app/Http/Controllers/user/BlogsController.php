<?php

namespace App\Http\Controllers\user;
use App\Models\user\GetBlog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogsController extends Controller
{
    public function blogPage()
{
    $blogs = GetBlog::latest()->get();
    return view('frontend.pages.gallary', compact('blogs'));
}
}
