@extends('backend.layout.app')

@section('content')

<div class="container">
    <h3>User List</h3>

    <a href="{{ route('admin.users.create') }}">+ Add User</a>

    @if(session('success'))
        <div style="color:green">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>

        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
        </tr>
        @endforeach

    </table>
</div>

@endsection
