@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="w-full max-w-md bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-[#1E1E2D] mb-2">Create Account</h1>
        <p class="text-gray-500 text-sm">Join us and start your learning journey.</p>
    </div>

    <form method="POST" action="/register" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5" for="name">Full Name</label>
            <input type="text" id="name" name="name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C4F069] focus:bg-white transition-all text-sm" placeholder="Enter your full name" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C4F069] focus:bg-white transition-all text-sm" placeholder="Enter your email" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5" for="password">Password</label>
            <input type="password" id="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C4F069] focus:bg-white transition-all text-sm" placeholder="Create a password" required>
        </div>

        <button type="submit" class="w-full bg-[#C4F069] text-[#1A1C29] py-3.5 rounded-xl font-bold hover:bg-opacity-90 transition shadow-lg shadow-[#C4F069]/20">
            Sign Up
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-sm text-gray-500">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-[#1A1C29] hover:underline">Sign in</a></p>
    </div>
</div>
@endsection
