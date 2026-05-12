@extends('layouts.auth')

@section('title', 'Verify Email - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">mark_email_read</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Verify Your Email</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">Please check your inbox for a verification link before continuing.</p>
    </div>

    @if (session('resent'))
        <div class="auth-alert auth-alert-success mb-5">A fresh verification link has been sent to your email address.</div>
    @endif

    @if (Route::has('verification.resend'))
        <form method="POST" action="{{ route('verification.resend') }}" class="space-y-5">
            @csrf
            <button type="submit" class="auth-primary">
                <span class="material-symbols-outlined text-[18px]">outgoing_mail</span>
                Resend Verification Link
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="auth-primary">
            <span class="material-symbols-outlined text-[18px]">login</span>
            Back to Sign In
        </a>
    @endif
@endsection
