@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>Add Income</h3>
        <a href="{{ route('admin.income.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <form action="{{ route('admin.income.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label>Date</label>
                        <input type="date" name="income_date" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Category</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Student</label>
                        <select name="student_id" class="form-control">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="">Select</option>
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI</option>
                            <option value="Bank">Bank</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Reference No</label>
                        <input type="text" name="reference_no" class="form-control">
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Save Income
                </button>

            </form>

        </div>
    </div>

</div>

@endsection