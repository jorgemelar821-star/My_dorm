@extends('layouts.app')

@section('title', 'Add New Property - Owner Dashboard')

@section('content')



<!-- Page Banner -->
<div class="bg-linear-to-r from-blue-600 to-teal-500 text-white">
    <div class="max-w-4xl mx-auto px-4 py-6">

        <!-- Top row: nav links LEFT, profile RIGHT -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-5">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 transition">
                    <i class="fas fa-home text-xs"></i> Home
                </a>
                <a href="{{ route('student.search') }}"
                   class="flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 transition">
                    <i class="fas fa-search text-xs"></i> Search
                </a>
                <a href="{{ route('owner.properties.index') }}"
                   class="hidden sm:flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 transition">
                    <i class="fas fa-arrow-left text-xs"></i> My Properties
                </a>
            </div>

            <!-- Owner profile top-right -->
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <p class="text-white font-bold text-sm leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-white/70 text-xs">Property Owner</p>
                </div>
                <a href="{{ route('owner.profile.edit') }}" title="Edit Profile">
                    <div class="w-11 h-11 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-lg font-bold border-2 border-white/50 hover:bg-white/30 transition shrink-0">
                        {{ collect(explode(' ', Auth::user()->name))->map(fn($s) => strtoupper(substr($s,0,1)))->take(2)->join('') }}
                    </div>
                </a>
            </div>
        </div>

        <!-- Page title -->
        <div>
            <h1 class="text-3xl font-bold">Add New Property</h1>
            <p class="text-white/80 mt-1">List your dormitory for students to find</p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-4xl mx-auto px-4">


        <!-- Property Form -->
        <div class="bg-white p-5 rounded-lg shadow sm:p-8">
            <form action="{{ route('owner.properties.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Property Title -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Property Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        placeholder="e.g. Green View Student Dorm"
                        class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                        required>
                    @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Description *</label>
                    <textarea name="description" rows="4"
                        placeholder="Describe your property..."
                        class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                        required>{{ old('description') }}</textarea>
                    @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address & City -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Address *</label>
                        <input type="text" name="address" value="{{ old('address') }}"
                            placeholder="Street address"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            required>
                        @error('address')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}"
                            placeholder="e.g. Dhaka"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            required>
                        @error('city')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Price Per Month (BDT) *</label>
                    <input type="number" name="price_per_month" value="{{ old('price_per_month') }}"
                        placeholder="e.g. 8000"
                        class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                        required>
                    @error('price_per_month')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rooms, Beds, Bathrooms -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Rooms *</label>
                        <input type="number" name="rooms" value="{{ old('rooms', 1) }}" min="1"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Beds *</label>
                        <input type="number" name="beds" value="{{ old('beds', 1) }}" min="1"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Bathrooms *</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms', 1) }}" min="1"
                            class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                            required>
                    </div>
                </div>

                <!-- Property Type -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Property Type *</label>
                    <select name="property_type"
                        class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue"
                        required>
                        <option value="">Select Type</option>
                        <option value="shared_room" {{ old('property_type') == 'shared_room' ? 'selected' : '' }}>Shared Room</option>
                        <option value="single_room" {{ old('property_type') == 'single_room' ? 'selected' : '' }}>Single Room</option>
                        <option value="apartment" {{ old('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="hostel" {{ old('property_type') == 'hostel' ? 'selected' : '' }}>Hostel</option>
                    </select>
                    @error('property_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Amenities -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Amenities</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="wifi" class="accent-booking-light-blue">
                            <span>WiFi</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="ac" class="accent-booking-light-blue">
                            <span>Air Conditioning</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="heating" class="accent-booking-light-blue">
                            <span>Heating</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="kitchen" class="accent-booking-light-blue">
                            <span>Kitchen</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="laundry" class="accent-booking-light-blue">
                            <span>Laundry</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="parking" class="accent-booking-light-blue">
                            <span>Parking</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="security" class="accent-booking-light-blue">
                            <span>Security</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="gym" class="accent-booking-light-blue">
                            <span>Gym</span>
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="amenities[]" value="study_room" class="accent-booking-light-blue">
                            <span>Study Room</span>
                        </label>
                    </div>
                </div>

                <!-- Images -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Property Images</label>
                    <input type="file" id="imageInput" name="images[]" multiple accept="image/*"
                        class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                    <div id="imageWarning" class="hidden mt-2 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                        <div class="flex gap-2 text-amber-700 text-sm">
                            <i class="fas fa-exclamation-triangle mt-0.5"></i>
                            <div>
                                <p class="font-bold">Optimization Warning</p>
                                <p id="warningText">Some images are very large. We will automatically compress them, but smaller files upload much faster!</p>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-500 text-sm mt-1">Upload multiple images (max 5MB each). Recommended resolution: 1200x800px.</p>
                    @error('images.*')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="bg-booking-light-blue text-white font-bold py-3 px-6 rounded hover:bg-blue-700">
                        Create Property
                    </button>
                    <a href="{{ route('owner.properties.index') }}" class="bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded text-center hover:bg-gray-400">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const files = e.target.files;
    const warningDiv = document.getElementById('imageWarning');
    const warningText = document.getElementById('warningText');
    let showWarning = false;
    let issues = [];

    if (files.length === 0) {
        warningDiv.classList.add('hidden');
        return;
    }

    Array.from(files).forEach(file => {
        // Size check (> 2MB)
        if (file.size > 2 * 1024 * 1024) {
            showWarning = true;
            if (!issues.includes('large file size')) issues.push('large file size');
        }

        // Resolution check
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = new Image();
            img.onload = function() {
                if (this.width > 2000 || this.height > 2000) {
                    warningDiv.classList.remove('hidden');
                    warningText.innerText = "One or more images have a very high resolution (" + this.width + "x" + this.height + "). For faster uploads and better performance, try to use images under 2000px.";
                }
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });

    if (showWarning) {
        warningDiv.classList.remove('hidden');
    } else {
        warningDiv.classList.add('hidden');
    }
});
</script>
@endsection
