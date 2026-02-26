@extends('backend.layout.app')

@section('content')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>Add Student</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.students.store') }}"
                  method="POST">
                @csrf

                <!-- Course -->
                <div class="form-group mb-3">
                    <label>Course</label>
                    <select name="course_id" id="course_id" class="form-control" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">
                                {{ $course->course_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Fee -->
                <div class="form-group mb-3">
                    <label>Course Fee</label>
                    <input type="text" id="fee"
                           class="form-control" readonly>
                </div>

                <!-- Name -->
                <div class="form-group mb-3">
                    <label>Student Name</label>
                    <input type="text" name="name"
                           class="form-control" required>
                </div>

                <!-- Email -->
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                           class="form-control" required>
                </div>

                <!-- Phone -->
                <div class="form-group mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone"
                           class="form-control" required>
                </div>

                <!-- Gender -->
                <div class="form-group mb-3">
                    <label>Gender</label><br>
                    <label><input type="radio" name="gender" value="male" required> Male</label>
                    <label class="ms-3"><input type="radio" name="gender" value="female"> Female</label>
                    <label class="ms-3"><input type="radio" name="gender" value="other"> Other</label>
                </div>

                <!-- DOB -->
                <div class="form-group mb-3">
                    <label>Date of Birth</label>
                    <input type="date" name="dob" class="form-control">
                </div>

                <!-- Address -->
                <div class="form-group mb-3">
                    <label>Address</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3"></textarea>
                </div>

                <!-- Admission Date -->
                <div class="form-group mb-3">
                    <label>Admission Date</label>
                    <input type="date" name="admission_date"
                           class="form-control">
                </div>

                <!-- Status -->
                <div class="form-group mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Submit -->
                <div class="form-group">
                    <button type="submit"
                            class="btn btn-primary">
                        Save Student
                    </button>
                    <a href="{{ route('admin.students.index') }}"
                       class="btn btn-secondary">
                        Back
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    $('#course_id').change(function(){

        var courseId = $(this).val();

        if(courseId){

            $.ajax({
                url: "{{ url('admin/get-course-fee') }}/" + courseId,
                type: "GET",
                success: function(response){
                    $('#fee').val(response.fees);
                },
                error: function(){
                    $('#fee').val('');
                }
            });

        } else {
            $('#fee').val('');
        }

    });

});
</script>

@endsection