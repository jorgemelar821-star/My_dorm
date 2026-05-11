<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class GoogleController extends Controller
{
    /**
     * Redirect to Google for authentication.
     */
    public function redirectToGoogle(?string $role = null): RedirectResponse
    {
        if ($role && in_array($role, ['student', 'owner'], true)) {
            session(['google_signup_role' => $role]);
        }

        return Socialite::driver('google')->with(['prompt' => 'select_account'])->redirect();
    }

    /**
     * Handle Google callback after authentication.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = $this->findOrCreateUser($googleUser);

            Auth::login($user, true);

            $dashboardRoute = $user->isOwner() ? 'owner.dashboard' : 'student.dashboard';
            return redirect()->intended(route($dashboardRoute));
        } catch (\Exception $e) {
            // Log the error message with stack trace for better debugging
            Log::error('Google Auth Error: ' . $e->getMessage(), ['exception' => $e]);
            // Provide a user-friendly error flash message and redirect to login
            return redirect()->route('login')
                ->with('error', 'Google authentication failed. Please try again.');
        }
    }

    /**
     * Find existing user or create a new one from Google data.
     */
    private function findOrCreateUser(SocialiteUser $googleUser): User
    {
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            return $user;
        }

        $existingUser = User::where('email', $googleUser->getEmail())->first();

        if ($existingUser) {
            $existingUser->update([
                'google_id'   => $googleUser->getId(),
                'avatar'      => $googleUser->getAvatar(),
                'is_verified' => true,
            ]);

            return $existingUser;
        }

        $role = session('google_signup_role', 'student');
        session()->forget('google_signup_role');

        return User::create([
            'name'        => $googleUser->getName(),
            'email'       => $googleUser->getEmail(),
            'google_id'   => $googleUser->getId(),
            'avatar'      => $googleUser->getAvatar(),
            'password'    => uniqid(),
            'role'        => $role,
            'is_verified' => true,
            'is_active'   => true,
        ]);
    }
}
