@extends('backend.layout.app')

@section('content')

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '{{ session('success') }}',
    confirmButtonColor: '#3085d6'
});
</script>
@endif

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>Add Course</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.courses.store') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label>Course Name</label>
                    <input type="text" name="course_name" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Duration</label>
                    <input type="text" name="duration" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Fees</label>
                    <input type="number" name="fees" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Save Course</button>
                <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
