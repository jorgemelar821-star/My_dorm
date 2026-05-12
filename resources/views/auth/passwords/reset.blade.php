@extends('layouts.auth')

@section('title', 'Reset Password - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">lock_reset</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Create New Password</h2>
        <p class="mt-2 text-sm text-gray-500">Choose a strong password to secure your DormFinder account.</p>
    </div>

    @if ($errors->any())
        <div class="auth-alert mb-5">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update-new') }}" class="space-y-5">
        @csrf

        <label class="relative block">
            <span class="auth-label">New Password</span>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Enter new password" class="auth-input pr-12">
            <button type="button" class="toggle-password absolute bottom-3.5 right-4 text-gray-400 transition-colors hover:text-[#ee2e24]" data-target="password" aria-label="Show password">
                <span class="material-symbols-outlined text-[20px]">visibility</span>
            </button>
        </label>

        <label class="relative block">
            <span class="auth-label">Confirm Password</span>
            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password" class="auth-input pr-12">
            <button type="button" class="toggle-password absolute bottom-3.5 right-4 text-gray-400 transition-colors hover:text-[#ee2e24]" data-target="password-confirm" aria-label="Show password">
                <span class="material-symbols-outlined text-[20px]">visibility</span>
            </button>
        </label>

        <button type="submit" class="auth-primary">
            <span class="material-symbols-outlined text-[18px]">done</span>
            Reset Password
        </button>
    </form>
@endsection

@section('auth_scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.toggle-password').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const icon = button.querySelector('.material-symbols-outlined');
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                icon.textContent = isHidden ? 'visibility_off' : 'visibility';
            });
        });
    });
</script>
@endsection
