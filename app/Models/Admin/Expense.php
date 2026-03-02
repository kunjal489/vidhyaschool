<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'amount',
        'payment_method',
        'reference_no',
        'expense_date',
        'description',
        'added_by'
    ];

    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
