<div x-show="selectedCity" 
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-10 scale-95"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     class="mt-12 max-w-lg mx-auto"
     style="display: none;">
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
        
        <button @click="window.location.href='/student/search?location=' + selectedCity" 
                class="mt-6 w-full flex items-center justify-center gap-2 text-xs font-bold text-brand-green hover:text-white transition-colors">
            View Listings in <span x-text="selectedCity"></span> <i class="fas fa-arrow-right text-[10px]"></i>
        </button>
    </div>
</div>
