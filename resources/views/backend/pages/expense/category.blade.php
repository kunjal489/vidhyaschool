@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <h3 class="mb-3">Expense Categories</h3>

    {{-- Add Category Form --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.expense.category.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control" placeholder="Category Name" required>
                    </div>

                    <div class="col-md-4">
                        <input type="text" name="description" class="form-control" placeholder="Description">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Category Table --}}
    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th width="100">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $key => $category)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                @if($category->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.income.category.delete', $category->id) }}" 
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No Category Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

@endsection