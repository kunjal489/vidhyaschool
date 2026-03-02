<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    protected $fillable = ['name', 'description', 'status'];

    public function incomes()
    {
        return $this->hasMany(Income::class, 'category_id');
    }
}
