@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="form-container">
    <h2>Welcome Back!</h2>
    <p class="subtitle">Login to access your account</p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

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

        <button type="submit" class="btn">
            Login
        </button>
    </form>

    <p class="bottom-text">
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>
</div>
@endsection
