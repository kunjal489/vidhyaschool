@extends('backend.layout.app')

@section('content')

<div style="display:flex; justify-content:center; align-items:center; height:80vh;">

    <div style="width:400px; background:#fff; padding:30px; border-radius:8px; box-shadow:0 5px 15px rgba(0,0,0,0.1);">

        <h3 style="margin-bottom:20px;">Create User</h3>

        {{-- Success Message --}}
        @if(session('success'))
            <div style="color:green; margin-bottom:10px;">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error Message --}}
        @if(session('error'))
            <div style="color:red; margin-bottom:10px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.user.store') }}">
            @csrf

            <input type="text" name="name" placeholder="Enter Name"
                value="{{ old('name') }}"
                style="width:100%; padding:10px; margin-bottom:10px;">

            @error('name')
                <div style="color:red; font-size:14px;">{{ $message }}</div>
            @enderror


            <input type="email" name="email" placeholder="Enter Email"
                value="{{ old('email') }}"
                style="width:100%; padding:10px; margin-bottom:10px;">

            @error('email')
                <div style="color:red; font-size:14px;">{{ $message }}</div>
            @enderror


            <input type="password" name="password"
                placeholder="Enter User Password"
                style="width:100%; padding:10px; margin-bottom:10px;">

            @error('password')
                <div style="color:red; font-size:14px;">{{ $message }}</div>
            @enderror


            <input type="password" name="master_password"
                placeholder="Enter Admin Master Password"
                style="width:100%; padding:10px; margin-bottom:10px;">

            @error('master_password')
                <div style="color:red; font-size:14px;">{{ $message }}</div>
            @enderror


            <button type="submit"
                style="width:100%; padding:10px; background:#007bff; color:white; border:none; border-radius:5px;">
                Save User
            </button>

        </form>

    </div>

</div>

@endsection
