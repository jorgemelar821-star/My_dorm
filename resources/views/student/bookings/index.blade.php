@extends('layouts.app')

@section('title', 'My Bookings - DormFinder.com')

@section('content')
<nav class="bg-booking-blue text-white px-4 py-3">
    <div class="max-w-7xl mx-auto flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
        <div class="text-2xl font-bold">DormFinder.com</div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('student.dashboard') }}" class="btn-white">Dashboard</a>
            <a href="{{ route('student.search') }}" class="btn-white">Search</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-white">Sign out</button>
            </form>
        </div>
    </div>
</nav>

<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">My Bookings</h1>
                <p class="text-gray-600 mt-2">View your booking requests and cancel pending reservations.</p>
            </div>
            <a href="{{ route('student.search') }}" class="btn-primary">Search More Dorms</a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">{{ session('error') }}</div>
        @endif

        @if($bookings->count() > 0)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Property</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Owner</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Dates</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($bookings as $booking)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('student.properties.show', $booking->property) }}" class="font-medium text-booking-blue hover:underline">{{ $booking->property->title }}</a>
                            <div class="text-sm text-gray-500">{{ $booking->property->city }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-700">{{ $booking->owner->name ?? 'Owner' }}</div>
                            <div class="text-sm text-gray-500">{{ $booking->owner->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ $booking->check_in_date->format('M d, Y') }} - {{ $booking->check_out_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">৳{{ number_format($booking->total_price, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : ($booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @if($booking->status === 'pending')
                            <form action="{{ route('student.bookings.cancel', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800">Cancel</button>
                            </form>
                            @else
                            <span class="text-gray-500">—</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
        @else
        <div class="bg-white p-8 rounded-lg shadow text-center">
            <h2 class="text-xl font-bold text-gray-800 mb-3">No bookings yet</h2>
            <p class="text-gray-600 mb-6">Start by booking a dorm from the search page.</p>
            <a href="{{ route('student.search') }}" class="btn-primary">Search Dorms</a>
        </div>
        @endif
    </div>
</div>
@endsection
