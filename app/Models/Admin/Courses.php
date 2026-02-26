<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    protected $fillable = [
    'course_name',
    'description',
    'duration',
    'fees',
    'status'
];

    // One course has many students
    public function students()
    {
        return $this->hasMany(Student::class, 'course_id');
    }
}
