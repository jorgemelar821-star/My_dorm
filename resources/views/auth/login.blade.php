@extends('layouts.app')

@section('title', 'Sign In - DormFinder.com')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
        min-height: 100vh;
        margin: 0;
        font-family: 'Inter', sans-serif;
    }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .input-group {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .input-field {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 1rem 1rem 0.5rem 1rem;
        border-radius: 0.5rem;
        outline: none;
        transition: all 0.3s ease;
    }

    .input-field:focus {
        border-color: #3b82f6;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .floating-label {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
        transition: all 0.2s ease;
        pointer-events: none;
        font-size: 1rem;
    }

    .input-field:focus ~ .floating-label,
    .input-field:not(:placeholder-shown) ~ .floating-label {
        top: 0.25rem;
        transform: translateY(0);
        font-size: 0.75rem;
        color: #3b82f6;
    }

    .validation-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .validation-icon.show {
        opacity: 1;
    }

    .toggle-password {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .toggle-password:hover {
        color: white;
    }

    .btn-gradient {
        background: linear-gradient(to right, #2563eb, #3b82f6);
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(to right, #1d4ed8, #2563eb);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    }

    .social-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        transition: all 0.3s ease;
    }

    .social-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .animate-fade-up {
        animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="min-h-screen flex flex-col">
    <nav class="w-full px-6 py-4 flex justify-between items-center z-10">
        <a href="{{ route('home') }}" class="inline-block">
            <img src="{{ asset('images/logo.svg') }}" alt="DormFinder Logo" class="h-12 w-auto">
        </a>
        <a href="{{ route('register') }}" class="text-white hover:text-blue-400 transition font-medium">Create Account</a>
    </nav>

    <div class="grow flex items-center justify-center px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-md w-full space-y-8 glass-card p-8 rounded-2xl animate-fade-up">
            
            <div class="text-center">
                <h2 class="mt-2 text-3xl font-extrabold text-white tracking-tight">Welcome back</h2>
                <p class="mt-2 text-sm text-gray-400">Sign in to your account to continue</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    
                    <div class="input-group">
                        <input id="email" name="email" type="email" autocomplete="email" required class="input-field" placeholder=" " value="{{ old('email') }}">
                        <label for="email" class="floating-label">Email address</label>
                        <i id="email-icon" class="fas fa-check-circle text-green-400 validation-icon"></i>
                    </div>

                    <div class="input-group">
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="input-field" placeholder=" ">
                        <label for="password" class="floating-label">Password</label>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>

                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-600 bg-gray-700 text-blue-500 focus:ring-blue-500 focus:ring-offset-gray-900" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember_me" class="ml-2 block text-sm text-gray-300 cursor-pointer">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="{{ route('password.forgot') }}" class="font-medium text-blue-400 hover:text-blue-300 transition">
                            Forgot password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white btn-gradient focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-slate-900">
                        Sign in
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-600"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-transparent text-gray-400" style="background-color: #172a46;">Or continue with</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 social-btn py-3 px-4 rounded-lg font-medium text-sm">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
                        Sign in with Google
                    </a>
                </div>
            </div>
            
            <p class="mt-4 text-center text-sm text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-medium text-blue-400 hover:text-blue-300">Register here</a>
            </p>
        </div>
    </div>
</div>

<script>
    // Show/Hide Password
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye-slash');
    });

    // Live Email Validation
    const emailInput = document.querySelector('#email');
    const emailIcon = document.querySelector('#email-icon');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    emailInput.addEventListener('input', function() {
        if (this.value.length === 0) {
            emailIcon.classList.remove('show');
            return;
        }

        if (emailRegex.test(this.value)) {
            emailIcon.className = 'fas fa-check-circle text-green-400 validation-icon show';
        } else {
            emailIcon.className = 'fas fa-times-circle text-red-400 validation-icon show';
        }
    });
</script>
@endsection