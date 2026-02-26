@extends('backend.layout.app')

@section('content')

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Qualification</th>
            <th>Document</th>
            <th>Created At</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($applier as $showas)
            <tr>
                <td>{{ $showas->id }}</td>
                <td>{{ $showas->firstname }}</td>
                <td>{{ $showas->lastname }}</td>
                <td>{{ $showas->phone }}</td>
                <td>{{ $showas->email }}</td>
                <td>{{ $showas->qualification }}</td>
                <td>
                    @if($showas->document)
                        <a href="{{ asset('storage/' . $showas->document) }}" target="_blank">
                            View
                        </a>
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $showas->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
