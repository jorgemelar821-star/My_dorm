<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PasswordOtpController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.passwords.forgot');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);
        $email = $request->input('email');
        $key = 'send-otp:' . $request->ip();

        if ($this->hasTooManyAttempts($key, 3)) {
            return $this->sendRateLimitResponse($key, 'email');
        }

        RateLimiter::hit($key, 300);

        $user = User::where('email', $email)->first();
        if (!$user) {
            session(['otp_email' => $email]);
            return redirect()->route('password.verify-otp')
                ->with('status', 'If that email is registered, an OTP has been sent.');
        }

        $otp = $this->generateOtp();
        $this->storeOtpRecord($email, $otp);

        Mail::to($email)->send(new OtpMail($otp, $user->name));
        session(['otp_email' => $email]);

        return redirect()->route('password.verify-otp')
            ->with('status', 'A 6-digit code has been sent to your email.');
    }

    public function showVerifyOtp()
    {
        if (!session('otp_email')) {
            return redirect()->route('password.forgot');
        }
        return view('auth.passwords.verify-otp', ['email' => session('otp_email')]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate(['otp' => ['required', 'string', 'size:6', 'regex:/^[0-9]{6}$/']]);

        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('password.forgot')->with('error', 'Session expired. Please try again.');
        }

        $key = 'verify-otp:' . $email;
        if ($this->hasTooManyAttempts($key, 5)) {
            return $this->sendRateLimitResponse($key, 'otp');
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$record || $record->otp !== $request->input('otp')) {
            RateLimiter::hit($key, 600);
            return back()->withErrors(['otp' => 'Invalid code. Please try again.']);
        }

        if (Carbon::now()->isAfter($record->expires_at)) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('password.forgot')->with('error', 'Code expired. Please request a new one.');
        }

        $resetToken = bin2hex(random_bytes(32));
        DB::table('password_reset_tokens')->where('email', $email)->update([
            'token' => $resetToken,
            'otp'   => null,
        ]);

        RateLimiter::clear($key);
        session(['otp_verified' => true, 'reset_token' => $resetToken]);

        return redirect()->route('password.new');
    }

    public function resendOtp(): RedirectResponse
    {
        $email = session('otp_email');
        if (!$email) {
            return redirect()->route('password.forgot');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.forgot');
        }

        $otp = $this->generateOtp();
        $this->storeOtpRecord($email, $otp);

        Mail::to($email)->send(new OtpMail($otp, $user->name));

        return back()->with('status', 'A new OTP code has been sent to your email.');
    }

    public function showNewPasswordForm()
    {
        if (!session('otp_verified') || !session('otp_email')) {
            return redirect()->route('password.forgot');
        }
        return view('auth.passwords.new-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $email = session('otp_email');
        $resetToken = session('reset_token');

        if (!session('otp_verified') || !$email || !$resetToken) {
            return redirect()->route('password.forgot')->with('error', 'Session expired. Please try again.');
        }

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $resetToken)
            ->first();

        if (!$record) {
            return redirect()->route('password.forgot')->with('error', 'Invalid session. Please try again.');
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => $request->input('password')]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        session()->forget(['otp_email', 'otp_verified', 'reset_token']);

        Auth::login($user);

        $route = $user->isOwner() ? 'owner.dashboard' : 'student.dashboard';
        return redirect()->route($route)->with('success', 'Password reset successfully! Welcome back.');
    }

    private function generateOtp(): string
    {
        return str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function storeOtpRecord(string $email, string $otp): void
    {
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'otp'        => $otp,
                'token'      => '',
                'expires_at' => Carbon::now()->addMinutes(15),
                'created_at' => Carbon::now(),
            ]
        );
    }

    private function hasTooManyAttempts(string $key, int $maxAttempts): bool
    {
        return RateLimiter::tooManyAttempts($key, $maxAttempts);
    }

    private function sendRateLimitResponse(string $key, string $errorField): RedirectResponse
    {
        $seconds = RateLimiter::availableIn($key);
        return back()->withErrors([
            $errorField => "Too many attempts. Try again in {$seconds} seconds."
        ]);
    }
}
