@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>Expense List</h3>
        <a href="{{ route('admin.expense.create') }}" class="btn btn-primary">+ Add Expense</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Reference</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($expenses as $key => $expense)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $expense->expense_date }}</td>
                            <td>{{ $expense->category->name ?? '-' }}</td>
                            <td>{{ $expense->title }}</td>
                            <td>₹ {{ number_format($expense->amount, 2) }}</td>
                            <td>{{ $expense->payment_method ?? '-' }}</td>
                            <td>{{ $expense->reference_no ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No Expense Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection