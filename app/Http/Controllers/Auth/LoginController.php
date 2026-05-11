<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $dashboardRoute = $user->isOwner() ? 'owner.dashboard' : 'student.dashboard';
            return redirect()->route($dashboardRoute);
        }
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $throttleKey = $this->getThrottleKey($request);

        if ($this->hasTooManyLoginAttempts($throttleKey)) {
            return $this->sendLockoutResponse($throttleKey, $request);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            /** @var User $user */
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact the administrator.',
                ])->withInput($request->only('email'));
            }

            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);

            $dashboardRoute = $user->isOwner() ? 'owner.dashboard' : 'student.dashboard';
            
            return redirect()->intended(route($dashboardRoute));
        }

        RateLimiter::hit($throttleKey, 60);

        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->withInput($request->only('email'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function getThrottleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }

    private function hasTooManyLoginAttempts(string $key): bool
    {
        return RateLimiter::tooManyAttempts($key, 5);
    }

    private function sendLockoutResponse(string $key, Request $request): RedirectResponse
    {
        $seconds = RateLimiter::availableIn($key);
        return back()->withErrors([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
        ])->withInput($request->only('email'));
    }
}
