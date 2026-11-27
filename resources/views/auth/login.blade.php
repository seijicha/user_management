@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-[420px] rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
    <h2 class="mb-2 text-center text-[22px] font-bold text-primary">Welcome Back!</h2>
    <p class="mb-6 text-center text-sm text-slate-500">Login to access your account</p>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-[13px] text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 flex flex-col gap-1 rounded-lg border border-red-200 bg-red-50 px-3.5 py-3 text-[13px] text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-[13px] font-semibold text-slate-700">Email Address</label>
            <input
                id="email"
                type="email"
                name="email"
                placeholder="Enter your email"
                value="{{ old('email') }}"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-primary focus:ring-3 focus:ring-primary/15"
            >
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-[13px] font-semibold text-slate-700">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-primary focus:ring-3 focus:ring-primary/15"
            >
        </div>

        <button
            type="submit"
            class="mt-1 w-full cursor-pointer rounded-lg bg-primary px-4 py-2.5 text-[15px] font-semibold text-white transition hover:bg-primary-hover"
        >
            Login
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Register here</a>
    </p>
</div>
@endsection
