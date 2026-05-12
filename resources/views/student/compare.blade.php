@extends('layouts.app')

@section('title', 'Compare Properties - DormFinder')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Compare Properties</h1>
            <p class="text-gray-600">Compare up to 4 properties side by side to find your perfect match</p>
        </div>

        <!-- Comparison Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px]">
                    <!-- Property Images -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50 w-48">Property</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <div class="relative h-32 mb-4">
                                @if($property->images && count($property->images) > 0)
                                <img src="{{ asset('storage/' . $property->images[0]) }}"
                                    alt="{{ $property->title }}"
                                    class="w-full h-full object-cover rounded-lg">
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-building text-4xl text-blue-300"></i>
                                </div>
                                @endif
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2">{{ $property->title }}</h3>
                            <p class="text-gray-500 text-sm">{{ $property->address }}, {{ $property->city }}</p>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Price -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Monthly Rent</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <span class="text-2xl font-bold text-booking-light-blue">৳{{ number_format($property->price_per_month) }}</span>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Rating -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Rating</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <=round($property->rating))
                                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                                        @elseif($i - 0.5 <= $property->rating)
                                            <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                            @else
                                            <i class="far fa-star text-yellow-400 text-sm"></i>
                                            @endif
                                            @endfor
                                </div>
                                <span class="text-gray-600 text-sm">{{ number_format($property->rating, 1) }}</span>
                            </div>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Property Type -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Property Type</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm capitalize">
                                {{ str_replace('_', ' ', $property->property_type) }}
                            </span>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Rooms & Beds -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Rooms & Beds</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <div class="text-sm text-gray-600">
                                <div>{{ $property->rooms }} Rooms</div>
                                <div>{{ $property->beds }} Beds</div>
                            </div>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Bathrooms -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Bathrooms</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <span class="text-gray-700">{{ $property->bathrooms }}</span>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Amenities -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Amenities</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <div class="flex flex-wrap gap-1 justify-center">
                                @if($property->amenities && count($property->amenities) > 0)
                                @foreach(array_slice($property->amenities, 0, 3) as $amenity)
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                    @if($amenity == 'wifi')
                                    <i class="fas fa-wifi"></i> WiFi
                                    @elseif($amenity == 'ac')
                                    <i class="fas fa-snowflake"></i> AC
                                    @elseif($amenity == 'parking')
                                    <i class="fas fa-car"></i> Parking
                                    @elseif($amenity == 'laundry')
                                    <i class="fas fa-tshirt"></i> Laundry
                                    @else
                                    {{ ucfirst($amenity) }}
                                    @endif
                                </span>
                                @endforeach
                                @if(count($property->amenities) > 3)
                                <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded">
                                    +{{ count($property->amenities) - 3 }} more
                                </span>
                                @endif
                                @else
                                <span class="text-gray-400 text-sm">None listed</span>
                                @endif
                            </div>
                        </td>
                        @endforeach
                    </tr>

                    <!-- Availability -->
                    <tr class="border-b border-gray-200">
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Availability</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            @if($property->is_available)
                            <span class="bg-green-500 text-white text-sm px-3 py-1 rounded-full">
                                <i class="fas fa-check-circle"></i> Available Now
                            </span>
                            @else
                            <span class="bg-red-500 text-white text-sm px-3 py-1 rounded-full">
                                <i class="fas fa-times-circle"></i> Not Available
                            </span>
                            @endif
                        </td>
                        @endforeach
                    </tr>

                    <!-- Action -->
                    <tr>
                        <td class="p-6 font-semibold text-gray-800 bg-gray-50">Action</td>
                        @foreach($properties as $property)
                        <td class="p-6 text-center">
                            <a href="{{ route('student.properties.show', $property) }}"
                                class="bg-booking-light-blue text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-700 transition inline-block">
                                View Details
                            </a>
                        </td>
                        @endforeach
                    </tr>
                </table>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-8 text-center">
            <a href="{{ route('student.search') }}"
                class="bg-gray-200 text-gray-700 font-semibold px-8 py-3 rounded-lg hover:bg-gray-300 transition inline-block">
                <i class="fas fa-arrow-left mr-2"></i> Back to Search
            </a>
        </div>
    </div>
</div>
@endsection
