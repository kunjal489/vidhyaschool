<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'department',
        'salary',
        'status',
    ];
}
