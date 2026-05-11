@extends('layouts.app')

@section('title', 'Reset Password - DormFinder.com')

@section('content')
<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up { animation: fadeUp .35s ease-out; }
</style>

<nav class="bg-booking-blue text-white px-4 py-3">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="text-2xl font-bold">DormFinder.com</div>
        <a href="{{ route('login') }}" class="btn-white">Back to Sign in</a>
    </div>
</nav>

<div class="bg-booking-blue min-h-screen flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md bg-white rounded-xl shadow-xl p-8 animate-fade-up">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Create New Password</h1>
            <p class="text-gray-600 mt-2 text-sm">Choose a strong password to secure your DormFinder student account.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus
                    placeholder="you@example.com"
                    class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="Enter new password"
                    class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password-confirm" class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="Confirm new password"
                    class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
            </div>

            <button type="submit" class="w-full bg-booking-light-blue text-white font-semibold py-3 rounded hover:bg-blue-700 transition">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
