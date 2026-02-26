<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class applyadmin extends Model
{
     use HasFactory;
   
    protected $table = 'appliers';

    protected $fillable = [
    'firstname',
    'lastname',
    'phone',
    'email',
    'qualification',
    'document',
];
}
