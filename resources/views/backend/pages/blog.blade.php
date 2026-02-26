@extends('backend.layout.app')

@section('content')

<div class="container mt-4">
    <h3>Add Blog</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.blog.store')}}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            
            <label>Content</label>
            <textarea name="content" class="form-control" rows="5"></textarea>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-primary">Upload Blog</button>
    </form>
</div>


@endsection