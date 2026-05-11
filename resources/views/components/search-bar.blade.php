<div class="max-w-6xl mx-auto bg-white dark:bg-gray-900 rounded-2xl md:rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.3)] flex flex-col md:flex-row items-stretch p-1.5 gap-1 animate-slide-up">
    
    {{-- Location --}}
    <div class="flex-[1.5] flex items-center px-6 py-4 md:py-0 group border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-800">
        <i class="fas fa-university text-brand-muted group-hover:text-brand-green mr-4 transition-colors"></i>
        <div class="flex-1 text-left">
            <label class="block text-[10px] font-bold text-brand-muted uppercase tracking-widest mb-0.5">Location</label>
            <input type="text" id="mainSearchInput" placeholder="Enter University or Area"
                class="w-full bg-transparent border-none focus:ring-0 text-gray-900 dark:text-white text-sm font-semibold placeholder-gray-400 p-0" />
        </div>
    </div>

    {{-- Type Selector (Added for Premium Look) --}}
    <div class="flex-1 flex items-center px-6 py-4 md:py-0 group relative border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-800" x-data="{ showType: false, selectedType: 'All Types' }">
        <i class="fas fa-home text-brand-muted group-hover:text-brand-green mr-4 transition-colors"></i>
        <div class="flex-1 text-left cursor-pointer" @click="showType = !showType">
            <label class="block text-[10px] font-bold text-brand-muted uppercase tracking-widest mb-0.5">Type</label>
            <div class="text-gray-900 dark:text-white text-sm font-semibold" x-text="selectedType"></div>
        </div>
        <input type="hidden" id="typeInput" :value="selectedType === 'All Types' ? '' : selectedType">
        
        <div x-show="showType" @click.away="showType = false" class="absolute top-full left-0 right-0 mt-3 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 p-2 z-50">
            <template x-for="type in ['All Types', 'Single Room', 'Shared Room', 'Apartment', 'Hostel']">
                <button @click="selectedType = type; showType = false" class="w-full text-left px-4 py-2 text-xs font-bold hover:bg-brand-green/10 hover:text-brand-green rounded-lg transition-colors dark:text-white" x-text="type"></button>
            </template>
        </div>
    </div>

    {{-- Price Range (Added for Premium Look) --}}
    <div class="flex-1 flex items-center px-6 py-4 md:py-0 group relative border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-800" x-data="{ showPrice: false, selectedPrice: 'Any Price' }">
        <i class="fas fa-tags text-brand-muted group-hover:text-brand-green mr-4 transition-colors"></i>
        <div class="flex-1 text-left cursor-pointer" @click="showPrice = !showPrice">
            <label class="block text-[10px] font-bold text-brand-muted uppercase tracking-widest mb-0.5">Budget</label>
            <div class="text-gray-900 dark:text-white text-sm font-semibold" x-text="selectedPrice"></div>
        </div>
        <input type="hidden" id="priceInput" :value="selectedPrice === 'Any Price' ? '' : selectedPrice">

        <div x-show="showPrice" @click.away="showPrice = false" class="absolute top-full left-0 right-0 mt-3 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 p-2 z-50">
            <template x-for="price in ['Any Price', '0-3000', '3000-6000', '6000-10000', '10000+']">
                <button @click="selectedPrice = price; showPrice = false" class="w-full text-left px-4 py-2 text-xs font-bold hover:bg-brand-green/10 hover:text-brand-green rounded-lg transition-colors dark:text-white" x-text="price"></button>
            </template>
        </div>
    </div>

    {{-- Guests --}}
    <div class="flex-1 flex items-center px-6 py-4 md:py-0 group relative border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-800" @click.away="showGuestDropdown = false">
        <i class="fas fa-user-friends text-brand-muted group-hover:text-brand-green mr-4 transition-colors"></i>
        <div class="flex-1 text-left cursor-pointer" @click="showGuestDropdown = !showGuestDropdown">
            <label class="block text-[10px] font-bold text-brand-muted uppercase tracking-widest mb-0.5">Students</label>
            <div class="text-gray-900 dark:text-white text-sm font-semibold" x-text="guestCount + ' Pax'"></div>
        </div>
        
        <div x-show="showGuestDropdown" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="absolute top-full left-0 right-0 mt-3 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 p-4 z-50">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm font-bold dark:text-white">Total Students</span>
                <div class="flex items-center gap-3">
                    <button @click="if(guestCount > 1) guestCount--" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-600 flex items-center justify-center hover:bg-gray-50 dark:hover:bg-gray-700">-</button>
                    <span class="w-4 text-center font-bold dark:text-white" x-text="guestCount"></span>
                    <button @click="guestCount++" class="w-8 h-8 rounded-full border border-gray-200 dark:border-gray-600 flex items-center justify-center hover:bg-gray-50 dark:hover:bg-gray-700">+</button>
                </div>
            </div>
            <button @click="showGuestDropdown = false" class="w-full bg-brand-green text-white py-2 rounded-lg font-bold text-xs uppercase tracking-widest">Apply</button>
        </div>
        <input type="hidden" name="guests" :value="guestCount" id="guestInput">
    </div>

    {{-- Search Button --}}
    <div class="p-1">
        <button onclick="performSearch()"
            class="w-full md:w-auto bg-brand-green hover:bg-[#1da850] text-white px-10 py-4 md:h-full rounded-xl md:rounded-full font-black text-base transition-all shadow-xl shadow-brand-green/20 active:scale-95">
            Search
        </button>
    </div>
</div>
