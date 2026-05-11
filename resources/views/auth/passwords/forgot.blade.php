@extends('layouts.app')

@section('title', 'Forgot Password - DormFinder.com')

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

    .btn-gradient {
        background: linear-gradient(to right, #2563eb, #3b82f6);
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(to right, #1d4ed8, #2563eb);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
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
        <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
            <i class="fas fa-building text-blue-400"></i> DormFinder<span class="text-blue-400">.com</span>
        </a>
        <a href="{{ route('login') }}" class="text-white hover:text-blue-400 transition font-medium">Back to Sign In</a>
    </nav>

    <div class="flex-grow flex items-center justify-center px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-md w-full space-y-8 glass-card p-8 rounded-2xl animate-fade-up">
            
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-500/20 mb-4">
                    <i class="fas fa-key text-blue-400 text-xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Forgot Password?</h2>
                <p class="mt-2 text-sm text-gray-400">Enter your email and we'll send you a 6-digit verification code to reset your password.</p>
            </div>

            @if (session('error'))
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('password.send-otp') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div class="input-group">
                        <input id="email" name="email" type="email" autocomplete="email" required class="input-field" placeholder=" " value="{{ old('email') }}">
                        <label for="email" class="floating-label">Email address</label>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white btn-gradient focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-slate-900">
                        Send Verification Code
                    </button>
                </div>
            </form>
            
            <p class="mt-4 text-center text-sm text-gray-400">
                Remembered it? 
                <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:text-blue-300">Sign in here</a>
            </p>
        </div>
    </div>
</div>
@endsection
