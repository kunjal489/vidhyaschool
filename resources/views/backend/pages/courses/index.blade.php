@extends('backend.layout.app')

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Courses List</h4>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                + Add Course
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Description</th>
                        <th>Duration</th>
                        <th>Fees</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->course_name }}</td>

                            <td>
                                {{ \Illuminate\Support\Str::limit($course->description, 60) }}
                            </td>

                            <td>{{ $course->duration }}</td>
                            <td>{{ $course->fees }}</td>

                            <td>
                                <span class="badge bg-{{ $course->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>

                            <td>{{ $course->created_at->format('d-m-Y') }}</td>

                            <td>
                                <a href="{{ route('admin.courses.edit', $course->id) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.courses.destroy', $course->id) }}"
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
                            <td colspan="8" class="text-center">
                                No courses found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>

@endsection
