@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-md bg-white p-8 rounded-[2rem] shadow-xl border border-gray-100">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-[#1E1E2D] mb-2">Welcome Back!</h1>
        <p class="text-gray-500 text-sm">Please sign in to your account.</p>
    </div>

    <form method="POST" action="/login" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-[#1E1E2D] mb-1.5" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C4F069] focus:bg-white transition-all text-sm" placeholder="Enter your email" required>
        </div>

        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label class="block text-sm font-medium text-[#1E1E2D]" for="password">Password</label>
                <a href="#" class="text-xs text-[#1A1C29] font-medium hover:underline">Forgot Password?</a>
            </div>
            <input type="password" id="password" name="password" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C4F069] focus:bg-white transition-all text-sm" placeholder="Enter your password" required>
        </div>

        <div class="flex items-center">
            <input type="checkbox" id="remember" class="w-4 h-4 text-[#C4F069] bg-gray-100 border-gray-300 rounded focus:ring-[#C4F069] focus:ring-2">
            <label for="remember" class="ml-2 text-sm font-medium text-gray-500">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-[#1A1C29] text-white py-3.5 rounded-xl font-medium hover:bg-opacity-90 transition shadow-lg shadow-gray-200">
            Sign In
        </button>
    </form>

    <div class="mt-8 text-center">
        <p class="text-sm text-gray-500">Don't have an account? <a href="{{ route('register') }}" class="font-semibold text-[#1A1C29] hover:underline">Sign up</a></p>
    </div>
</div>
@endsection
