@extends('layouts.app')

@section('title', 'Student Dashboard - DormFinder.com')

@section('content')


<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Student Dashboard</h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-3xl font-bold text-green-600">{{ $activeBookings }}</div>
                <div class="text-gray-600">Active Bookings</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-3xl font-bold text-orange-600">{{ $pendingBookings }}</div>
                <div class="text-gray-600">Pending Requests</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="text-3xl font-bold text-booking-blue">0</div>
                <div class="text-gray-600">Completed Stays</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('student.search') }}" class="btn-primary text-center">
                    <i class="fas fa-search"></i> Search Dorms
                </a>
                <a href="{{ route('student.bookings.index') }}" class="btn-primary text-center">
                    <i class="fas fa-calendar"></i> My Bookings
                </a>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Recent Bookings</h2>
            @if($recentBookings->count() > 0)
            <div class="overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Property</th>
                        <th class="text-left py-2">Price</th>
                        <th class="text-left py-2">Status</th>
                        <th class="text-left py-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr class="border-b">
                        <td class="py-3">{{ $booking->property->title }}</td>
                        <td class="py-3">৳{{ number_format($booking->total_price) }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 rounded text-sm 
                                        {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="py-3">{{ $booking->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            @else
            <p class="text-gray-600">No bookings yet. <a href="{{ route('student.search') }}" class="text-booking-light-blue">Search for dorms</a></p>
            @endif
        </div>
    </div>
</div>
@endsection
