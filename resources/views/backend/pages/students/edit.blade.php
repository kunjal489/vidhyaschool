@extends('backend.layout.app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h4>Edit Student</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.students.update', $student->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <!-- Course -->
                <div class="form-group mb-3">
                    <label>Course</label>
                    <select name="course_id" class="form-control" required>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}"
                                {{ $student->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Fee -->
                <div class="form-group mb-3">
                    <label>Fee</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $student->fee }}"
                           readonly>
                </div>

                <!-- Name -->
                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           value="{{ $student->name }}"
                           class="form-control"
                           required>
                </div>

                <!-- Email -->
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="{{ $student->email }}"
                           class="form-control"
                           required>
                </div>

                <!-- Phone -->
                <div class="form-group mb-3">
                    <label>Phone</label>
                    <input type="text"
                           name="phone"
                           value="{{ $student->phone }}"
                           class="form-control"
                           required>
                </div>

                <!-- Status -->
                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active"
                            {{ $student->status == 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive"
                            {{ $student->status == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Update Student
                </button>

                <a href="{{ route('admin.students.index') }}"
                   class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection