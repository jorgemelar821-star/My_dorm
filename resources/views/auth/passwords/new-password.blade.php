@extends('layouts.app')

@section('title', 'Set New Password - DormFinder.com')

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

    .animate-fade-up {
        animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    /* Password Strength Meter */
    .strength-meter {
        height: 4px;
        background-color: rgba(255,255,255,0.1);
        border-radius: 2px;
        margin-top: -12px;
        margin-bottom: 8px;
        overflow: hidden;
        display: flex;
    }
    .strength-meter-fill {
        height: 100%;
        width: 0;
        transition: all 0.3s ease;
    }
    .strength-text {
        font-size: 0.75rem;
        color: rgba(255,255,255,0.5);
        text-align: right;
        margin-bottom: 1rem;
    }
</style>

<div class="min-h-screen flex flex-col">
    <nav class="w-full px-6 py-4 flex justify-between items-center z-10">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-tight flex items-center gap-2">
            <i class="fas fa-building text-blue-400"></i> DormFinder<span class="text-blue-400">.com</span>
        </a>
    </nav>

    <div class="flex-grow flex items-center justify-center px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-md w-full space-y-8 glass-card p-8 rounded-2xl animate-fade-up">
            
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-500/20 mb-4">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Set New Password</h2>
                <p class="mt-2 text-sm text-gray-400">Choose a strong password to secure your account.</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('password.update-new') }}" method="POST">
                @csrf
                <div>
                    <div class="input-group">
                        <input id="password" name="password" type="password" required class="input-field" placeholder=" ">
                        <label for="password" class="floating-label">New Password</label>
                        <i class="fas fa-eye toggle-password" id="togglePassword1"></i>
                    </div>
                    
                    <div class="strength-meter">
                        <div class="strength-meter-fill" id="strengthFill"></div>
                    </div>
                    <div class="strength-text" id="strengthText">Enter password</div>

                    <div class="input-group">
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="input-field" placeholder=" ">
                        <label for="password_confirmation" class="floating-label">Confirm New Password</label>
                        <i class="fas fa-eye toggle-password" id="togglePassword2"></i>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white btn-gradient focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-slate-900">
                        Reset Password
                    </button>
                </div>
            </form>
            
        </div>
    </div>
</div>

<script>
    // Show/Hide Password
    const togglePassword1 = document.querySelector('#togglePassword1');
    const togglePassword2 = document.querySelector('#togglePassword2');
    const password = document.querySelector('#password');
    const confirmPassword = document.querySelector('#password_confirmation');

    function toggleVisibility(icon, input) {
        icon.addEventListener('click', function () {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    }

    toggleVisibility(togglePassword1, password);
    toggleVisibility(togglePassword2, confirmPassword);

    // Password Strength Meter
    const strengthFill = document.getElementById('strengthFill');
    const strengthText = document.getElementById('strengthText');

    password.addEventListener('input', function() {
        const val = password.value;
        let strength = 0;
        
        if (val.length >= 8) strength += 25;
        if (val.match(/[a-z]+/)) strength += 25;
        if (val.match(/[A-Z]+/)) strength += 25;
        if (val.match(/[0-9]+/)) strength += 25;
        if (val.match(/[$@#&!]+/)) strength += 25;

        if (val.length === 0) {
            strengthFill.style.width = '0%';
            strengthText.innerText = 'Enter password';
            return;
        }

        if (strength <= 25) {
            strengthFill.style.width = '25%';
            strengthFill.style.backgroundColor = '#ef4444'; // red
            strengthText.innerText = 'Weak - Must be at least 8 characters';
            strengthText.style.color = '#ef4444';
        } else if (strength <= 50) {
            strengthFill.style.width = '50%';
            strengthFill.style.backgroundColor = '#f59e0b'; // yellow
            strengthText.innerText = 'Fair - Add uppercase/numbers';
            strengthText.style.color = '#f59e0b';
        } else if (strength <= 75) {
            strengthFill.style.width = '75%';
            strengthFill.style.backgroundColor = '#3b82f6'; // blue
            strengthText.innerText = 'Good - Add special characters';
            strengthText.style.color = '#3b82f6';
        } else {
            strengthFill.style.width = '100%';
            strengthFill.style.backgroundColor = '#10b981'; // green
            strengthText.innerText = 'Strong';
            strengthText.style.color = '#10b981';
        }
    });
</script>
@endsection
