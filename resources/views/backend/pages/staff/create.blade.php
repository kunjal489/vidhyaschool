@extends('backend.layout.app')

@section('content')

<form action="{{ route('admin.staff.store') }}" method="POST">

@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Name">
<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<input type="text" name="phone" class="form-control mb-2" placeholder="Phone">
<input type="text" name="role" class="form-control mb-2" placeholder="Role">
<input type="text" name="department" class="form-control mb-2" placeholder="Department">
<input type="number" name="salary" class="form-control mb-2" placeholder="Salary">

<button class="btn btn-success">Save</button>
</form>

@endsection
