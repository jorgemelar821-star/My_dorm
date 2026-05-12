@extends('layouts.landing')

@section('title', 'DormFinder | Premium Student Living in Bangladesh')

@section('content')
@php
    $landingCollection = collect($landingProperties ?? $featuredProperties ?? [])->values();
    $cityStats = $cityStats ?? [];
    $dashboardUrl = auth()->check()
        ? (auth()->user()->isOwner() ? route('owner.dashboard') : route('student.dashboard'))
        : route('login');
    $listPropertyUrl = auth()->check() && auth()->user()->isOwner()
        ? route('owner.properties.create')
        : route('register', ['role' => 'owner']);
    $initialCity = array_key_first($cityStats) ?: 'Dhaka';
    $initialCityData = $cityStats[$initialCity] ?? [
        'dorms' => '0',
        'institutions' => '0',
        'subtitle' => 'No live listings yet',
        'copy' => 'Check all listings or try a nearby city.',
        'search_url' => route('student.search', ['city' => $initialCity]),
        'properties' => [],
    ];

    $fallbackCards = [
        [
            'title' => 'The Scholars Residence - Bashundhara',
            'location' => '2 mins walk from North South University',
            'city' => 'Dhaka',
            'price' => '12,500',
            'rating' => '4.9',
            'reviews' => '1.2k reviews',
            'badge' => 'Premium',
            'image' => asset('images/landing/featured-dorm.jpg'),
        ],
        [
            'title' => 'Elite Boys Hostel',
            'location' => 'Farmgate, Dhaka',
            'city' => 'Dhaka',
            'price' => '8,000',
            'rating' => '4.7',
            'reviews' => '620 reviews',
            'badge' => 'Verified',
            'image' => asset('images/landing/elite-hostel.jpg'),
        ],
        [
            'title' => "Queen's Court (Girls Only)",
            'location' => 'Dhanmondi, Dhaka',
            'city' => 'Dhaka',
            'price' => '15,500',
            'rating' => '4.8',
            'reviews' => '880 reviews',
            'badge' => 'Girls Only',
            'image' => asset('images/landing/queens-court.jpg'),
        ],
        [
            'title' => 'Skyline Student Suites',
            'location' => 'Chattogram University Perimeter',
            'city' => 'Chittagong',
            'price' => '10,000',
            'rating' => '4.6',
            'reviews' => '540 reviews',
            'badge' => 'New',
            'image' => asset('images/landing/campus-view.jpg'),
        ],
    ];

    $cards = collect($fallbackCards)->map(function ($fallback, $index) use ($landingCollection) {
        $property = $landingCollection->get($index);

        if (! $property) {
            return array_merge($fallback, [
                'url' => route('student.search', ['city' => $fallback['city']]),
            ]);
        }

        $images = is_array($property->images) ? $property->images : [];

        return [
            'title' => $property->title,
            'location' => $property->address ?: $property->city,
            'city' => $property->city,
            'price' => number_format((float) $property->price_per_month),
            'rating' => number_format((float) $property->rating, 1),
            'reviews' => max(0, (int) ($property->reviews_count ?? 0)) . ' reviews',
            'badge' => $property->is_featured ? 'Premium' : ucfirst(str_replace('_', ' ', $property->property_type)),
            'image' => count($images) > 0 ? asset('storage/' . $images[0]) : $fallback['image'],
            'url' => route('student.properties.show', $property),
        ];
    });
@endphp

<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .landing-glass {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(17, 24, 39, 0.08);
        box-shadow: 0 18px 45px rgba(17, 24, 39, 0.08);
        -webkit-backdrop-filter: blur(12px);
        backdrop-filter: blur(12px);
    }

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .landing-card-shadow {
        box-shadow: 0 18px 40px rgba(17, 24, 39, 0.08);
    }

    .dark .landing-shell {
        background: #111827;
        color: #f9fafb;
    }

    .dark .landing-shell nav,
    .dark .landing-shell footer,
    .dark #landingMobileMenu {
        background: rgba(17, 24, 39, 0.96) !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
    }

    .dark .landing-shell section {
        background-color: #111827 !important;
    }

    .dark .landing-shell .landing-hero {
        background: linear-gradient(180deg, #1f2937 0%, #111827 58%, #0f172a 100%) !important;
    }

    .dark .landing-shell .landing-glass,
    .dark .landing-shell .landing-card-shadow {
        background: rgba(31, 41, 55, 0.9) !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.28);
    }

    .dark .landing-shell .bg-white,
    .dark .landing-shell .bg-gray-50 {
        background-color: #111827 !important;
    }

    .dark .landing-shell .text-gray-950,
    .dark .landing-shell .text-gray-900,
    .dark .landing-shell .text-gray-800,
    .dark .landing-shell .text-\[\#222222\] {
        color: #f9fafb !important;
    }

    .dark .landing-shell .text-gray-700,
    .dark .landing-shell .text-gray-600,
    .dark .landing-shell .text-gray-500 {
        color: #d1d5db !important;
    }

    .dark .landing-shell .text-gray-400 {
        color: #9ca3af !important;
    }

    .dark .landing-shell input,
    .dark .landing-shell select {
        color: #f9fafb !important;
    }

    .dark .landing-shell input::placeholder {
        color: #9ca3af !important;
    }
</style>

<div class="landing-shell min-h-screen bg-white text-[#222222] selection:bg-[#ee2e24]/15 selection:text-[#ee2e24]">
    <nav class="sticky top-0 z-50 border-b border-black/5 bg-white/95 backdrop-blur-xl">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 lg:px-10">
            <a href="{{ route('home') }}" class="text-lg font-extrabold tracking-tight text-[#ee2e24]">
                DormFinder
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a class="border-b-2 border-[#ee2e24] py-1 text-[#ee2e24]" href="{{ route('student.search') }}">Find Housing</a>
                <a class="py-1 text-gray-600 transition-colors hover:text-[#ee2e24]" href="{{ $listPropertyUrl }}">List Property</a>
                <a class="py-1 text-gray-600 transition-colors hover:text-[#ee2e24]" href="#insights">About Us</a>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="hidden h-9 w-9 items-center justify-center rounded-full text-gray-700 transition-colors hover:bg-gray-100 hover:text-[#ee2e24] sm:flex" aria-label="Change language">
                    <span class="material-symbols-outlined text-[20px]">language</span>
                </button>
                <button id="landingThemeToggle" type="button" class="hidden h-9 w-9 items-center justify-center rounded-full text-gray-700 transition-colors hover:bg-gray-100 hover:text-[#ee2e24] sm:flex" aria-label="Toggle theme">
                    <span id="landingThemeIcon" class="material-symbols-outlined text-[20px]">light_mode</span>
                </button>

                @auth
                    <a href="{{ $dashboardUrl }}" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-gray-800 transition-colors hover:text-[#ee2e24] lg:inline-flex">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="hidden lg:block">
                        @csrf
                        <button type="submit" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform active:scale-95">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2 text-sm font-semibold text-gray-800 transition-colors hover:text-[#ee2e24] lg:inline-flex">Login</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white shadow-sm transition-transform hover:shadow-[0_6px_18px_rgba(238,46,36,0.25)] active:scale-95">Sign Up</a>
                @endauth

                <button id="landingMobileToggle" type="button" class="flex h-9 w-9 items-center justify-center rounded-full text-gray-800 transition-colors hover:bg-gray-100 md:hidden" aria-label="Open menu" aria-expanded="false">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>

        <div id="landingMobileMenu" class="hidden border-t border-black/5 bg-white px-5 py-4 md:hidden">
            <div class="flex flex-col gap-3 text-sm font-semibold">
                <a href="{{ route('student.search') }}" class="text-[#ee2e24]">Find Housing</a>
                <a href="{{ $listPropertyUrl }}" class="text-gray-700">List Property</a>
                <a href="#insights" class="text-gray-700">About Us</a>
                <button id="landingMobileThemeToggle" type="button" class="flex items-center gap-2 text-left text-gray-700">
                    <span id="landingMobileThemeIcon" class="material-symbols-outlined text-[18px]">light_mode</span>
                    Toggle Theme
                </button>
                @auth
                    <a href="{{ $dashboardUrl }}" class="text-gray-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="landing-hero bg-gradient-to-b from-[#fdeaea] via-[#fff7f7] to-white px-5 py-20 md:py-28">
            <div class="mx-auto max-w-7xl text-center">
                <h1 class="mx-auto max-w-4xl text-4xl font-extrabold leading-tight tracking-normal text-gray-950 md:text-5xl lg:text-6xl">
                    Over <span class="text-[#ee2e24]">15,000+</span> Hostels and Dorms Across All Major Universities in Bangladesh
                </h1>

                <form id="landingSearchForm" action="{{ route('student.search') }}" method="GET" class="landing-glass mx-auto mt-12 grid max-w-5xl grid-cols-1 overflow-hidden rounded-lg p-2 text-left md:grid-cols-[1.5fr_1fr_0.9fr_auto] md:items-stretch md:divide-x md:divide-black/5">
                    <div class="flex items-center gap-3 px-4 py-4">
                        <span class="material-symbols-outlined text-[#ee2e24]">location_on</span>
                        <div class="min-w-0 flex-1">
                            <label for="landingCityInput" class="block text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">University or Area</label>
                            <input id="landingCityInput" name="city" type="text" placeholder="Enter University, College or Area" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-medium text-gray-950 placeholder:text-gray-400 focus:ring-0" autocomplete="off">
                        </div>
                        <button id="nearMeButton" type="button" class="inline-flex shrink-0 items-center gap-1 rounded-md px-2 py-1 text-xs font-semibold text-[#ee2e24] transition-colors hover:bg-[#ee2e24]/5">
                            <span class="material-symbols-outlined text-[16px]">my_location</span>
                            Near me
                        </button>
                    </div>

                    <div class="flex items-center gap-3 border-t border-black/5 px-4 py-4 md:border-t-0">
                        <span class="material-symbols-outlined text-gray-600">calendar_today</span>
                        <div class="grid min-w-0 flex-1 grid-cols-2 gap-2">
                            <label class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">Check-in</span>
                                <input id="checkinDate" name="check_in_date" type="date" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-medium text-gray-950 focus:ring-0">
                            </label>
                            <label class="min-w-0">
                                <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">Check-out</span>
                                <input id="checkoutDate" name="check_out_date" type="date" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-medium text-gray-950 focus:ring-0">
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 border-t border-black/5 px-4 py-4 md:border-t-0">
                        <span class="material-symbols-outlined text-gray-600">group</span>
                        <label class="min-w-0 flex-1">
                            <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">Guests</span>
                            <select id="guestSelect" name="guests" class="mt-1 w-full border-0 bg-transparent p-0 text-sm font-medium text-gray-950 focus:ring-0">
                                <option value="1">1 Student</option>
                                <option value="2">2 Students</option>
                                <option value="3">3 Students</option>
                                <option value="4">4 Students</option>
                                <option value="5">5+ Students</option>
                            </select>
                        </label>
                    </div>

                    <div class="flex items-center justify-center border-t border-black/5 p-2 md:border-t-0">
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#ee2e24] px-8 py-4 text-sm font-bold text-white shadow-[0_8px_24px_rgba(238,46,36,0.28)] transition-transform hover:scale-[1.02] active:scale-95 md:w-auto">
                            <span class="material-symbols-outlined text-[18px]">search</span>
                            Search
                        </button>
                    </div>
                </form>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-5 text-[11px] font-semibold uppercase tracking-[0.22em] text-gray-400">
                    <span>Verified by UGC</span>
                    <span class="h-1 w-1 rounded-full bg-gray-300"></span>
                    <span>No Brokerage Fee</span>
                    <span class="h-1 w-1 rounded-full bg-gray-300"></span>
                    <span>Student-Only Zones</span>
                </div>
            </div>
        </section>

        <section class="px-5 py-16">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex items-center justify-between">
                    <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Explore by Cities</h2>
                    <div class="flex gap-2">
                        <button id="cityScrollPrev" type="button" class="landing-glass flex h-9 w-9 items-center justify-center rounded-full text-gray-700 transition-colors hover:text-[#ee2e24]" aria-label="Previous cities">
                            <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                        </button>
                        <button id="cityScrollNext" type="button" class="landing-glass flex h-9 w-9 items-center justify-center rounded-full text-gray-700 transition-colors hover:text-[#ee2e24]" aria-label="Next cities">
                            <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                        </button>
                    </div>
                </div>

                <div id="cityScroller" class="-mx-2 flex gap-3 overflow-x-auto px-2 pb-4 hide-scrollbar">
                    @foreach(array_keys($cityStats) as $city)
                        <button type="button" data-city="{{ $city }}" class="city-pill flex-none rounded-full border px-5 py-2.5 text-sm font-medium transition-all active:scale-95 {{ $loop->first ? 'border-[#ee2e24]/30 bg-[#ee2e24]/10 text-[#ee2e24]' : 'landing-glass text-gray-600 hover:text-[#ee2e24]' }}">
                            {{ $city }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-[2fr_1fr]">
                    <div class="landing-glass rounded-lg p-8">
                        <div class="mb-7 flex items-center gap-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#ee2e24]/8 text-[#ee2e24]">
                                <span class="material-symbols-outlined">location_city</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-950"><span id="cityName">{{ $initialCity }}</span> currently has:</h3>
                                <p id="citySubtitle" class="text-sm text-gray-500">{{ $initialCityData['subtitle'] }}</p>
                            </div>
                        </div>

                        <div class="grid gap-8 sm:grid-cols-2">
                            <div>
                                <p id="cityDorms" class="text-4xl font-extrabold text-[#ee2e24]">{{ $initialCityData['dorms'] }}</p>
                                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-gray-500">&bull; Dorms Listed</p>
                                <p class="mt-4 text-sm leading-relaxed text-gray-400">Including premium student hostels, shared flats, and university-affiliated housing blocks.</p>
                            </div>
                            <div>
                                <p id="cityInstitutions" class="text-4xl font-extrabold text-gray-950">{{ $initialCityData['institutions'] }}</p>
                                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.18em] text-gray-500">&bull; Institutions Covered</p>
                                <p id="cityCopy" class="mt-4 text-sm leading-relaxed text-gray-400">{{ $initialCityData['copy'] }}</p>
                            </div>
                        </div>

                        <div class="mt-8 border-t border-black/5 pt-6">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h4 class="text-base font-extrabold text-gray-950">Listed dorms in <span id="cityResultsName">{{ $initialCity }}</span></h4>
                                    <p id="cityAvailabilityMessage" class="mt-1 text-sm text-gray-500">Loading live city listings from the server.</p>
                                </div>
                                <a id="cityViewAllUrl" href="{{ $initialCityData['search_url'] }}" class="inline-flex items-center gap-1 text-sm font-bold text-[#ee2e24]">
                                    View city results
                                    <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                                </a>
                            </div>
                            <div id="cityLoading" class="mt-4 hidden rounded-lg border border-[#ee2e24]/10 bg-[#ee2e24]/5 px-4 py-3 text-sm font-semibold text-[#ee2e24]">
                                Checking available dorms...
                            </div>
                            <div id="cityPropertyResults" class="mt-4 grid gap-3 sm:grid-cols-2"></div>
                            <p id="cityEmptyState" class="mt-4 hidden rounded-lg border border-gray-200 bg-white px-4 py-4 text-sm text-gray-500">
                                No dorms are listed in this city yet. Try another city or view all listings.
                            </p>
                        </div>
                    </div>

                    <div class="landing-glass rounded-lg bg-[#ee2e24]/5 p-8">
                        <span class="inline-flex rounded-full bg-[#ee2e24] px-3 py-1 text-[10px] font-bold uppercase tracking-normal text-white">Special Offer</span>
                        <h3 class="mt-4 text-xl font-bold text-gray-950">Early Bird Student Discount</h3>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600">Book your semester dorm now and get <span class="font-bold text-[#ee2e24]">15% off</span> for the first 3 months.</p>
                        <a href="{{ route('register') }}" class="mt-8 inline-flex w-full items-center justify-center rounded-lg border border-[#ee2e24]/20 bg-white px-4 py-3 text-sm font-bold text-[#ee2e24] transition-colors hover:bg-[#ee2e24] hover:text-white">Claim Discount</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 px-5 py-16">
            <div class="mx-auto max-w-7xl">
                <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-xl">
                        <h2 class="text-3xl font-extrabold tracking-normal text-gray-950">Top Rated Student Homes</h2>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">Highest safety scores and best-in-class amenities as voted by the student community.</p>
                    </div>
                    <a href="{{ route('student.search') }}" class="inline-flex items-center gap-1 text-sm font-bold text-[#ee2e24] transition-transform hover:translate-x-1">
                        View All Listings
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>

                <div class="grid gap-6 lg:grid-cols-4 lg:auto-rows-[260px]">
                    <a href="{{ $cards[0]['url'] }}" class="group landing-card-shadow relative overflow-hidden rounded-lg bg-white lg:col-span-2 lg:row-span-2">
                        <img src="{{ $cards[0]['image'] }}" alt="{{ $cards[0]['title'] }}" class="h-full min-h-[440px] w-full object-cover transition-transform duration-700 group-hover:scale-105 lg:min-h-0">
                        <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-white via-white/55 to-transparent p-6 md:p-8">
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <span class="rounded-sm bg-[#ee2e24] px-2 py-1 text-[10px] font-bold uppercase text-white">{{ $cards[0]['badge'] }}</span>
                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-gray-600">
                                    <span class="material-symbols-outlined text-[15px] text-[#ee2e24]" style="font-variation-settings: 'FILL' 1;">star</span>
                                    {{ $cards[0]['rating'] }} ({{ $cards[0]['reviews'] }})
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-950">{{ $cards[0]['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $cards[0]['location'] }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="text-2xl font-extrabold text-gray-950">BDT {{ $cards[0]['price'] }} <span class="text-sm font-medium text-gray-500">/ month</span></span>
                                <span class="rounded-full bg-[#ee2e24] px-5 py-2 text-sm font-bold text-white">Book Now</span>
                            </div>
                        </div>
                    </a>

                    @foreach($cards->slice(1, 2) as $card)
                        <a href="{{ $card['url'] }}" class="group landing-card-shadow relative min-h-[260px] overflow-hidden rounded-lg bg-white">
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-white via-white/60 to-transparent p-5">
                                <h3 class="font-bold text-gray-950">{{ $card['title'] }}</h3>
                                <p class="text-xs text-gray-600">{{ $card['location'] }}</p>
                                <span class="mt-2 text-sm font-extrabold text-[#ee2e24]">BDT {{ $card['price'] }} <span class="text-[10px] font-medium text-gray-500">/mo</span></span>
                            </div>
                        </a>
                    @endforeach

                    <a href="{{ $cards[3]['url'] }}" class="group landing-card-shadow overflow-hidden rounded-lg bg-white lg:col-span-2 lg:grid lg:grid-cols-2">
                        <div class="min-h-[220px] overflow-hidden lg:min-h-0">
                            <img src="{{ $cards[3]['image'] }}" alt="{{ $cards[3]['title'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        </div>
                        <div class="flex flex-col justify-center p-6">
                            <h3 class="text-xl font-bold text-gray-950">{{ $cards[3]['title'] }}</h3>
                            <p class="mt-1 text-sm text-gray-600">{{ $cards[3]['location'] }}</p>
                            <ul class="mt-5 space-y-2 text-sm text-gray-600">
                                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[17px] text-[#ee2e24]">wifi</span> High-speed WiFi</li>
                                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[17px] text-[#ee2e24]">fitness_center</span> On-site gym</li>
                                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-[17px] text-[#ee2e24]">restaurant</span> 3-meal catering</li>
                            </ul>
                            <div class="mt-6 flex items-center justify-between">
                                <span class="font-extrabold text-gray-950">BDT {{ $cards[3]['price'] }} <span class="text-xs font-medium text-gray-500">/mo</span></span>
                                <span class="text-sm font-bold text-[#ee2e24]">Details</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section id="insights" class="px-5 py-20 md:py-24">
            <div class="mx-auto grid max-w-7xl gap-12 lg:grid-cols-2 lg:items-center">
                <div>
                    <h2 class="max-w-lg text-4xl font-extrabold leading-tight tracking-normal text-gray-950 md:text-5xl">Real-Time Housing Insights</h2>
                    <p class="mt-6 max-w-xl text-base leading-relaxed text-gray-600">
                        We bridge the gap between universities and students by providing transparent, up-to-date data on housing availability across Bangladesh. Our tracking system helps you find a home before the semester starts.
                    </p>
                    <div class="mt-10 grid max-w-lg gap-4 sm:grid-cols-2">
                        <div class="landing-glass rounded-lg border-l-4 border-l-[#ee2e24] p-5">
                            <p class="text-xl font-extrabold text-[#ee2e24]">98%</p>
                            <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-500">Student Satisfaction</p>
                        </div>
                        <div class="landing-glass rounded-lg border-l-4 border-l-gray-900 p-5">
                            <p class="text-xl font-extrabold text-gray-950">24/7</p>
                            <p class="mt-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-500">Emergency Support</p>
                        </div>
                    </div>
                </div>

                <div class="landing-card-shadow rounded-lg bg-white p-4">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-gray-900">
                        <img src="{{ asset('images/landing/insight-room.jpg') }}" alt="Student dorm insight preview" class="h-full w-full object-cover opacity-70">
                        <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(17,24,39,0.15),rgba(45,212,191,0.25))]"></div>
                        <div class="absolute inset-x-6 bottom-6 grid grid-cols-3 gap-3 text-white">
                            <div class="rounded-md bg-white/12 p-3 backdrop-blur-md">
                                <p class="text-lg font-extrabold">8.4k</p>
                                <p class="text-[10px] uppercase tracking-[0.14em] text-white/75">Live beds</p>
                            </div>
                            <div class="rounded-md bg-white/12 p-3 backdrop-blur-md">
                                <p class="text-lg font-extrabold">42</p>
                                <p class="text-[10px] uppercase tracking-[0.14em] text-white/75">Zones</p>
                            </div>
                            <div class="rounded-md bg-white/12 p-3 backdrop-blur-md">
                                <p class="text-lg font-extrabold">3 days</p>
                                <p class="text-[10px] uppercase tracking-[0.14em] text-white/75">Avg match</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-3 py-5">
                        <div class="flex -space-x-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-gray-900 text-xs font-bold text-white">NS</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-[#ee2e24] text-xs font-bold text-white">DU</span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-teal-500 text-xs font-bold text-white">+2k</span>
                        </div>
                        <p class="text-right text-sm italic text-gray-500">"Found my NSU roommate in 3 days!"</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-black/5 bg-white px-5 py-14">
        <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#ee2e24]">DormFinder</a>
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-gray-600">Bangladesh's student housing platform. We make finding your next home as easy as booking a hotel.</p>
                <div class="mt-7 flex gap-3">
                    <a href="mailto:support@dormfinder.com" class="landing-glass flex h-9 w-9 items-center justify-center rounded-full text-gray-600 transition-colors hover:text-[#ee2e24]" aria-label="Email DormFinder">
                        <span class="material-symbols-outlined text-[18px]">alternate_email</span>
                    </a>
                    <a href="{{ route('student.search') }}" class="landing-glass flex h-9 w-9 items-center justify-center rounded-full text-gray-600 transition-colors hover:text-[#ee2e24]" aria-label="Search housing">
                        <span class="material-symbols-outlined text-[18px]">travel_explore</span>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="font-bold text-gray-950">Product</h4>
                <ul class="mt-5 space-y-3 text-sm text-gray-600">
                    <li><a class="hover:text-[#ee2e24]" href="{{ route('student.search') }}">Find Housing</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="{{ $listPropertyUrl }}">List Property</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="{{ route('register', ['role' => 'owner']) }}">Partner with Us</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="{{ route('pricing') }}">DormFinder Pro</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-gray-950">Support</h4>
                <ul class="mt-5 space-y-3 text-sm text-gray-600">
                    <li><a class="hover:text-[#ee2e24]" href="mailto:support@dormfinder.com">Contact Support</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="#insights">Safety Insights</a></li>
                    <li><a class="hover:text-[#ee2e24]" href="{{ route('login') }}">Account Help</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-gray-950">Stay Updated</h4>
                <p class="mt-5 text-sm leading-relaxed text-gray-600">Join our newsletter for student living tips and exclusive discounts.</p>
                <form id="newsletterForm" class="mt-5 flex gap-2">
                    <input id="newsletterEmail" type="email" required placeholder="Email address" class="min-w-0 flex-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm focus:border-[#ee2e24] focus:ring-[#ee2e24]">
                    <button type="submit" class="rounded-lg bg-[#ee2e24] px-4 py-2 text-sm font-bold text-white">Join</button>
                </form>
                <p id="newsletterMessage" class="mt-3 hidden text-sm font-semibold text-[#ee2e24]">Thanks, you are on the list.</p>
            </div>
        </div>
        <p class="mx-auto mt-12 max-w-7xl border-t border-black/5 pt-8 text-center text-xs text-gray-400">&copy; {{ date('Y') }} DormFinder. All rights reserved.</p>
    </footer>

    <a href="mailto:support@dormfinder.com" class="fixed bottom-6 right-6 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#ee2e24] text-white shadow-[0_8px_24px_rgba(238,46,36,0.32)] transition-transform hover:scale-105 active:scale-95" aria-label="Contact support">
        <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">chat_bubble</span>
    </a>
</div>

<script>
    window.landingCityStats = @json($cityStats);
    window.landingCityEndpoint = "{{ url('/landing/cities') }}";

    document.addEventListener('DOMContentLoaded', () => {
        const cityStats = window.landingCityStats || {};
        const cityInput = document.getElementById('landingCityInput');
        const cityScroller = document.getElementById('cityScroller');
        const cityName = document.getElementById('cityName');
        const citySubtitle = document.getElementById('citySubtitle');
        const cityDorms = document.getElementById('cityDorms');
        const cityInstitutions = document.getElementById('cityInstitutions');
        const cityCopy = document.getElementById('cityCopy');
        const cityResultsName = document.getElementById('cityResultsName');
        const cityAvailabilityMessage = document.getElementById('cityAvailabilityMessage');
        const cityViewAllUrl = document.getElementById('cityViewAllUrl');
        const cityLoading = document.getElementById('cityLoading');
        const cityPropertyResults = document.getElementById('cityPropertyResults');
        const cityEmptyState = document.getElementById('cityEmptyState');

        const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[char]));

        const syncThemeIcons = () => {
            const isDark = document.documentElement.classList.contains('dark');
            const desktopIcon = document.getElementById('landingThemeIcon');
            const mobileIcon = document.getElementById('landingMobileThemeIcon');
            if (desktopIcon) desktopIcon.textContent = isDark ? 'dark_mode' : 'light_mode';
            if (mobileIcon) mobileIcon.textContent = isDark ? 'dark_mode' : 'light_mode';
        };

        const toggleLandingTheme = () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeIcons();
        };

        const renderCityProperties = (city, data = {}) => {
            const properties = Array.isArray(data.properties) ? data.properties : [];
            const count = Number(data.available_count ?? data.count ?? properties.length ?? 0);

            if (cityResultsName) cityResultsName.textContent = city;
            if (cityAvailabilityMessage) {
                cityAvailabilityMessage.textContent = count > 0
                    ? `${count} dorm${count === 1 ? '' : 's'} listed in ${city}.`
                    : `No dorms are listed in ${city} yet.`;
            }
            if (cityViewAllUrl) {
                cityViewAllUrl.href = data.search_url || `${window.location.origin}/student/search?city=${encodeURIComponent(city)}`;
            }

            if (!cityPropertyResults || !cityEmptyState) return;

            cityPropertyResults.innerHTML = properties.slice(0, 4).map((property) => `
                <a href="${escapeHtml(property.url)}" class="group flex gap-3 rounded-lg border border-gray-100 bg-white p-3 text-left transition hover:border-[#ee2e24]/30 hover:bg-[#fff7f7]">
                    <img src="${escapeHtml(property.image)}" alt="${escapeHtml(property.title)}" class="h-20 w-24 shrink-0 rounded-md object-cover">
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-extrabold text-gray-950 group-hover:text-[#ee2e24]">${escapeHtml(property.title)}</span>
                        <span class="mt-1 block truncate text-xs text-gray-500">${escapeHtml(property.location)}</span>
                        <span class="mt-2 flex items-center justify-between gap-2 text-xs font-bold">
                            <span class="text-[#ee2e24]">BDT ${escapeHtml(property.price)} /mo</span>
                            <span class="text-gray-400">${escapeHtml(property.rating)} rating</span>
                        </span>
                    </span>
                </a>
            `).join('');

            cityEmptyState.classList.toggle('hidden', properties.length > 0);
        };

        const fetchCityProperties = async (city) => {
            cityLoading?.classList.remove('hidden');

            try {
                const response = await fetch(`${window.landingCityEndpoint}/${encodeURIComponent(city)}/properties`, {
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) throw new Error('City request failed');

                const payload = await response.json();
                const existing = cityStats[city] || {};
                cityStats[city] = {
                    ...existing,
                    available_count: payload.count ?? existing.available_count ?? 0,
                    dorms: String(payload.count ?? existing.dorms ?? 0),
                    search_url: payload.search_url || existing.search_url,
                    properties: payload.properties || [],
                };

                if (cityName?.textContent === city) {
                    cityDorms.textContent = cityStats[city].dorms;
                    renderCityProperties(city, cityStats[city]);
                }
            } catch (error) {
                renderCityProperties(city, cityStats[city] || {});
            } finally {
                cityLoading?.classList.add('hidden');
            }
        };

        const setActiveCity = (button) => {
            const city = button.dataset.city;
            const data = cityStats[city];
            if (!data) return;

            document.querySelectorAll('.city-pill').forEach((pill) => {
                pill.classList.remove('border-[#ee2e24]/30', 'bg-[#ee2e24]/10', 'text-[#ee2e24]');
                pill.classList.add('landing-glass', 'text-gray-600');
            });

            button.classList.remove('landing-glass', 'text-gray-600');
            button.classList.add('border-[#ee2e24]/30', 'bg-[#ee2e24]/10', 'text-[#ee2e24]');

            cityName.textContent = city;
            citySubtitle.textContent = data.subtitle;
            cityDorms.textContent = data.dorms;
            cityInstitutions.textContent = data.institutions;
            cityCopy.textContent = data.copy;
            if (cityInput) cityInput.value = city;
            renderCityProperties(city, data);
            fetchCityProperties(city);
        };

        document.querySelectorAll('.city-pill').forEach((button) => {
            button.addEventListener('click', () => setActiveCity(button));
        });

        const initialCityButton = document.querySelector('.city-pill');
        if (initialCityButton) setActiveCity(initialCityButton);

        document.getElementById('cityScrollPrev')?.addEventListener('click', () => {
            cityScroller?.scrollBy({ left: -260, behavior: 'smooth' });
        });

        document.getElementById('cityScrollNext')?.addEventListener('click', () => {
            cityScroller?.scrollBy({ left: 260, behavior: 'smooth' });
        });

        document.getElementById('landingMobileToggle')?.addEventListener('click', (event) => {
            const menu = document.getElementById('landingMobileMenu');
            const isHidden = menu.classList.toggle('hidden');
            event.currentTarget.setAttribute('aria-expanded', String(!isHidden));
            event.currentTarget.querySelector('.material-symbols-outlined').textContent = isHidden ? 'menu' : 'close';
        });

        document.getElementById('landingThemeToggle')?.addEventListener('click', toggleLandingTheme);
        document.getElementById('landingMobileThemeToggle')?.addEventListener('click', toggleLandingTheme);
        syncThemeIcons();

        document.getElementById('nearMeButton')?.addEventListener('click', () => {
            if (!navigator.geolocation) {
                if (cityInput) cityInput.placeholder = 'Location service is not available';
                return;
            }

            navigator.geolocation.getCurrentPosition(
                () => {
                    if (!cityInput) return;
                    cityInput.value = 'Current location';
                    cityInput.focus();
                },
                () => {
                    if (!cityInput) return;
                    cityInput.placeholder = 'Type your nearest university or area';
                    cityInput.focus();
                },
                { enableHighAccuracy: false, timeout: 6000, maximumAge: 300000 }
            );
        });

        const today = new Date();
        const formatDate = (date) => date.toISOString().slice(0, 10);
        const checkin = document.getElementById('checkinDate');
        const checkout = document.getElementById('checkoutDate');
        if (checkin && checkout) {
            checkin.min = formatDate(today);
            checkout.min = formatDate(today);
            checkin.addEventListener('change', () => {
                checkout.min = checkin.value || formatDate(today);
                if (checkout.value && checkout.value <= checkin.value) {
                    checkout.value = '';
                }
            });
        }

        document.getElementById('newsletterForm')?.addEventListener('submit', (event) => {
            event.preventDefault();
            document.getElementById('newsletterMessage')?.classList.remove('hidden');
            document.getElementById('newsletterEmail').value = '';
        });
    });
</script>
@endsection
