@extends('layouts.app')

@section('title', 'Registration')

@section('content')
<div class="form-container">
    <h2>Create an Account</h2>
    <p class="subtitle">Register to access the system</p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Full Name</label>
            <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                value="{{ old('name') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
            >
        </div>

        <button type="submit" class="btn">
            Register
        </button>
    </form>

    <p class="bottom-text">
        Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>
</div>
@endsection
