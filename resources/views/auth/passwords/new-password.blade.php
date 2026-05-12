@extends('layouts.auth')

@section('title', 'Set New Password - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">lock_reset</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Set New Password</h2>
        <p class="mt-2 text-sm text-gray-500">Choose a strong password to secure your account.</p>
    </div>

    @if ($errors->any())
        <div class="auth-alert mb-5">{{ $errors->first() }}</div>
    @endif

    <form class="space-y-5" action="{{ route('password.update-new') }}" method="POST">
        @csrf

        <label class="relative block">
            <span class="auth-label">New Password</span>
            <input id="password" name="password" type="password" autocomplete="new-password" required class="auth-input pr-12" placeholder="Enter new password">
            <button type="button" class="toggle-password absolute bottom-3.5 right-4 text-gray-400 transition-colors hover:text-[#ee2e24]" data-target="password" aria-label="Show password">
                <span class="material-symbols-outlined text-[20px]">visibility</span>
            </button>
        </label>

        <div>
            <div class="strength-meter">
                <div class="strength-meter-fill" id="strengthFill"></div>
            </div>
            <div class="mt-1 text-right text-xs font-semibold text-gray-400" id="strengthText">Enter password</div>
        </div>

        <label class="relative block">
            <span class="auth-label">Confirm New Password</span>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="auth-input pr-12" placeholder="Repeat new password">
            <button type="button" class="toggle-password absolute bottom-3.5 right-4 text-gray-400 transition-colors hover:text-[#ee2e24]" data-target="password_confirmation" aria-label="Show password">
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
        const password = document.getElementById('password');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');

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

        password?.addEventListener('input', () => {
            const value = password.value;
            let score = 0;

            if (value.length >= 8) score += 25;
            if (/[a-z]/.test(value)) score += 20;
            if (/[A-Z]/.test(value)) score += 20;
            if (/[0-9]/.test(value)) score += 20;
            if (/[^A-Za-z0-9]/.test(value)) score += 15;

            if (!value) {
                strengthFill.style.width = '0%';
                strengthText.textContent = 'Enter password';
                strengthText.style.color = '#9ca3af';
                return;
            }

            const levels = score < 45
                ? { width: '35%', color: '#ee2e24', label: 'Weak' }
                : score < 75
                    ? { width: '68%', color: '#f59e0b', label: 'Good' }
                    : { width: '100%', color: '#10b981', label: 'Strong' };

            strengthFill.style.width = levels.width;
            strengthFill.style.backgroundColor = levels.color;
            strengthText.textContent = levels.label;
            strengthText.style.color = levels.color;
        });
    });
</script>
@endsection
