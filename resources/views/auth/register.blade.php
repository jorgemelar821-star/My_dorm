@extends('layouts.auth')

@section('title', 'Create Account - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
@endsection

@section('auth_aside')
    <p class="mb-4 inline-flex rounded-full border border-[#ee2e24]/15 bg-white/70 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-[#ee2e24]">
        Student-only zones
    </p>
    <h1 class="max-w-2xl text-5xl font-extrabold leading-tight tracking-normal text-gray-950">
        Start with verified dorms and owner-ready listing tools.
    </h1>
    <p class="mt-6 max-w-xl text-base leading-relaxed text-gray-600">
        Create a student account to save homes and book faster, or join as a property owner to publish listings for university communities across Bangladesh.
    </p>
    <div class="mt-10 grid max-w-2xl grid-cols-3 gap-4">
        <div class="auth-stat rounded-lg p-5">
            <p class="text-2xl font-extrabold text-[#ee2e24]">15k+</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-gray-500">Listings</p>
        </div>
        <div class="auth-stat rounded-lg p-5">
            <p class="text-2xl font-extrabold text-gray-950">85+</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-gray-500">Institutes</p>
        </div>
        <div class="auth-stat rounded-lg p-5">
            <p class="text-2xl font-extrabold text-gray-950">24/7</p>
            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.12em] text-gray-500">Support</p>
        </div>
    </div>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">person_add</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Create Account</h2>
        <p class="mt-2 text-sm text-gray-500">Join DormFinder today</p>
    </div>

    @if ($errors->any())
        <div class="auth-alert mb-5">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <label class="cursor-pointer">
                <input type="radio" name="role" value="student" class="role-input sr-only" {{ old('role', request('role')) !== 'owner' ? 'checked' : '' }} required>
                <span class="role-card block rounded-lg p-4 text-center">
                    <span class="role-icon mx-auto mb-3 flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">school</span>
                    </span>
                    <span class="block text-sm font-extrabold text-gray-950">Student</span>
                    <span class="mt-1 block text-xs text-gray-500">Looking for a dorm</span>
                </span>
            </label>

            <label class="cursor-pointer">
                <input type="radio" name="role" value="owner" class="role-input sr-only" {{ old('role', request('role')) === 'owner' ? 'checked' : '' }} required>
                <span class="role-card block rounded-lg p-4 text-center">
                    <span class="role-icon mx-auto mb-3 flex h-9 w-9 items-center justify-center rounded-full bg-gray-100 text-gray-500 transition-colors">
                        <span class="material-symbols-outlined text-[20px]">home_work</span>
                    </span>
                    <span class="block text-sm font-extrabold text-gray-950">Property Owner</span>
                    <span class="mt-1 block text-xs text-gray-500">Listing a property</span>
                </span>
            </label>
        </div>

        <label class="block">
            <span class="auth-label">Full Name</span>
            <input id="name" name="name" type="text" autocomplete="name" required class="auth-input" placeholder="Enter your full name" value="{{ old('name') }}">
        </label>

        <label class="relative block">
            <span class="auth-label">Email Address</span>
            <input id="email" name="email" type="email" autocomplete="email" required class="auth-input pr-12" placeholder="you@example.com" value="{{ old('email') }}">
            <span id="emailIcon" class="material-symbols-outlined pointer-events-none absolute bottom-3.5 right-4 hidden text-[20px]"></span>
        </label>

        <label class="relative block">
            <span class="auth-label">Password</span>
            <input id="password" name="password" type="password" autocomplete="new-password" required class="auth-input pr-12" placeholder="Create a password">
            <button type="button" id="togglePassword" class="absolute bottom-3.5 right-4 text-gray-400 transition-colors hover:text-[#ee2e24]" aria-label="Show password">
                <span id="passwordToggleIcon" class="material-symbols-outlined text-[20px]">visibility</span>
            </button>
        </label>

        <div>
            <div class="strength-meter">
                <div class="strength-meter-fill" id="strengthFill"></div>
            </div>
            <div class="mt-1 text-right text-xs font-semibold text-gray-400" id="strengthText">Enter password</div>
        </div>

        <label class="block">
            <span class="auth-label">Confirm Password</span>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="auth-input" placeholder="Repeat password">
        </label>

        <button type="submit" class="auth-primary">
            <span class="material-symbols-outlined text-[18px]">login</span>
            Create Account
        </button>
    </form>

    <div class="my-6 flex items-center gap-3">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs font-semibold uppercase tracking-[0.12em] text-gray-400">Or register with</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <button type="button" onclick="handleGoogleSignup()" class="auth-secondary">
        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-gray-950 text-xs font-extrabold text-white">G</span>
        Sign up with Google
    </button>

    <p class="mt-6 text-center text-sm text-gray-500">
        Already have an account?
        <a href="{{ route('login') }}" class="font-bold text-[#ee2e24] hover:underline">Sign in here</a>
    </p>
@endsection

@section('auth_scripts')
<script>
    function handleGoogleSignup() {
        const selectedRole = document.querySelector('input[name="role"]:checked')?.value || 'student';
        window.location.href = "{{ url('/auth/google') }}/" + selectedRole;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const togglePassword = document.getElementById('togglePassword');
        const toggleIcon = document.getElementById('passwordToggleIcon');
        const password = document.getElementById('password');
        const emailInput = document.getElementById('email');
        const emailIcon = document.getElementById('emailIcon');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        togglePassword?.addEventListener('click', () => {
            const isHidden = password.type === 'password';
            password.type = isHidden ? 'text' : 'password';
            togglePassword.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
        });

        emailInput?.addEventListener('input', () => {
            if (!emailInput.value) {
                emailIcon.className = 'material-symbols-outlined pointer-events-none absolute bottom-3.5 right-4 hidden text-[20px]';
                emailIcon.textContent = '';
                return;
            }

            const valid = emailRegex.test(emailInput.value);
            emailIcon.className = 'material-symbols-outlined pointer-events-none absolute bottom-3.5 right-4 text-[20px] ' + (valid ? 'text-emerald-500' : 'text-[#ee2e24]');
            emailIcon.textContent = valid ? 'check_circle' : 'error';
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
