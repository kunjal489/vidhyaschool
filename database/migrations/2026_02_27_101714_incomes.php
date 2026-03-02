<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('incomes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained('income_categories')->onDelete('cascade');
        $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('set null');
        $table->decimal('amount', 10, 2);
        $table->string('payment_method')->nullable();
        $table->string('reference_no')->nullable();
        $table->date('income_date');
        $table->text('description')->nullable();
        $table->foreignId('added_by')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
