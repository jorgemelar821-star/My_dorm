@extends('layouts.app')

@section('title', 'My Properties - Owner Dashboard')

@section('content')



<!-- Page Banner -->
<div class="bg-linear-to-r from-blue-600 to-blue-400 text-white">
    <div class="max-w-7xl mx-auto px-4 py-6">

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
                <a href="{{ route('owner.dashboard') }}"
                   class="hidden sm:flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold bg-white/20 backdrop-blur-sm border border-white/30 text-white hover:bg-white/30 transition">
                    <i class="fas fa-th-large text-xs"></i> Dashboard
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

        <!-- Bottom row: page title + add button -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
            <div>
                <h1 class="text-3xl font-bold">My Properties</h1>
                <p class="text-white/80 mt-1">Manage your dormitory listings</p>
            </div>
            <a href="{{ route('owner.properties.create') }}"
               class="flex items-center gap-2 bg-white text-blue-600 font-bold py-2.5 px-6 rounded-full hover:bg-gray-50 transition shadow-md whitespace-nowrap">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Success Message -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <!-- Properties List -->
        @if($properties->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($properties as $property)
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <!-- Property Image -->
                <div class="w-full h-48 bg-gray-300 relative">
                    @if($property->images && count($property->images) > 0)
                    <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-gray-500">
                        <i class="fas fa-image text-4xl"></i>
                    </div>
                    @endif

                    <!-- Status Badge -->
                    <div class="absolute top-2 right-2">
                        @if($property->is_available)
                        <span class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Available</span>
                        @else
                        <span class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">Not Available</span>
                        @endif
                    </div>
                </div>

                <!-- Property Details -->
                <div class="p-4">
                    <h3 class="text-lg font-bold text-booking-blue mb-2">{{ $property->title }}</h3>
                    <p class="text-gray-600 text-sm mb-2">
                        <i class="fas fa-map-marker-alt"></i> {{ $property->address }}, {{ $property->city }}
                    </p>

                    <!-- Features -->
                    <div class="flex gap-4 text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-bed"></i> {{ $property->beds }} Beds</span>
                        <span><i class="fas fa-bath"></i> {{ $property->bathrooms }} Bath</span>
                        <span><i class="fas fa-home"></i> {{ $property->rooms }} Rooms</span>
                    </div>

                    <!-- Price -->
                    <p class="text-green-600 font-bold text-xl mb-4">
                        ৳{{ number_format($property->price_per_month) }}
                        <span class="text-sm text-gray-500 font-normal">/month</span>
                    </p>

                    <!-- Actions -->
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <a href="{{ route('owner.properties.edit', $property) }}" class="flex-1 bg-blue-500 text-white text-center py-2 rounded hover:bg-blue-600 text-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('owner.properties.destroy', $property) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-500 text-white py-2 rounded hover:bg-red-600 text-sm" onclick="return confirm('Are you sure you want to delete this property?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $properties->links() }}
        </div>
        @else
        <!-- No Properties Message -->
        <div class="bg-white p-12 rounded-lg shadow text-center">
            <div class="text-gray-400 text-6xl mb-4">
                <i class="fas fa-home"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No Properties Yet</h3>
            <p class="text-gray-600 mb-6">You haven't listed any properties. Start by adding your first dormitory!</p>
            <a href="{{ route('owner.properties.create') }}" class="bg-booking-light-blue text-white font-bold py-3 px-8 rounded hover:bg-blue-700 inline-block">
                <i class="fas fa-plus"></i> Add Your First Property
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
