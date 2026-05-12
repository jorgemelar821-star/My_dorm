@extends('layouts.landing')

@section('content')
<style>
    .auth-page {
        min-height: 100vh;
        background: linear-gradient(180deg, #fdeaea 0%, #fff7f7 42%, #ffffff 100%);
        color: #111827;
    }

    .auth-nav {
        border-bottom: 1px solid rgba(17, 24, 39, 0.06);
        background: rgba(255, 255, 255, 0.88);
        -webkit-backdrop-filter: blur(14px);
        backdrop-filter: blur(14px);
    }

    .auth-panel,
    .auth-stat {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(17, 24, 39, 0.08);
        box-shadow: 0 24px 60px rgba(17, 24, 39, 0.1);
        -webkit-backdrop-filter: blur(14px);
        backdrop-filter: blur(14px);
    }

    .auth-input {
        width: 100%;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        background: #ffffff;
        color: #111827;
        padding: 0.95rem 1rem;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .auth-input:focus {
        border-color: #ee2e24;
        box-shadow: 0 0 0 4px rgba(238, 46, 36, 0.1);
        background: #fffafa;
    }

    .auth-label {
        margin-bottom: 0.5rem;
        display: block;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #6b7280;
    }

    .auth-primary {
        display: inline-flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border-radius: 999px;
        background: #ee2e24;
        padding: 0.9rem 1.25rem;
        font-size: 0.875rem;
        font-weight: 800;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(238, 46, 36, 0.24);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .auth-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(238, 46, 36, 0.28);
    }

    .auth-secondary {
        display: inline-flex;
        width: 100%;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        padding: 0.85rem 1rem;
        font-size: 0.875rem;
        font-weight: 800;
        color: #1f2937;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .auth-secondary:hover {
        border-color: rgba(238, 46, 36, 0.35);
        background: #fff7f7;
    }

    .auth-alert {
        border-radius: 0.5rem;
        border: 1px solid #fecaca;
        background: #fef2f2;
        padding: 0.9rem 1rem;
        font-size: 0.875rem;
        color: #b91c1c;
    }

    .auth-alert-success {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .auth-fade-up {
        animation: authFadeUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .strength-meter {
        height: 4px;
        overflow: hidden;
        border-radius: 999px;
        background: #f3f4f6;
    }

    .strength-meter-fill {
        height: 100%;
        width: 0;
        transition: width 0.25s ease, background-color 0.25s ease;
    }

    .role-card {
        border: 1px solid #e5e7eb;
        background: #ffffff;
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .role-card:hover {
        border-color: rgba(238, 46, 36, 0.35);
        transform: translateY(-1px);
    }

    .role-input:checked + .role-card {
        border-color: #ee2e24;
        background: rgba(238, 46, 36, 0.07);
        box-shadow: 0 0 0 3px rgba(238, 46, 36, 0.1);
    }

    .role-input:checked + .role-card .role-icon {
        background: #ee2e24;
        color: #ffffff;
    }

    .otp-input {
        height: 4rem;
        width: 3rem;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 800;
        color: #111827;
        outline: none;
    }

    .otp-input:focus {
        border-color: #ee2e24;
        box-shadow: 0 0 0 4px rgba(238, 46, 36, 0.1);
    }

    .dark .auth-page {
        background: linear-gradient(180deg, #1f2937 0%, #111827 56%, #0f172a 100%);
        color: #f9fafb;
    }

    .dark .auth-nav,
    .dark .auth-panel,
    .dark .auth-stat {
        background: rgba(17, 24, 39, 0.9);
        border-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
    }

    .dark .auth-input,
    .dark .auth-secondary,
    .dark .role-card,
    .dark .otp-input {
        border-color: rgba(255, 255, 255, 0.12);
        background: rgba(31, 41, 55, 0.92);
        color: #f9fafb;
    }

    .dark .auth-input:focus,
    .dark .otp-input:focus {
        background: rgba(31, 41, 55, 1);
    }

    .dark .auth-label,
    .dark .auth-page .text-gray-500,
    .dark .auth-page .text-gray-600 {
        color: #d1d5db !important;
    }

    .dark .auth-page .text-gray-950,
    .dark .auth-page .text-gray-900,
    .dark .auth-page .text-gray-800 {
        color: #f9fafb !important;
    }

    @keyframes authFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="auth-page">
    <nav class="auth-nav sticky top-0 z-50">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-10">
            <a href="{{ route('home') }}" class="text-lg font-extrabold tracking-tight text-[#ee2e24]">
                DormFinder
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a class="text-gray-600 transition-colors hover:text-[#ee2e24]" href="{{ route('student.search') }}">Find Housing</a>
                <a class="text-gray-600 transition-colors hover:text-[#ee2e24]" href="{{ route('register', ['role' => 'owner']) }}">List Property</a>
                <a class="text-gray-600 transition-colors hover:text-[#ee2e24]" href="{{ route('pricing') }}">Pricing</a>
            </div>

            <div class="flex items-center gap-3">
                <button id="authThemeToggle" type="button" class="flex h-9 w-9 items-center justify-center rounded-full text-gray-700 transition-colors hover:bg-gray-100 hover:text-[#ee2e24]" aria-label="Toggle theme">
                    <span id="authThemeIcon" class="material-symbols-outlined text-[20px]">light_mode</span>
                </button>
                @hasSection('auth_nav_action')
                    @yield('auth_nav_action')
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign In</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="mx-auto grid min-h-[calc(100vh-4rem)] max-w-7xl gap-8 px-5 py-8 lg:grid-cols-[1fr_480px] lg:items-center lg:px-10 lg:py-14">
        <section class="auth-fade-up hidden lg:block">
            @hasSection('auth_aside')
                @yield('auth_aside')
            @else
                <p class="mb-4 inline-flex rounded-full border border-[#ee2e24]/15 bg-white/70 px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-[#ee2e24]">
                    Student-only zones
                </p>
                <h1 class="max-w-2xl text-5xl font-extrabold leading-tight tracking-normal text-gray-950">
                    Verified dorm discovery with the new DormFinder experience.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-gray-600">
                    Search homes, save favorites, book faster, or publish listings for university communities across Bangladesh.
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
            @endif
        </section>

        <section class="auth-panel auth-fade-up rounded-lg p-6 sm:p-8">
            @yield('auth_form')
        </section>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const icon = document.getElementById('authThemeIcon');
        const syncIcon = () => {
            if (icon) icon.textContent = document.documentElement.classList.contains('dark') ? 'dark_mode' : 'light_mode';
        };

        document.getElementById('authThemeToggle')?.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncIcon();
        });

        syncIcon();
    });
</script>

@yield('auth_scripts')
@endsection
