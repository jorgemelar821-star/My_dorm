<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    // Constructor removed to use route-based role middleware

    public function edit()
    {
        return view('owner.profile.edit', [
            'owner' => Auth::user(),
            'googleMapsApiKey' => config('services.google.maps_api_key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        try {
            /** @var \App\Models\User $owner */
            $owner = Auth::user();

            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $owner->id],
                'location' => ['required', 'string', 'max:255'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            ]);

            if ($request->hasFile('avatar')) {
                $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
            } else {
                unset($validated['avatar']);
            }

            $owner->update($validated);

            return redirect()->route('owner.profile.edit')->with('success', 'Profile updated successfully.');
        } catch (Throwable $exception) {
            Log::error('Profile update error: ' . $exception->getMessage(), ['exception' => $exception]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Could not update profile. Please try again.');
        }
    }
}
