<div class="mt-12">
    <p class="text-brand-muted text-[11px] font-bold uppercase tracking-[0.2em] mb-6 animate-fade-in">Quick Search by City</p>
    <div class="flex flex-wrap justify-center gap-3 max-w-5xl mx-auto animate-fade-in-up">
        <template x-for="city in Object.keys(cityData)" :key="city">
            <button 
                @click="selectedCity = city"
                :class="selectedCity === city ? 'bg-brand-green text-white border-brand-green shadow-lg shadow-brand-green/30' : 'bg-white/5 text-white border-white/10 hover:bg-white/10 hover:border-white/30'"
                class="px-5 py-2 rounded-full text-xs font-bold border transition-all duration-300"
                x-text="city">
            </button>
        </template>
    </div>
</div>
