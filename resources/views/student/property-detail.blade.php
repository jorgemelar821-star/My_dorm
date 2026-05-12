@extends('layouts.app')

@section('title', $property->title . ' - DormFinder.com')

@section('content')


<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    @if($property->images && count($property->images) > 0)
                    <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-64 object-cover sm:h-96">
                    @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500 text-xl sm:h-96">
                        No image available
                    </div>
                    @endif

                    <div class="p-6">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $property->title }}</h1>
                        <p class="text-gray-600 mb-4">{{ $property->address }}, {{ $property->city }}</p>
                        <div class="flex flex-wrap gap-3 mb-6">
                            <span class="px-3 py-1 bg-booking-light-blue text-white rounded-full">{{ ucfirst($property->property_type) }}</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full">{{ $property->rooms }} rooms</span>
                            <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full">৳{{ number_format($property->price_per_month) }}/month</span>
                            <span class="px-3 py-1 {{ $property->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-full">{{ $property->is_available ? 'Available' : 'Not Available' }}</span>
                        </div>
                        <div class="prose prose-sm text-gray-700 mb-6">
                            <p>{{ $property->description ?? 'No description provided for this property.' }}</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h2 class="font-semibold text-gray-800 mb-2">Amenities</h2>
                                <ul class="list-disc list-inside text-gray-700">
                                    @if($property->amenities && count($property->amenities) > 0)
                                    @foreach($property->amenities as $amenity)
                                    <li>{{ ucfirst($amenity) }}</li>
                                    @endforeach
                                    @else
                                    <li>Basic amenities only</li>
                                    @endif
                                </ul>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h2 class="font-semibold text-gray-800 mb-2">Owner</h2>
                                <p class="text-gray-700">{{ $property->owner->name ?? 'Owner not available' }}</p>
                                <p class="text-gray-700">{{ $property->owner->email ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Booking</h2>
                    <p class="text-gray-600 mb-4">Request a booking for this property with check-in and check-out dates.</p>

                    @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($property->is_available)
                    <form action="{{ route('student.bookings.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="property_id" value="{{ $property->id }}">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-in Date</label>
                            <input type="date" name="check_in_date" value="{{ old('check_in_date', now()->toDateString()) }}" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Check-out Date</label>
                            <input type="date" name="check_out_date" value="{{ old('check_out_date', now()->addDays(30)->toDateString()) }}" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                        </div>

                        <button type="submit" class="btn-primary w-full">Request Booking</button>
                    </form>
                    @else
                    <div class="bg-red-50 text-red-700 p-4 rounded">This property is currently unavailable for booking.</div>
                    @endif

                    <a href="{{ route('student.bookings.index') }}" class="btn-white w-full text-center mt-4 block">My Bookings</a>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Similar Properties</h2>
                    @if($similarProperties->count() > 0)
                    <div class="space-y-4">
                        @foreach($similarProperties as $similar)
                        <a href="{{ route('student.properties.show', $similar) }}" class="block p-4 border border-gray-200 rounded-lg hover:border-booking-light-blue transition">
                            <h3 class="text-lg font-semibold text-gray-800">{{ $similar->title }}</h3>
                            <p class="text-gray-600">{{ $similar->city }} • ৳{{ number_format($similar->price_per_month) }}/month</p>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <p class="text-gray-600">No similar properties found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
