@extends('layouts.auth')

@section('title', 'Confirm Password - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">shield_lock</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Confirm Your Password</h2>
        <p class="mt-2 text-sm text-gray-500">Please confirm your password before continuing.</p>
    </div>

    @if ($errors->any())
        <div class="auth-alert mb-5">{{ $errors->first() }}</div>
    @endif

    @if (Route::has('password.confirm'))
        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf
            <label class="block">
                <span class="auth-label">Password</span>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Enter your current password" class="auth-input">
            </label>

            <button type="submit" class="auth-primary">
                <span class="material-symbols-outlined text-[18px]">verified_user</span>
                Confirm Password
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="auth-primary">
            <span class="material-symbols-outlined text-[18px]">login</span>
            Sign In Again
        </a>
    @endif

    <p class="mt-6 text-center text-sm text-gray-500">
        Forgot password?
        <a href="{{ route('password.forgot') }}" class="font-bold text-[#ee2e24] hover:underline">Reset it here</a>
    </p>
@endsection
