@extends('backend.layout.app')

@section('content')

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($show as $showas)
            <tr>
                <td>{{ $showas->id }}</td>
                <td>{{ $showas->name }}</td>
                <td>{{ $showas->email }}</td>
                <td>{{ $showas->message }}</td>
                <td>{{ $showas->created_at }}</td>
                <td>{{ $showas->updated_at }}</td>
                <td>
                    <form action="{{ route('admin.contacts.destroy', $showas->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn btn-sm btn-danger">
        Delete
    </button>
</form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
