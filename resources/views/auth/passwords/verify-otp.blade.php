@extends('layouts.app')

@section('title', 'Verify Code - DormFinder.com')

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

    .otp-input {
        width: 3rem;
        height: 4rem;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 700;
        border-radius: 0.5rem;
        outline: none;
        transition: all 0.3s ease;
    }

    .otp-input:focus {
        border-color: #3b82f6;
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .btn-gradient {
        background: linear-gradient(to right, #2563eb, #3b82f6);
        transition: all 0.3s ease;
    }

    .btn-gradient:hover:not(:disabled) {
        background: linear-gradient(to right, #1d4ed8, #2563eb);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    }
    
    .btn-gradient:disabled {
        opacity: 0.6;
        cursor: not-allowed;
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
    </nav>

    <div class="flex-grow flex items-center justify-center px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-md w-full space-y-8 glass-card p-8 rounded-2xl animate-fade-up">
            
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-500/20 mb-4">
                    <i class="fas fa-envelope-open-text text-blue-400 text-xl"></i>
                </div>
                <h2 class="text-3xl font-extrabold text-white tracking-tight">Check your email</h2>
                <p class="mt-2 text-sm text-gray-400">We've sent a 6-digit code to <br><span class="text-white font-medium">{{ $email }}</span></p>
            </div>

            @if (session('status'))
            <div class="bg-green-500/10 border border-green-500/50 text-green-200 px-4 py-3 rounded-lg text-sm text-center">
                {{ session('status') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg text-sm text-center">
                {{ $errors->first() }}
            </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('password.check-otp') }}" method="POST" id="otpForm">
                @csrf
                <input type="hidden" name="otp" id="fullOtp">
                
                <div class="flex justify-center gap-2 sm:gap-3" id="otpInputs">
                    <input type="text" maxlength="1" class="otp-input" autofocus>
                    <input type="text" maxlength="1" class="otp-input">
                    <input type="text" maxlength="1" class="otp-input">
                    <input type="text" maxlength="1" class="otp-input">
                    <input type="text" maxlength="1" class="otp-input">
                    <input type="text" maxlength="1" class="otp-input">
                </div>

                <div>
                    <button type="submit" id="submitBtn" disabled class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white btn-gradient focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 focus:ring-offset-slate-900 mt-8">
                        Verify Code
                    </button>
                </div>
            </form>
            
            <div class="mt-6 text-center">
                <form action="{{ route('password.resend-otp') }}" method="POST" id="resendForm">
                    @csrf
                    <p class="text-sm text-gray-400">
                        Didn't receive the code? 
                        <button type="submit" id="resendBtn" class="font-medium text-blue-400 hover:text-blue-300 disabled:opacity-50 disabled:cursor-not-allowed">
                            Resend code
                        </button>
                        <span id="timer" class="text-gray-500 ml-1 hidden">(60s)</span>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll('.otp-input');
    const fullOtp = document.getElementById('fullOtp');
    const submitBtn = document.getElementById('submitBtn');

    inputs.forEach((input, index) => {
        // Only allow numbers
        input.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value !== '') {
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
            updateFullOtp();
        });

        // Handle backspace
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '') {
                if (index > 0) {
                    inputs[index - 1].focus();
                }
            }
        });

        // Handle paste
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            if (pastedData) {
                pastedData.split('').forEach((char, i) => {
                    if (inputs[i]) {
                        inputs[i].value = char;
                    }
                });
                const nextEmptyIndex = pastedData.length < 6 ? pastedData.length : 5;
                inputs[nextEmptyIndex].focus();
                updateFullOtp();
            }
        });
    });

    function updateFullOtp() {
        const val = Array.from(inputs).map(i => i.value).join('');
        fullOtp.value = val;
        submitBtn.disabled = val.length !== 6;
    }

    // Resend Timer logic
    const resendBtn = document.getElementById('resendBtn');
    const timerSpan = document.getElementById('timer');
    
    // Check local storage for last resend time
    const lastResend = localStorage.getItem('lastOtpResend');
    const now = new Date().getTime();
    
    if (lastResend && now - lastResend < 60000) {
        startTimer(Math.ceil((60000 - (now - lastResend)) / 1000));
    }

    document.getElementById('resendForm').addEventListener('submit', function() {
        localStorage.setItem('lastOtpResend', new Date().getTime());
    });

    function startTimer(seconds) {
        resendBtn.disabled = true;
        timerSpan.classList.remove('hidden');
        
        let timeLeft = seconds;
        const interval = setInterval(() => {
            timerSpan.innerText = `(${timeLeft}s)`;
            timeLeft--;
            
            if (timeLeft < 0) {
                clearInterval(interval);
                resendBtn.disabled = false;
                timerSpan.classList.add('hidden');
            }
        }, 1000);
    }
</script>
@endsection
