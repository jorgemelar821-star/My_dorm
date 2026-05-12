@extends('layouts.app')

@section('title', 'Search Dorms - DormFinder.com')

@section('content')


<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Search Dorms</h1>
                <p class="text-gray-600 mt-2">Find and compare available properties that fit your needs.</p>
            </div>
            <a href="{{ route('student.compare') }}" class="btn-primary text-center">Compare Selected Properties</a>
        </div>

        @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('student.search') }}" method="GET" class="bg-white p-6 rounded-lg shadow mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                    <input type="text" name="city" value="{{ request('city', request('location')) }}" placeholder="City or area" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Min Price</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min price" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Max Price</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max price" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rooms</label>
                    <input type="number" name="rooms" value="{{ request('rooms') }}" placeholder="Minimum rooms" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                </div>
                <div class="md:col-span-2 lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                    <select name="property_type" class="w-full border border-gray-300 p-3 rounded outline-none focus:border-booking-light-blue">
                        <option value="">All types</option>
                        <option value="apartment" {{ request('property_type') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="hostel" {{ request('property_type') == 'hostel' ? 'selected' : '' }}>Hostel</option>
                        <option value="shared_room" {{ request('property_type') == 'shared_room' ? 'selected' : '' }}>Shared Room</option>
                        <option value="single_room" {{ request('property_type') == 'single_room' ? 'selected' : '' }}>Single Room</option>
                    </select>
                </div>
                <div class="md:col-span-2 lg:col-span-3 flex items-end">
                    <button type="submit" class="w-full bg-booking-light-blue text-white font-semibold py-3 rounded-lg">Search</button>
                </div>
            </div>
        </form>

        <div id="compareBar" class="hidden bg-white p-4 rounded-lg shadow mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div id="compareItems" class="flex flex-wrap gap-3"></div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="button" onclick="compareProperties()" class="btn-primary">Compare Now</button>
                <button type="button" onclick="clearCompare()" class="btn-white">Clear Selection</button>
            </div>
        </div>

        @if($properties->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @include('partials.property-card', ['properties' => $properties])
        </div>

        <div class="mt-8">
            {{ $properties->withQueryString()->links() }}
        </div>
        @else
        <div class="bg-white p-6 rounded-lg shadow text-center">
            <h2 class="text-xl font-bold text-gray-800 mb-2">No dorms found</h2>
            <p class="text-gray-600">Try adjusting your search filters or check back later.</p>
        </div>
        @endif
    </div>
</div>

<script>
    let compareList = [];

    function updateCompareBar() {
        const checkboxes = document.querySelectorAll('.compare-checkbox:checked');
        compareList = Array.from(checkboxes).map(cb => ({
            id: cb.dataset.propertyId,
            name: cb.dataset.propertyName,
            price: cb.dataset.propertyPrice
        }));

        const compareBar = document.getElementById('compareBar');
        const compareItems = document.getElementById('compareItems');

        if (compareList.length > 0) {
            compareBar.classList.remove('hidden');
            compareItems.innerHTML = compareList.map(item =>
                `<div class="bg-gray-100 px-4 py-2 rounded-lg">${item.name}</div>`
            ).join('');
        } else {
            compareBar.classList.add('hidden');
        }
    }

    function compareProperties() {
        if (compareList.length >= 2) {
            window.location.href = `/student/compare?ids=${compareList.map(i => i.id).join(',')}`;
        } else {
            alert('Select at least 2 properties to compare');
        }
    }

    function clearCompare() {
        document.querySelectorAll('.compare-checkbox').forEach(cb => cb.checked = false);
        compareList = [];
        document.getElementById('compareBar').classList.add('hidden');
    }
</script>
@endsection
