@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h4>Staff Management</h4>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">
            + Add Staff
        </a>
    </div>

 



    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Phone</th>
<th>Department</th>
<th>Salary</th>

                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $s)
                        <tr>
                            <td>{{ $s->id }}</td>
                            <td>{{ $s->name }}</td>
                            <td>{{ $s->email }}</td>
                            <td>{{ $s->role }}</td>
                            <td>
                                @if($s->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $s->phone }}</td>
                            <td>{{ $s->department }}</td>
                            <td>{{ $s->salary }}</td>
                            <td>
                                <a href="{{ route('admin.staff.edit', $s->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.staff.destroy', $s->id) }}"
                                          method="POST" class="delete-form" style="display:inline-block;">
                                           @csrf
                                       @method('DELETE')

                                   <button type="button" class="btn btn-sm btn-danger delete-btn">
                                      Delete
                                        </button>
                                            </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                No staff found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
