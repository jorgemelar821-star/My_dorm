@extends('layouts.auth')

@section('title', 'Forgot Password - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Back to Sign In</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">key</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Reset Your Password</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Enter your account email and we will send a verification code.</p>
    </div>

    @if (session('status'))
        <div class="auth-alert auth-alert-success mb-5">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-alert mb-5">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.send-otp') }}" class="space-y-5">
        @csrf
        <label class="block">
            <span class="auth-label">Email Address</span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com" class="auth-input">
        </label>

        <button type="submit" class="auth-primary">
            <span class="material-symbols-outlined text-[18px]">mail</span>
            Send Verification Code
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Remembered it?
        <a href="{{ route('login') }}" class="font-bold text-[#ee2e24] hover:underline">Sign in here</a>
    </p>
@endsection
