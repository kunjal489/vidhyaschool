@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>Income List</h3>
       <a href="{{ route('admin.income.create') }}" class="btn btn-success">+ Add Income</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Reference</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($incomes as $key => $income)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $income->income_date }}</td>
                            <td>{{ $income->category->name ?? '-' }}</td>
                            <td>{{ $income->student->name ?? '-' }}</td>
                            <td>₹ {{ number_format($income->amount, 2) }}</td>
                            <td>{{ $income->payment_method ?? '-' }}</td>
                            <td>{{ $income->reference_no ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No Income Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection