<?php

namespace App\Models\user;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class apply extends Model
{
       use HasFactory;
   
    protected $table = 'appliers';   // or 'appliers' (use correct table name)
    protected $fillable = [
    'firstname',
    'lastname',
    'phone',
    'email',
    'qualification',
    'document',
];

}
