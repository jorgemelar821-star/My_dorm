@extends('layouts.app')

@section('title', 'Edit Profile - Owner Dashboard')

@section('content')
<nav class="bg-booking-blue text-white px-4 py-3">
    <div class="max-w-7xl mx-auto flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
        <div class="text-2xl font-bold">DormFinder.com</div>
        <div class="flex flex-wrap items-center gap-3">
            <span class="w-full text-sm sm:w-auto">Welcome, {{ Auth::user()->name }}</span>
            <a href="{{ route('owner.dashboard') }}" class="btn-white">Dashboard</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-white">Sign out</button>
            </form>
        </div>
    </div>
</nav>

<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Edit Profile</h1>
            <p class="text-gray-600 mt-2">Update your account details and location settings.</p>
        </div>

        <div class="bg-white p-8 rounded-lg shadow">
            <form id="ownerProfileForm" action="{{ route('owner.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <x-ui.input label="Full Name" name="name" :value="$owner->name" required />
                <x-ui.input label="Phone Number" name="phone" type="tel" :value="$owner->phone" required />
                <x-ui.input label="Email" name="email" type="email" :value="$owner->email" required />

                <div class="mb-5">
                    <label for="location" class="block text-gray-700 font-bold mb-2">Location <span class="text-red-500">*</span></label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input
                            id="location"
                            name="location"
                            type="text"
                            value="{{ old('location', $owner->location) }}"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            placeholder="Type your address"
                            required
                        >
                        <x-ui.button type="button" variant="neutral" id="openMapModalBtn">Use Map</x-ui.button>
                    </div>
                    @error('location')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-500 text-sm mt-2" id="coordinatesPreview">
                        @if($owner->latitude && $owner->longitude)
                            Lat: {{ $owner->latitude }}, Lng: {{ $owner->longitude }}
                        @else
                            Coordinates will appear here after map selection.
                        @endif
                    </p>
                </div>

                <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $owner->latitude) }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $owner->longitude) }}">

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Profile Picture</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                    @if($owner->avatar)
                        <img src="{{ asset('storage/' . $owner->avatar) }}" alt="Profile picture" class="h-16 w-16 rounded-full mt-3 object-cover">
                    @endif
                    @error('avatar')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-ui.button type="submit" variant="primary" id="saveProfileBtn">Save Changes</x-ui.button>
                    <a href="{{ route('owner.dashboard') }}" class="bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded hover:bg-gray-400">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<x-ui.modal id="mapLocationModal" title="Pick Location on Map">
    <div class="space-y-3">
        <input id="mapSearchInput" type="text" placeholder="Search location..." class="w-full border border-gray-300 p-3 rounded">
        <div id="mapCanvas" class="w-full h-80 rounded border border-gray-200"></div>
        <p class="text-sm text-gray-600">Click on the map or search to select your location.</p>
        <div class="flex justify-end">
            <x-ui.button type="button" variant="primary" id="useSelectedLocationBtn">Use Selected Location</x-ui.button>
        </div>
    </div>
</x-ui.modal>

<div id="toastContainer" class="fixed top-5 right-5 z-50 space-y-2"></div>

<div
    id="profilePageData"
    data-map-api-key="{{ $googleMapsApiKey }}"
    data-success-message="{{ session('success') }}"
    data-error-message="{{ session('error') }}"
></div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js"></script>
<script src="{{ asset('js/owner-profile.js') }}"></script>
@endsection
