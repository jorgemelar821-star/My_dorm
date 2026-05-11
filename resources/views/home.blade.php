@extends('layouts.app')

@section('content')

<style>
    /* Hero Section */
    .hero-gradient {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #0F172A 100%);
    }
    .hero-heading-highlight {
        background: linear-gradient(90deg, #22C55E, #16A34A);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .search-bar-glow:focus-within {
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15), 0 4px 24px rgba(0, 0, 0, 0.1);
    }
    .search-bar-glow {
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
    }
    .search-btn-pulse {
        transition: all 0.3s ease;
    }
    .search-btn-pulse:hover {
        box-shadow: 0 0 20px rgba(34, 197, 94, 0.5);
        transform: translateY(-2px);
    }
    .search-btn-pulse:active {
        transform: translateY(0);
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in {
        animation: slideIn 0.6s ease-out forwards;
    }
    .city-pill {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .city-pill:hover {
        transform: translateY(-4px) scale(1.08);
        box-shadow: 0 0 16px rgba(34, 197, 94, 0.35);
        background-color: rgba(34, 197, 94, 0.1) !important;
    }
    .city-pill:active {
        transform: translateY(-2px) scale(1.04);
    }
    @keyframes countUp {
        from { opacity: 0; transform: scale(0.5); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-count-up {
        animation: countUp 0.5s ease-out forwards;
    }
    .glass-dark {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
</style>

<div class="hero-gradient min-h-screen relative overflow-hidden">
    {{-- Decorative background elements --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-booking-light-blue/5 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-green-500/5 blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">

        {{-- Hero Heading --}}
        <div class="text-center mb-10 animate-fade-in-up">
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black text-white leading-tight tracking-tight">
                <span class="hero-heading-highlight">15,000+</span>
                <br class="hidden sm:block">
                Hostels & Dorms Across All Major
                <br class="hidden md:block">
                Universities in Bangladesh
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-gray-400 font-medium">
                Find your perfect dorm near your college or university
            </p>
        </div>

        {{-- Search Bar --}}
        <div class="max-w-5xl mx-auto mb-8 animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="search-bar-glow bg-white dark:bg-gray-900 rounded-2xl p-2 sm:p-3 transition-all duration-300">
                <div class="flex flex-col md:flex-row gap-2 md:gap-0">
                    {{-- Location Input --}}
                    <div class="flex-1 relative">
                        <div class="flex items-center px-4 py-3">
                            <i class="fas fa-map-marker-alt text-booking-light-blue mr-3 text-lg"></i>
                            <input type="text" id="locationInput" placeholder="Enter University, College or Area"
                                class="w-full bg-transparent text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none text-base sm:text-lg font-medium">
                            <button class="ml-3 shrink-0 px-3 py-1.5 bg-gray-100 dark:bg-gray-800 rounded-lg text-sm font-semibold text-booking-light-blue hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors whitespace-nowrap">
                                <i class="fas fa-location-crosshairs mr-1"></i> Near me
                            </button>
                        </div>
                    </div>

                    <div class="hidden md:block w-px bg-gray-200 dark:bg-gray-700"></div>

                    {{-- Date Inputs --}}
                    <div class="flex gap-2 md:w-72">
                        <div class="flex-1 relative">
                            <div class="flex items-center px-4 py-3">
                                <i class="fas fa-calendar-alt text-booking-light-blue mr-3 text-lg"></i>
                                <input type="date" id="checkinDate"
                                    class="w-full bg-transparent text-gray-900 dark:text-white focus:outline-none text-base sm:text-lg font-medium">
                            </div>
                        </div>
                        <div class="flex-1 relative">
                            <div class="flex items-center px-4 py-3">
                                <i class="fas fa-calendar-check text-green-500 mr-3 text-lg"></i>
                                <input type="date" id="checkoutDate"
                                    class="w-full bg-transparent text-gray-900 dark:text-white focus:outline-none text-base sm:text-lg font-medium">
                            </div>
                        </div>
                    </div>

                    <div class="hidden md:block w-px bg-gray-200 dark:bg-gray-700"></div>

                    {{-- Guest Selector --}}
                    <div class="md:w-48 relative">
                        <div class="flex items-center px-4 py-3">
                            <i class="fas fa-users text-booking-light-blue mr-3 text-lg"></i>
                            <select id="guestSelect"
                                class="w-full bg-transparent text-gray-900 dark:text-white focus:outline-none text-base sm:text-lg font-medium cursor-pointer">
                                <option value="1">1 Student</option>
                                <option value="2">2 Students</option>
                                <option value="3">3 Students</option>
                                <option value="4">4 Students</option>
                                <option value="5">5+ Students</option>
                            </select>
                        </div>
                    </div>

                    {{-- Search Button --}}
                    <button id="searchBtn" onclick="handleSearch()"
                        class="search-btn-pulse bg-[#22C55E] hover:bg-[#16A34A] text-white font-bold px-8 py-3 rounded-xl text-base sm:text-lg transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                        <i class="fas fa-search text-lg"></i>
                        <span>Search</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- City Quick Search --}}
        <div class="max-w-5xl mx-auto mb-10 animate-fade-in-up" style="animation-delay: 0.4s;">
            <div class="flex flex-wrap justify-center gap-2 sm:gap-3" id="cityPills">
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Dhaka')">Dhaka</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Chittagong')">Chittagong</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Sylhet')">Sylhet</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Rajshahi')">Rajshahi</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Khulna')">Khulna</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Barisal')">Barisal</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Rangpur')">Rangpur</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Mymensingh')">Mymensingh</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Comilla')">Comilla</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Gazipur')">Gazipur</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity('Narayanganj')">Narayanganj</button>
                <button class="city-pill px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-sm font-semibold" onclick="selectCity(\"Cox's Bazar\")">Cox's Bazar</button>
            </div>
        </div>

        {{-- City Stats Card --}}
        <div id="cityStats" class="max-w-2xl mx-auto animate-fade-in-up" style="animation-delay: 0.6s;">
            <div class="glass-dark rounded-2xl p-6 sm:p-8">
                <div id="cityStatsContent" class="text-center">
                    <p class="text-gray-400 text-sm font-medium">Select a city to see dorm statistics</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mock city data - scalable for future database integration
    const cityData = {
        'Dhaka': { dorms: 245, universities: 32 },
        'Chittagong': { dorms: 120, universities: 14 },
        'Sylhet': { dorms: 85, universities: 8 },
        'Rajshahi': { dorms: 65, universities: 6 },
        'Khulna': { dorms: 45, universities: 5 },
        'Barisal': { dorms: 35, universities: 4 },
        'Rangpur': { dorms: 30, universities: 4 },
        'Mymensingh': { dorms: 40, universities: 5 },
        'Comilla': { dorms: 25, universities: 3 },
        'Gazipur': { dorms: 20, universities: 3 },
        'Narayanganj': { dorms: 18, universities: 2 },
        "Cox's Bazar": { dorms: 15, universities: 2 }
    };

    let selectedCity = null;

    function selectCity(city) {
        selectedCity = city;
        const data = cityData[city];
        if (!data) return;

        // Update city pills active state
        document.querySelectorAll('.city-pill').forEach(pill => {
            pill.classList.remove('bg-green-500/30', 'border-green-400');
            pill.classList.add('bg-white/10', 'border-white/20');
        });
        event.target.classList.remove('bg-white/10', 'border-white/20');
        event.target.classList.add('bg-green-500/30', 'border-green-400');

        // Show city stats
        const statsContent = document.getElementById('cityStatsContent');
        statsContent.innerHTML = `
            <h3 class="text-2xl font-bold text-white mb-4 animate-count-up">${city} currently has:</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div class="bg-white/5 rounded-xl p-4 border border-white/10 animate-count-up">
                    <div class="flex items-center justify-center gap-3">
                        <i class="fas fa-building text-green-400 text-2xl"></i>
                        <div>
                            <p class="text-3xl font-black text-green-400 animate-count-up">${data.dorms}</p>
                            <p class="text-gray-400 text-sm font-medium">Dorms Listed</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white/5 rounded-xl p-4 border border-white/10 animate-count-up">
                    <div class="flex items-center justify-center gap-3">
                        <i class="fas fa-graduation-cap text-booking-light-blue text-2xl"></i>
                        <div>
                            <p class="text-3xl font-black text-booking-light-blue animate-count-up">${data.universities}</p>
                            <p class="text-gray-400 text-sm font-medium">Colleges & Universities</p>
                        </div>
                    </div>
                </div>
            </div>
            <button onclick="document.getElementById('locationInput').value='${city}'; handleSearch();"
                class="mt-2 px-6 py-2.5 bg-[#22C55E] hover:bg-[#16A34A] text-white font-semibold rounded-xl transition-all duration-300 inline-flex items-center gap-2">
                <i class="fas fa-search"></i> Search ${city}
            </button>
        `;

        // Update stats card
        const statsEl = document.getElementById('cityStats');
        statsEl.classList.remove('animate-fade-in-up');
        void statsEl.offsetWidth;
        statsEl.classList.add('animate-fade-in-up');
    }

    function handleSearch() {
        const location = document.getElementById('locationInput').value;
        const checkin = document.getElementById('checkinDate').value;
        const checkout = document.getElementById('checkoutDate').value;
        const guests = document.getElementById('guestSelect').value;

        console.log('Search:', { location, checkin, checkout, guests });

        // Navigate to search page with params
        const params = new URLSearchParams();
        if (location) params.set('location', location);
        if (checkin) params.set('checkin', checkin);
        if (checkout) params.set('checkout', checkout);
        if (guests) params.set('guests', guests);

        window.location.href = '/student/search?' + params.toString();
    }

    // Set default dates
    document.addEventListener('DOMContentLoaded', () => {
        const today = new Date();
        const nextWeek = new Date(today);
        nextWeek.setDate(today.getDate() + 7);

        const formatDate = (d) => d.toISOString().split('T')[0];
        document.getElementById('checkinDate').value = formatDate(today);
        document.getElementById('checkoutDate').value = formatDate(nextWeek);
    });
</script>

@endsection
