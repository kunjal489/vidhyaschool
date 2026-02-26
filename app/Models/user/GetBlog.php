<?php

namespace App\Models\user;

use Illuminate\Database\Eloquent\Model;

class GetBlog extends Model
{
       protected $table = 'blogs'; 
      protected $fillable = ['title', 'content', 'image'];
}
