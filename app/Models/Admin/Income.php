<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
{
    protected $fillable = [
        'category_id',
        'student_id',
        'amount',
        'payment_method',
        'reference_no',
        'income_date',
        'description',
        'added_by'
    ];

    public function category()
    {
        return $this->belongsTo(IncomeCategory::class, 'category_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}