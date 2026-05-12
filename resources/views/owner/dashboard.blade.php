@extends('layouts.app')

@section('title', 'Owner Dashboard - DormFinder.com')

@section('content')


<style>
    .gradient-banner {
        background: linear-gradient(90deg, #10B981 0%, #06B6D4 50%, #8B5CF6 100%);
    }
    .gradient-cta {
        background: linear-gradient(135deg, #10B981 0%, #0EA5E9 100%);
    }
</style>

<div class="bg-gray-50 min-h-screen pb-10">
    <div class="max-w-7xl mx-auto px-4 pt-6">

        <!-- Welcome Banner -->
        <div class="rounded-2xl p-6 md:p-8 text-white mb-8 shadow-lg relative overflow-hidden gradient-banner">

            <!-- Top Bar Nav -->
            <div class="flex flex-wrap justify-start items-center gap-4 mb-8 relative z-10">
                <a href="{{ route('home') }}"
                   class="px-5 py-2 rounded-lg text-sm font-bold bg-white text-booking-blue hover:bg-gray-100 transition shadow-md">
                    Home
                </a>
                <a href="{{ route('student.search') }}"
                   class="px-5 py-2 rounded-lg text-sm font-bold bg-white text-booking-blue hover:bg-gray-100 transition shadow-md">
                    Search
                </a>
                <a href="{{ route('owner.properties.create') }}"
                   class="px-5 py-2 rounded-lg text-sm font-bold bg-booking-blue text-white hover:bg-blue-800 transition shadow-md border border-white/20">
                    List your property
                </a>
            </div>

            <!-- Bottom row: welcome text LEFT, action buttons RIGHT -->
            <div class="flex flex-col md:flex-row justify-between items-end relative z-10 gap-4">
                <div>
                    <h1 class="text-3xl font-bold">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                    <p class="text-white/80 mt-1">Property Owner Dashboard</p>
                </div>
                <div class="flex gap-3 w-full md:w-auto">
                    <a href="{{ route('owner.profile.edit') }}" class="bg-white/20 backdrop-blur-sm border border-white/30 text-white px-6 py-2.5 rounded-full font-bold hover:bg-white/30 transition flex items-center justify-center gap-2 flex-1 md:flex-none">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                </div>
            </div>
        </div>

        <!-- 5 Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <div class="text-blue-500 mb-3"><i class="fas fa-home text-2xl"></i></div>
                <div class="text-3xl font-bold text-gray-900">{{ $propertiesCount }}</div>
                <div class="text-gray-500 text-sm mt-1">Active Listings</div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <div class="text-green-500 mb-3"><i class="fas fa-users text-2xl"></i></div>
                <div class="text-3xl font-bold text-gray-900">{{ $activeBookingsCount }}</div>
                <div class="text-gray-500 text-sm mt-1">Total Bookings</div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <div class="text-purple-500 mb-3"><i class="fas fa-eye text-2xl"></i></div>
                <div class="text-3xl font-bold text-gray-900">{{ $totalViews }}</div>
                <div class="text-gray-500 text-sm mt-1">Total Views</div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <div class="text-orange-500 mb-3"><i class="fas fa-dollar-sign text-2xl"></i></div>
                <div class="text-3xl font-bold text-gray-900">৳{{ $revenue >= 1000 ? number_format($revenue / 1000, 1) . 'k' : number_format($revenue) }}</div>
                <div class="text-gray-500 text-sm mt-1">Revenue</div>
            </div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col">
                <div class="text-pink-500 mb-3"><i class="far fa-comment-alt text-2xl"></i></div>
                <div class="text-3xl font-bold text-gray-900">{{ $newMessagesCount }}</div>
                <div class="text-gray-500 text-sm mt-1">New Messages</div>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Left Column (My Listings & Recent Bookings) -->
            <div class="lg:w-2/3 flex flex-col gap-8">
                
                <!-- My Listings -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-900">My Listings</h2>
                        <a href="{{ route('owner.properties.create') }}" class="text-green-500 font-semibold flex items-center gap-1 hover:text-green-600">
                            <i class="fas fa-plus-circle"></i> Add New
                        </a>
                    </div>
                    
                    <div class="flex flex-col gap-4">
                        @forelse($myProperties as $property)
                        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-6 items-center">
                            <div class="w-full sm:w-48 h-32 rounded-xl overflow-hidden shrink-0 bg-gray-100">
                                <img src="{{ $property->first_image }}" class="w-full h-full object-cover" loading="lazy" alt="{{ $property->title }}">
                            </div>
                            
                            <div class="grow w-full">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 line-clamp-1">{{ $property->title }}</h3>
                                        <p class="text-gray-500 text-sm flex items-center gap-1"><i class="fas fa-map-marker-alt text-gray-400"></i> {{ trim(collect(explode(',', $property->address))->last()) ?: $property->city }}</p>
                                    </div>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200 shadow-sm shrink-0">
                                        {{ $property->is_available ? 'active' : 'inactive' }}
                                    </span>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-2 my-4 text-sm sm:grid-cols-4">
                                    <div>
                                        <div class="text-gray-500 text-xs">Price</div>
                                        <div class="font-bold text-gray-900">৳{{ number_format($property->price_per_month) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-xs">Bookings</div>
                                        <div class="font-bold text-gray-900">{{ $property->bookings()->where('status','confirmed')->count() }}</div>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-xs">Views</div>
                                        <div class="font-bold text-gray-900">{{ number_format($property->views_count) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-gray-500 text-xs">Rating</div>
                                        <div class="font-bold text-gray-900 flex items-center gap-1"><i class="fas fa-star text-yellow-400"></i> {{ number_format($property->rating ?? 0, 1) }} <span class="text-gray-400 text-xs">({{ $property->reviews_count }})</span></div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col gap-3 mt-2 sm:flex-row">
                                    <a href="{{ route('student.properties.show', $property) }}" class="flex-1 py-2 rounded-full border-2 border-blue-500 text-blue-600 font-semibold text-center hover:bg-blue-50 transition">View Listing</a>
                                    <a href="{{ route('owner.properties.edit', $property) }}" class="flex-1 py-2 rounded-full bg-linear-to-r from-blue-500 to-teal-400 text-white font-semibold text-center hover:opacity-90 transition">Edit</a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="bg-white rounded-2xl p-8 text-center border border-gray-100">
                            <i class="fas fa-home text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 mb-4">You haven't listed any properties yet.</p>
                            <a href="{{ route('owner.properties.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-full font-bold">Add Your First Listing</a>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent Bookings</h2>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        @if($recentBookings->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse min-w-[600px]">
                                <thead>
                                    <tr class="bg-white border-b border-gray-100">
                                        <th class="py-4 px-6 text-sm font-bold text-gray-800">Student</th>
                                        <th class="py-4 px-6 text-sm font-bold text-gray-800">Property</th>
                                        <th class="py-4 px-6 text-sm font-bold text-gray-800">Check-in</th>
                                        <th class="py-4 px-6 text-sm font-bold text-gray-800">Amount</th>
                                        <th class="py-4 px-6 text-sm font-bold text-gray-800">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                                        <td class="py-4 px-6">
                                            <div class="font-bold text-gray-900">{{ $booking->student->name ?? 'Deleted User' }}</div>
                                            <div class="text-xs text-gray-500">{{ $booking->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td class="py-4 px-6 text-sm text-gray-700">{{ $booking->property->title ?? 'Deleted Property' }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-700">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('F j, Y') }}</td>
                                        <td class="py-4 px-6 font-bold text-green-600">৳{{ number_format($booking->total_price) }}</td>
                                        <td class="py-4 px-6">
                                            @if($booking->status === 'confirmed')
                                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200 shadow-sm">confirmed</span>
                                            @elseif($booking->status === 'pending')
                                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold border border-yellow-200 shadow-sm">pending</span>
                                            @else
                                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold border border-red-200 shadow-sm">{{ $booking->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="p-8 text-center text-gray-500">No bookings yet.</div>
                        @endif
                    </div>
                </div>

            </div>
            
            <!-- Right Column -->
            <div class="lg:w-1/3 flex flex-col gap-8">
                
                <!-- Performance -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-900">Performance</h2>
                        <i class="fas fa-arrow-up text-green-500"></i>
                    </div>
                    
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Occupancy Rate</span>
                                <span class="font-bold text-gray-900">85%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-teal-500 h-2 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Response Rate</span>
                                <span class="font-bold text-gray-900">95%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: 95%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Avg. Rating</span>
                                <span class="font-bold text-gray-900">4.6 / 5</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-orange-500 h-2 rounded-full" style="width: 92%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Messages -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 grow">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Messages</h2>
                    
                    <div class="space-y-6">
                        <!-- Message 1 -->
                        <div class="group cursor-pointer">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition">Fahim Rahman</h4>
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                            </div>
                            <p class="text-sm text-gray-500 line-clamp-1 mb-1">Is the WiFi unlimited? I need it for online classes...</p>
                            <span class="text-xs text-gray-400">30 mins ago</span>
                        </div>
                        
                        <div class="border-t border-gray-100"></div>
                        
                        <!-- Message 2 -->
                        <div class="group cursor-pointer">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition">Sadia Akter</h4>
                                <div class="w-2 h-2 rounded-full bg-transparent"></div>
                            </div>
                            <p class="text-sm text-gray-500 line-clamp-1 mb-1">Can I visit the property this weekend?</p>
                            <span class="text-xs text-gray-400">3 hours ago</span>
                        </div>
                        
                        <div class="border-t border-gray-100"></div>
                        
                        <!-- Message 3 -->
                        <div class="group cursor-pointer">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-bold text-gray-900 group-hover:text-blue-600 transition">Rakib Hasan</h4>
                                <div class="w-2 h-2 rounded-full bg-transparent"></div>
                            </div>
                            <p class="text-sm text-gray-500 line-clamp-1 mb-1">Thank you for the quick response!</p>
                            <span class="text-xs text-gray-400">1 day ago</span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-6">
                        <button class="text-blue-600 font-bold text-sm hover:text-blue-800 transition">View All Messages</button>
                    </div>
                </div>
                
                <!-- CTA Banner -->
                <div class="rounded-2xl p-6 text-white shadow-md gradient-cta mt-4">
                    <div class="w-12 h-12 rounded-full border border-white/30 flex items-center justify-center text-xl mb-4 bg-white/20 backdrop-blur-sm">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Add New Listing</h3>
                    <p class="text-white/80 text-sm mb-4">List a new property and reach thousands of students</p>
                    <a href="{{ route('owner.properties.create') }}" class="inline-block w-full text-center bg-transparent border-2 border-white text-white px-6 py-2 rounded-full font-bold hover:bg-white hover:text-teal-600 transition shadow-sm">Get Started</a>
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection
