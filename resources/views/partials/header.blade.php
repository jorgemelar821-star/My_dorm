@php
$user = Auth::user();
$isOwner = $user?->isOwner();
$initials = $user
    ? collect(explode(' ', $user->name))->map(fn($s) => strtoupper(substr($s,0,1)))->take(2)->join('')
    : '';
$dashboardRoute = $isOwner ? route('owner.dashboard') : ($user ? route('student.dashboard') : '#');

// Define $navLinks with fallback values to prevent undefined variable error
$navLinks = [
    'Home' => route('home'),
    'Search' => route('student.search'),
    'Pricing' => route('pricing'),
];

// Determine active link for highlighting
$current = request()->routeIs('home') ? 'Home' :
           (request()->routeIs('student.search') ? 'Search' : 'Pricing');
@endphp

<style>
    /* Enhanced glassmorphism for sticky header */
    #siteHeader {
        background: transparent;
        backdrop-filter: none;
        border-bottom: 1px solid transparent;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: sticky;
        top: 0;
        width: 100%;
    }
    #siteHeader.scrolled {
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
        box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.1) !important;
    }
    .dark #siteHeader.scrolled {
        background: rgba(15, 23, 42, 0.8) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
    }
    .nav-link-active {
        @apply bg-booking-light-blue text-white shadow-md rounded-lg px-3 py-2;
    }
    .city-pill:hover {
        animation: cityPulse 1.2s ease-in-out infinite;
        box-shadow: 0 0 12px rgba(34, 197, 94, 0.4) !important;
        background-color: rgba(34, 197, 94, 0.1) !important;
    }
    @keyframes cityPulse {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-2px) scale(1.03); }
    }
</style>

<header id="siteHeader" class="z-50 transition-all duration-500">
    <div class="max-w-[1400px] mx-auto px-5 lg:px-8">
        <div class="header-inner flex items-center justify-between h-14 transition-all duration-300" style="height:70px;">
            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                <img src="{{ asset('images/logo.svg') }}" alt="DormFinder Logo" class="h-10 w-auto">
            </a>

            {{-- CENTER NAVIGATION --}}
            <nav class="hidden md:flex flex-1 items-center gap-8 justify-center whitespace-nowrap">
                <a href="{{ $navLinks['Home'] }}"
                   class="relative text-base font-medium text-gray-700 dark:text-gray-300 group hover:text-[#ed1c24] transition-colors">
                    Home
                    @if($current === 'Home')
                    <span class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 translate-y-1 rounded-full bg-booking-light-blue w-5 h-5"></span>
                    @endif
                </a>
                <a href="{{ $navLinks['Search'] }}"
                   class="relative text-base font-medium text-gray-700 dark:text-gray-300 group hover:text-[#ed1c24] transition-colors">
                    Search
                    @if($current === 'Search')
                    <span class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 translate-y-1 rounded-full bg-booking-light-blue w-5 h-5"></span>
                    @endif
                </a>
                <a href="{{ $navLinks['Pricing'] }}"
                   class="relative text-base font-medium text-gray-700 dark:text-gray-300 group hover:text-[#ed1c24] transition-colors">
                    Pricing
                </a>
            </nav>

            {{-- RIGHT ACTIONS --}}
            <div class="flex items-center gap-2 sm:gap-4 lg:gap-6">
                {{-- Language Selector --}}
                <button class="hidden sm:flex w-10 h-10 items-center justify-center rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                    <i class="fas fa-globe text-base text-gray-400"></i>
                </button>

                {{-- Theme Toggle --}}
                <button id="themeToggle" onclick="toggleTheme()" title="Toggle Theme"
                    class="hidden sm:flex w-10 h-10 items-center justify-center rounded-full text-gray-400 hover:text-booking-light-blue hover:bg-blue-50 dark:hover:bg-white/5 transition-all duration-200">
                    <i id="themeIcon" class="fas fa-moon text-base"></i>
                </button>

                {{-- Divider --}}
                <div class="hidden sm:block w-px h-6 bg-gray-200 dark:bg-gray-700 mx-1"></div>

                {{-- Login/Signup or Profile --}}
                @auth
                <div class="relative" id="profileWrapper">
                    <button onclick="toggleProfileMenu(event)"
                        class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 hover:shadow-sm transition-all duration-300 group">
                        <div
                            class="w-8 h-8 rounded-full bg-[#ed1c24] flex items-center justify-center text-white text-[11px] font-bold shrink-0">
                                {{ $initials }}
                            </div>
                            <div class="hidden sm:block text-left leading-tight">
                                <p class="text-xs font-bold text-gray-800 dark:text-white truncate max-w-[80px]">{{ $user->name }}</p>
                            </div>
                        <i class="fas fa-chevron-down text-[9px] text-gray-400"></i>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div id="profileDropdownMenu"
                        class="hidden absolute right-0 top-full mt-3 w-60 bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-100 dark:border-gray-800 py-2 z-50 dropdown-enter">
                        <div class="px-4 py-3 mb-1">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-[#ed1c24] flex items-center justify-center text-white text-sm font-bold shrink-0">
                                    {{ $initials }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                                    <p class="text-[11px] text-gray-400 truncate">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800 mx-3"></div>

                        <div class="py-1.5 px-1.5">
                            <a href="{{ $dashboardRoute }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#ed1c24] transition-all">
                                <i class="fas fa-th-large w-4 text-center text-gray-400"></i> Dashboard
                            </a>
                            @if($isOwner)
                            <a href="{{ route('owner.properties.index') }}"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#ed1c24] transition-all">
                                <i class="fas fa-building w-4 text-center text-gray-400"></i> My Properties
                            </a>
                            @endif
                        </div>

                        <div class="h-px bg-gray-100 dark:bg-gray-800 mx-3"></div>

                        <div class="py-1.5 px-1.5">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                                    <i class="fas fa-sign-out-alt w-4 text-center"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @else
                {{-- Guest: Login + Register --}}
                <div class="hidden md:flex items-center gap-4 border-l border-gray-200 dark:border-gray-800 pl-6 ml-2">
                    <a href="{{ route('login') }}"
                        class="flex items-center gap-2 text-[13px] font-bold text-gray-800 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">
                        <i class="far fa-user-circle text-lg"></i> Login / Signup
                    </a>
                </div>
                @endauth

                {{-- Mobile Hamburger --}}
                <button onclick="toggleMobileMenu()"
                    class="md:hidden w-9 h-9 rounded-lg flex items-center justify-center text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors ml-1">
                    <i id="mobileMenuIcon" class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <div id="mobileMenu" class="hidden md:hidden border-t border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 px-5 py-4 shadow-lg">
        <nav class="flex flex-col gap-3 text-sm font-semibold">
            <a href="{{ $navLinks['Home'] }}" class="text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">Home</a>
            <a href="{{ $navLinks['Search'] }}" class="text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">Search</a>
            <a href="{{ $navLinks['Pricing'] }}" class="text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">Pricing</a>
            <button type="button" onclick="toggleTheme()" class="flex items-center gap-2 text-left text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">
                <i class="fas fa-moon text-sm"></i> Toggle Theme
            </button>
            @auth
                <a href="{{ $dashboardRoute }}" class="text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-200 hover:text-[#ed1c24] transition-colors">Login / Signup</a>
            @endauth
        </nav>
    </div>
</header>

<script>
    // ── Theme ──
    function toggleTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateThemeIcon();
    }
    function updateThemeIcon() {
        const icon = document.getElementById('themeIcon');
        if (!icon) return;
        icon.className = document.documentElement.classList.contains('dark')
            ? 'fas fa-sun text-base text-amber-400'
            : 'fas fa-moon text-base';
    }

    // ── Profile Dropdown ──
    function toggleProfileMenu(e) {
        e?.stopPropagation();
        const menu = document.getElementById('profileDropdownMenu');
        if (!menu) return;
        menu.classList.toggle('hidden');
        if (!menu.classList.contains('hidden')) menu.classList.add('dropdown-enter');
        else menu.classList.remove('dropdown-enter');
    }
    document.addEventListener('click', (e) => {
        const menu = document.getElementById('profileDropdownMenu');
        if (menu && !e.target.closest('#profileWrapper')) {
            menu.classList.add('hidden');
            menu.classList.remove('dropdown-enter');
        }
    });

    // ── Mobile Menu ──
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('mobileMenuIcon');
        if (!menu) return;
        const nowHidden = menu.classList.toggle('hidden');
        if (icon) icon.className = nowHidden ? 'fas fa-bars text-lg' : 'fas fa-times text-lg';
    }

    // ── Gradient Background On Scroll ──
    document.addEventListener('scroll', () => {
        const header = document.getElementById('siteHeader');
        if (!header) return;
        if (window.scrollY > 50) header.classList.add('scrolled');
        else header.classList.remove('scrolled');
    });

    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
        updateThemeIcon();
    });
</script>
