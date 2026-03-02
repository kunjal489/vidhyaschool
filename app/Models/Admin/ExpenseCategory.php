<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $fillable = ['name', 'description', 'status'];

    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category_id');
    }
}
