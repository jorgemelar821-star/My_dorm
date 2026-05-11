@extends('layouts.app')

@section('title', 'DormFinder.com - Find Your Perfect Dormitory')

@section('content')

{{-- ── HERO SECTION (OYO INSPIRED REDESIGN) ── --}}
<div class="relative bg-brand-dark min-h-[500px] md:min-h-[600px] flex items-center justify-center overflow-hidden py-20"
     x-data="{
        selectedCity: null,
        cityData: {
            'Dhaka': { dorms: 245, universities: 32 },
            'Chittagong': { dorms: 120, universities: 14 },
            'Sylhet': { dorms: 85, universities: 8 },
            'Rajshahi': { dorms: 65, universities: 6 },
            'Khulna': { dorms: 54, universities: 5 },
            'Barisal': { dorms: 32, universities: 4 },
            'Rangpur': { dorms: 28, universities: 3 },
            'Mymensingh': { dorms: 42, universities: 7 },
            'Comilla': { dorms: 38, universities: 5 },
            'Gazipur': { dorms: 95, universities: 12 },
            'Narayanganj': { dorms: 48, universities: 4 },
            'Coxs Bazar': { dorms: 15, universities: 2 }
        },
        guestCount: 1,
        showGuestDropdown: false
     }">
    
    {{-- Background Gradient & Decorative Elements --}}
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-linear-to-b from-brand-dark/80 via-brand-dark to-brand-dark"></div>
        <div class="absolute top-[-10%] right-[-5%] w-[500px] h-[500px] bg-brand-green/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[-10%] left-[-5%] w-[400px] h-[400px] bg-blue-500/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="max-w-7xl mx-auto px-5 relative z-10 w-full text-center">
        {{-- Hero Title --}}
        <div class="mb-12 animate-fade-up">
            <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight leading-tight">
                Over <span class="text-brand-green">15,000+</span> Hostels and Dorms<br class="hidden md:block"> 
                Across All Major Universities in Bangladesh
            </h1>
        </div>

        <x-search-bar />

        <!-- Inline Quick City Search -->
        <div class="mt-12">
            <p class="text-brand-muted text-[11px] font-bold uppercase tracking-[0.2em] mb-6 animate-fade-in">
                Quick Search by City
            </p>
            <div class="flex flex-wrap justify-center gap-3 max-w-5xl mx-auto animate-fade-up">
                <template x-for="city in Object.keys(cityData)" :key="city">
                    <button @click="selectedCity = city"
                            :class="selectedCity === city ? 'bg-brand-green text-white border-brand-green shadow-lg shadow-brand-green/30' : 'bg-white/5 text-white border-white/10 hover:bg-white/10 hover:border-white/30'"
                            class="px-5 py-2 rounded-full text-xs font-bold border transition-all duration-300"
                            x-text="city"></button>
                </template>
            </div>
        </div>

        <!-- Inline City Stats Card -->
        <div x-show="selectedCity" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-10 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" class="mt-12 max-w-lg mx-auto">
            <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-green/10 rounded-full blur-2xl -mr-16 -mt-16 group-hover:bg-brand-green/20 transition-all"></div>
                <h3 class="text-2xl font-black text-white mb-6 flex items-center justify-center gap-3">
                    <i class="fas fa-map-marker-alt text-brand-green"></i>
                    <span x-text="selectedCity"></span>
                </h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:border-brand-green/30 transition-colors">
                        <div class="text-brand-green text-2xl font-black mb-1" x-text="cityData[selectedCity]?.dorms"></div>
                        <div class="text-[10px] font-bold text-brand-muted uppercase tracking-widest">Dorms Listed</div>
                    </div>
                    <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:border-brand-green/30 transition-colors">
                        <div class="text-brand-green text-2xl font-black mb-1" x-text="cityData[selectedCity]?.universities"></div>
                        <div class="text-[10px] font-bold text-brand-muted uppercase tracking-widest">Institutions Covered</div>
                    </div>
                </div>
                <button @click="window.location.href='/student/search?city=' + selectedCity"
                        class="mt-6 w-full flex items-center justify-center gap-2 text-xs font-bold text-brand-green hover:text-white transition-colors">
                    View Listings in <span x-text="selectedCity"></span> <i class="fas fa-arrow-right text-[10px]"></i>
                </button>
            </div>
        </div>

        {{-- Search Tags --}}
        <div class="mt-8 flex flex-wrap justify-center items-center gap-3">
            <span class="text-xs font-bold text-white/50 uppercase tracking-widest">Quick Search:</span>
            <a href="/student/search?city=Dhaka"
                class="bg-white/10 hover:bg-white/20 text-white px-4 py-1.5 rounded-full text-xs font-bold border border-white/10 transition-all">Dhaka Central</a>
            <a href="/student/search?city=Chittagong"
                class="bg-white/10 hover:bg-white/20 text-white px-4 py-1.5 rounded-full text-xs font-bold border border-white/10 transition-all">Chittagong</a>
            <a href="/student/search?city=Sylhet"
                class="bg-white/10 hover:bg-white/20 text-white px-4 py-1.5 rounded-full text-xs font-bold border border-white/10 transition-all">Sylhet</a>
        </div>
    </div>
</div>

{{-- ── FEATURED LISTINGS (SWIPER) ── --}}
<div class="bg-white dark:bg-gray-950 py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-gray-900 dark:text-white tracking-tight">Handpicked Recommendations</h2>
                <p class="text-gray-500 mt-2 font-medium">Top-rated dorms verified by our community for the best experience.</p>
            </div>
            <a href="/student/search" class="text-brand-green font-bold text-sm flex items-center gap-2 hover:gap-3 transition-all">
                View all <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="swiper featuredSwiper !pb-12">
            <div class="swiper-wrapper">
                @include('partials.property-card', ['properties' => $featuredProperties, 'cardClass' => 'swiper-slide'])
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</div>

{{-- ── PREMIUM APP BANNER (OYO STYLE) ── --}}
<div class="bg-gray-50 dark:bg-gray-900/50 py-16 hidden md:block">
    <div class="max-w-7xl mx-auto px-5">
        <div class="relative bg-white dark:bg-gray-900 rounded-2xl flex items-center shadow-sm overflow-hidden h-[450px] border border-gray-100 dark:border-gray-800">
            {{-- Right Side: Background Image --}}
            <div class="absolute right-0 top-0 w-[60%] h-full">
                <img src="https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&q=80&w=1469&ixlib=rb-4.0.3"
                    alt="Room" class="w-full h-full object-cover rounded-r-2xl">
            </div>

            {{-- Left Side: The Red Box --}}
            <div class="relative z-10 w-[55%]">
                <div class="bg-[#ed1c24] text-white p-12 pr-16 relative"
                    style="border-radius: 20px; box-shadow: 10px 0 30px rgba(0,0,0,0.1);">
                    {{-- The Tail of the speech bubble --}}
                    <div class="absolute top-1/2 right-[-15px] -translate-y-1/2 w-0 h-0"
                        style="border-top: 15px solid transparent; border-bottom: 15px solid transparent; border-left: 15px solid #ed1c24;">
                    </div>

                    <div
                        class="inline-flex items-center gap-2 bg-white/20 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-6">
                        <i class="fas fa-crown text-amber-300"></i> Dormfinder-Serviced
                    </div>

                    <h2 class="text-4xl lg:text-5xl font-black mb-8 leading-[1.1] tracking-tight uppercase">
                        Find a Home,<br>Not Just a Room
                    </h2>

                    <div class="grid grid-cols-2 gap-y-6 gap-x-4 mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm shrink-0">
                                <i class="fas fa-broom"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider">Clean Rooms</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm shrink-0">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider">Secure</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm shrink-0">
                                <i class="fas fa-wifi"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider">Free Wi-Fi</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-sm shrink-0">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <span class="text-[11px] font-bold uppercase tracking-wider">Meals Included</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Floating App Download Box on Right --}}
            <div class="absolute right-8 bottom-8 bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl z-20 flex gap-5 items-center border border-gray-100 dark:border-gray-700 min-w-[320px]">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=https://dormfinder.com" alt="QR"
                    class="w-20 h-20 rounded border border-gray-200 dark:border-gray-600">
                <div class="flex-1">
                    <h3 class="font-black text-gray-900 dark:text-white text-base mb-3 leading-none">Download the App</h3>
                    <div class="space-y-2">
                        <div class="bg-gray-900 dark:bg-gray-700 text-white rounded-md px-3 py-1.5 flex items-center gap-2 cursor-pointer hover:bg-black transition-colors shadow-sm">
                            <i class="fab fa-apple text-base"></i>
                            <div class="text-left leading-none">
                                <span class="text-[6px] text-gray-400 block uppercase font-semibold">Download on the</span>
                                <span class="text-[10px] font-bold">App Store</span>
                            </div>
                        </div>
                        <div class="bg-gray-900 dark:bg-gray-700 text-white rounded-md px-3 py-1.5 flex items-center gap-2 cursor-pointer hover:bg-black transition-colors shadow-sm">
                            <i class="fab fa-google-play text-base"></i>
                            <div class="text-left leading-none">
                                <span class="text-[6px] text-gray-400 block uppercase font-semibold">Get it on</span>
                                <span class="text-[10px] font-bold">Google Play</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── ALL PROPERTIES GRID ── --}}
<div class="bg-gray-50 dark:bg-gray-900/20 py-20">
    <div class="max-w-7xl mx-auto px-5">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-5xl font-black text-gray-900 dark:text-white tracking-tight mb-4">Explore All Options</h2>
            <p class="text-gray-500 max-w-2xl mx-auto font-medium">Browse our full list of available student accommodations across the country.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @include('partials.property-card', ['properties' => $initialProperties])
        </div>

        <div class="mt-16 text-center">
            <a href="{{ route('student.search') }}" class="inline-flex items-center gap-3 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-8 py-4 rounded-full font-black text-sm border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-all shadow-sm">
                View All {{ $allPropertiesCount }} Properties <i class="fas fa-arrow-right text-brand-green"></i>
            </a>
        </div>
    </div>
</div>

{{-- ── FOOTER ── --}}
<footer class="bg-gray-100 dark:bg-gray-900 pt-16 pb-8 border-t border-gray-200 dark:border-gray-800">
    <div class="max-w-7xl mx-auto px-5">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-10 mb-16">
            <div class="col-span-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-rose-500 flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-building text-lg"></i>
                    </div>
                    <span class="text-2xl font-black text-gray-900 dark:text-white tracking-tighter">Dorm<span class="text-rose-500">Finder</span></span>
                </a>
                <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed max-w-sm">
                    DormFinder is the leading student accommodation platform in Bangladesh. We connect thousands of
                    students with verified hostel owners through a transparent and seamless digital experience.
                </p>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase text-[10px] tracking-widest">About</h4>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="#" class="text-gray-500 hover:text-rose-500 transition-colors">Our Story</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-rose-500 transition-colors">Safety First</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-rose-500 transition-colors">Help Center</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase text-[10px] tracking-widest">Services</h4>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="{{ route('pricing') }}" class="text-gray-500 hover:text-rose-500 transition-colors">Business Plans</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-rose-500 transition-colors">Verification Service</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-rose-500 transition-colors">Rent Protection</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-white mb-6 uppercase text-[10px] tracking-widest">Social</h4>
                <div class="flex gap-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-facebook-f text-xs"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-instagram text-xs"></i></a>
                    <a href="#" class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-800 flex items-center justify-center text-gray-600 dark:text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-twitter text-xs"></i></a>
                </div>
            </div>
        </div>
        <div class="pt-8 border-t border-gray-200 dark:border-gray-800 text-center">
            <p class="text-xs font-medium text-gray-400">&copy; {{ date('Y') }} DormFinder Technologies Ltd. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    function performSearch() {
        const location = document.getElementById('mainSearchInput').value;
        const type = document.getElementById('typeInput')?.value || '';
        const price = document.getElementById('priceInput')?.value || '';
        const guests = document.getElementById('guestInput')?.value || '1';

        let url = '/student/search?';
        if (location) url += `city=${encodeURIComponent(location)}&`; // Backend uses 'city' parameter
        if (type) url += `property_type=${encodeURIComponent(type.toLowerCase())}&`;
        if (price) {
            const range = price.split('-');
            if (range.length === 2) {
                url += `min_price=${range[0]}&max_price=${range[1]}&`;
            } else if (price === '10000+') {
                url += `min_price=10000&`;
            }
        }
        if (guests) url += `guests=${encodeURIComponent(guests)}`;
        
        url = url.replace(/[&?]$/, '');
        window.location.href = url;
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Swiper
        if (document.querySelector('.featuredSwiper')) {
            new Swiper('.featuredSwiper', {
                slidesPerView: 1.2,
                spaceBetween: 20,
                pagination: { el: '.swiper-pagination', clickable: true },
                breakpoints: {
                    640: { slidesPerView: 2.5 },
                    1024: { slidesPerView: 3.5 },
                    1400: { slidesPerView: 4.5 }
                }
            });
        }

        // Search trigger on Enter
        const searchInput = document.getElementById('mainSearchInput');
        if (searchInput) {
            searchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') performSearch();
            });
        }
    });
</script>

<style>
    @keyframes fade-up {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slide-up {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fade-in {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-fade-up { animation: fade-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .animate-slide-up { animation: slide-up 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards; opacity: 0; }
    .animate-fade-in { animation: fade-in 1s ease-out 0.5s forwards; opacity: 0; }
</style>

@endsection