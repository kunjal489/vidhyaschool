<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Student extends Model

{
       

    protected $fillable = [
        'course_id',
        'name',
        'email',
        'phone',
        'gender',
        'dob',
        'address',
        'admission_date',
          'fee', 
        'photo',
        'status'
    ];

    public function course()
    {
        return $this->belongsTo(Courses::class, 'course_id');
    }
}
