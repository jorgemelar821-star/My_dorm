@foreach($properties as $property)
<div class="property-card-wrapper h-full {{ $cardClass ?? '' }}">
    <div class="property-card bg-white dark:bg-gray-900 rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 h-full flex flex-col group"
        data-type="{{ $property->property_type }}"
        data-price="{{ $property->price_per_month }}"
        data-amenities='{{ json_encode($property->amenities ?? []) }}'>
        
        <!-- Property Image Section -->
        <div class="relative h-64 overflow-hidden">
            <!-- Skeleton Loader (Hidden when img loads) -->
            <div class="absolute inset-0 skeleton z-0"></div>

            @if($property->images && count($property->images) > 0)
            <img src="{{ asset('storage/' . $property->images[0]) }}"
                alt="{{ $property->title }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 relative z-10"
                onload="this.previousElementSibling.style.display='none'">
            @else
            <div class="w-full h-full bg-linear-to-br from-blue-50 to-blue-100 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center relative z-10">
                <i class="fas fa-building text-6xl text-blue-200 dark:text-gray-600"></i>
            </div>
            @endif

            <!-- Badges -->
            <div class="absolute top-4 left-4 flex flex-col gap-2 z-20">
                @if($property->is_featured)
                <div class="bg-yellow-400 text-yellow-900 text-[10px] font-black px-3 py-1.5 rounded-lg shadow-xl flex items-center gap-1 backdrop-blur-md border border-white/20">
                    <i class="fas fa-crown"></i> FEATURED
                </div>
                @endif
                <div class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-md rounded-lg px-3 py-1.5 shadow-lg border border-white/20">
                    <input type="checkbox"
                        class="compare-checkbox accent-booking-light-blue w-3 h-3 cursor-pointer"
                        data-property-id="{{ $property->id }}"
                        data-property-name="{{ $property->title }}"
                        data-property-price="{{ $property->price_per_month }}"
                        onchange="updateCompareBar()">
                    <span class="text-[10px] font-black ml-1 text-gray-700 dark:text-gray-200 uppercase tracking-tighter">Compare</span>
                </div>
            </div>

            <div class="absolute top-4 right-4 z-20">
                @if($property->is_available)
                <span class="bg-emerald-500 text-white text-[10px] font-black px-3 py-1.5 rounded-lg shadow-xl backdrop-blur-md border border-white/20 uppercase tracking-widest">
                    Available
                </span>
                @else
                <span class="bg-rose-500 text-white text-[10px] font-black px-3 py-1.5 rounded-lg shadow-xl backdrop-blur-md border border-white/20 uppercase tracking-widest">
                    Sold Out
                </span>
                @endif
            </div>

            <!-- Heart / Wishlist -->
            <button class="wishlist-btn absolute bottom-4 right-4 w-12 h-12 bg-white/90 dark:bg-gray-800/90 backdrop-blur-md rounded-2xl shadow-xl flex items-center justify-center hover:bg-white dark:hover:bg-gray-700 hover:scale-110 active:scale-90 transition-all z-20 border border-white/20"
                data-property-id="{{ $property->id }}">
                @if(Auth::check() && in_array($property->id, $wishlistPropertyIds ?? []))
                <i class="fas fa-heart text-rose-500 text-lg"></i>
                @else
                <i class="far fa-heart text-gray-400 text-lg group-hover:text-rose-400"></i>
                @endif
            </button>
        </div>

        <!-- Property Details -->
        <div class="p-6 grow flex flex-col relative z-20">
            <!-- Smart Match -->
            <div class="absolute -top-5 right-6 z-30 bg-linear-to-r from-booking-light-blue to-teal-400 text-white text-[10px] font-black px-4 py-2 rounded-xl shadow-xl border-2 border-white dark:border-gray-800 flex items-center gap-2">
                <i class="fas fa-bolt text-yellow-300 animate-pulse"></i> {{ rand(85, 99) }}% MATCH
            </div>
            
            <div class="mb-2 flex items-center gap-2">
                <span class="text-[10px] font-black text-booking-light-blue uppercase tracking-widest px-2 py-0.5 bg-blue-50 dark:bg-blue-900/30 rounded-md">
                    {{ str_replace('_', ' ', $property->property_type) }}
                </span>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                    {{ $property->city }}
                </span>
            </div>

            <h3 class="text-xl font-black text-gray-900 dark:text-white mb-2 line-clamp-1 group-hover:text-booking-light-blue transition-colors">{{ $property->title }}</h3>
            
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-booking-light-blue"></i>
                <span class="line-clamp-1 italic">{{ $property->address }}</span>
            </p>

            <!-- Features Grid -->
            <div class="grid grid-cols-3 gap-2 mb-6 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-2xl border border-gray-100 dark:border-gray-800">
                <div class="text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">Beds</p>
                    <p class="text-sm font-black dark:text-white">{{ $property->beds }}</p>
                </div>
                <div class="text-center border-x border-gray-200 dark:border-gray-700">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">Baths</p>
                    <p class="text-sm font-black dark:text-white">{{ $property->bathrooms }}</p>
                </div>
                <div class="text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-tighter">Rooms</p>
                    <p class="text-sm font-black dark:text-white">{{ $property->rooms }}</p>
                </div>
            </div>

            <!-- Rating -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-1.5">
                    <div class="flex items-center text-yellow-400">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= round($property->rating) ? '' : 'opacity-20' }}"></i>
                        @endfor
                    </div>
                    <span class="text-sm font-black dark:text-white">{{ number_format($property->rating, 1) }}</span>
                </div>
                <span class="text-xs font-bold text-gray-400">{{ $property->reviews_count }} reviews</span>
            </div>

            <!-- Price & Action -->
            <div class="flex items-center justify-between pt-5 border-t border-gray-100 dark:border-gray-800 mt-auto">
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest leading-none">Price starts at</p>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-2xl font-black text-gray-900 dark:text-white leading-none">৳{{ number_format($property->price_per_month) }}</span>
                        <span class="text-gray-500 text-xs font-bold">/mo</span>
                    </div>
                </div>
                <a href="{{ route('student.properties.show', $property) }}"
                    class="w-12 h-12 bg-booking-blue dark:bg-booking-light-blue text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 hover:scale-110 active:scale-95 transition-all group-hover:rotate-12">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endforeach