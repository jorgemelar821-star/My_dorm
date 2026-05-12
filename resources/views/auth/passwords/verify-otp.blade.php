@extends('layouts.auth')

@section('title', 'Verify Code - DormFinder.com')

@section('auth_nav_action')
    <a href="{{ route('password.forgot') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Change Email</a>
@endsection

@section('auth_form')
    <div class="mb-7 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_10px_24px_rgba(238,46,36,0.24)]">
            <span class="material-symbols-outlined">mark_email_read</span>
        </div>
        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Check Your Email</h2>
        <p class="mt-2 text-sm leading-relaxed text-gray-500">We sent a 6-digit code to <span class="font-bold text-gray-950">{{ $email }}</span>.</p>
    </div>

    @if (session('status'))
        <div class="auth-alert auth-alert-success mb-5 text-center">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-alert mb-5 text-center">{{ $errors->first() }}</div>
    @endif

    <form class="space-y-6" action="{{ route('password.check-otp') }}" method="POST" id="otpForm">
        @csrf
        <input type="hidden" name="otp" id="fullOtp">

        <div class="flex justify-center gap-2 sm:gap-3" id="otpInputs">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input" autofocus>
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input">
            <input type="text" inputmode="numeric" maxlength="1" class="otp-input">
        </div>

        <button type="submit" id="submitBtn" disabled class="auth-primary disabled:cursor-not-allowed disabled:opacity-60">
            <span class="material-symbols-outlined text-[18px]">verified</span>
            Verify Code
        </button>
    </form>

    <form action="{{ route('password.resend-otp') }}" method="POST" id="resendForm" class="mt-6 text-center">
        @csrf
        <p class="text-sm text-gray-500">
            Did not receive the code?
            <button type="submit" id="resendBtn" class="font-bold text-[#ee2e24] hover:underline disabled:cursor-not-allowed disabled:opacity-50">Resend code</button>
            <span id="timer" class="ml-1 hidden text-gray-400">(60s)</span>
        </p>
    </form>
@endsection

@section('auth_scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputs = document.querySelectorAll('.otp-input');
        const fullOtp = document.getElementById('fullOtp');
        const submitBtn = document.getElementById('submitBtn');
        const resendBtn = document.getElementById('resendBtn');
        const timerSpan = document.getElementById('timer');

        const updateFullOtp = () => {
            const value = Array.from(inputs).map((input) => input.value).join('');
            fullOtp.value = value;
            submitBtn.disabled = value.length !== 6;
        };

        inputs.forEach((input, index) => {
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value && index < inputs.length - 1) inputs[index + 1].focus();
                updateFullOtp();
            });

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Backspace' && !this.value && index > 0) inputs[index - 1].focus();
            });

            input.addEventListener('paste', function (event) {
                event.preventDefault();
                const pastedData = event.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
                pastedData.split('').forEach((char, pastedIndex) => {
                    if (inputs[pastedIndex]) inputs[pastedIndex].value = char;
                });
                inputs[Math.min(pastedData.length, 5)]?.focus();
                updateFullOtp();
            });
        });

        const startTimer = (seconds) => {
            resendBtn.disabled = true;
            timerSpan.classList.remove('hidden');
            let timeLeft = seconds;

            const interval = setInterval(() => {
                timerSpan.innerText = `(${timeLeft}s)`;
                timeLeft -= 1;

                if (timeLeft < 0) {
                    clearInterval(interval);
                    resendBtn.disabled = false;
                    timerSpan.classList.add('hidden');
                }
            }, 1000);
        };

        const lastResend = localStorage.getItem('lastOtpResend');
        const now = Date.now();
        if (lastResend && now - Number(lastResend) < 60000) {
            startTimer(Math.ceil((60000 - (now - Number(lastResend))) / 1000));
        }

        document.getElementById('resendForm')?.addEventListener('submit', () => {
            localStorage.setItem('lastOtpResend', String(Date.now()));
        });
    });
</script>
@endsection
