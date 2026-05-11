@extends('layouts.app')

@section('title', 'Forgot Password - DormFinder.com')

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
            <h1 class="text-2xl font-bold text-gray-800">Forgot Your Password?</h1>
            <p class="text-gray-600 mt-2 text-sm">Enter your student account email and we will send a reset link.</p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-700 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                    placeholder="you@example.com"
                    class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-booking-light-blue text-white font-semibold py-3 rounded hover:bg-blue-700 transition">
                Send Password Reset Link
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Remembered it?
            <a href="{{ route('login') }}" class="text-booking-light-blue hover:underline">Sign in here</a>
        </p>
    </div>
</div>
@endsection
