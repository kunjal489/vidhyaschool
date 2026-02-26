@extends('backend.layout.app')

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>Edit Course</h4>
        </div>

        <div class="card-body">

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.courses.update', $course->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Course Name --}}
                <div class="mb-3">
                    <label class="form-label">Course Name</label>
                    <input type="text"
                           name="course_name"
                           class="form-control"
                           value="{{ old('course_name', $course->course_name) }}"
                           required>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              required>{{ old('description', $course->description) }}</textarea>
                </div>

                {{-- Duration --}}
                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text"
                           name="duration"
                           class="form-control"
                           value="{{ old('duration', $course->duration) }}">
                </div>

                {{-- Fees --}}
                <div class="mb-3">
                    <label class="form-label">Fees</label>
                    <input type="number"
                           name="fees"
                           class="form-control"
                           value="{{ old('fees', $course->fees) }}"
                           step="0.01">
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Select Status --</option>
                        <option value="active"
                            {{ old('status', $course->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive"
                            {{ old('status', $course->status) == 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        Update Course
                    </button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
