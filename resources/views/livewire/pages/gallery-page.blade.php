<div>
    <section class="pt-32 pb-16 bg-gradient-to-br from-wood-700 to-wood-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 animate-fade-in-up">Galeri</h1>
            <p class="text-cream-200 text-lg animate-fade-in">Dokumentasi workshop, proses produksi, dan hasil furniture rotan kami</p>
        </div>
    </section>

    <section class="py-16 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
                <button wire:click="$set('selectedCategory', '')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === '' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Semua</button>
                <button wire:click="$set('selectedCategory', 'workshop')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'workshop' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Workshop</button>
                <button wire:click="$set('selectedCategory', 'produksi')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'produksi' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Produksi</button>
                <button wire:click="$set('selectedCategory', 'pengiriman')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'pengiriman' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Pengiriman</button>
                <button wire:click="$set('selectedCategory', 'hasil')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'hasil' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Hasil Produksi</button>
            </div>

            <div class="masonry-grid" wire:loading.class="opacity-50">
                @foreach($galleries as $gallery)
                <div class="card-smooth bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200 group">
                    <div class="overflow-hidden">
                        @if($gallery->image)
                        <img src="{{ Storage::disk('public')->url($gallery->image) }}" alt="{{ $gallery->title }}" class="img-smooth w-full object-cover">
                        @else
                        <div class="aspect-[4/3] bg-cream-100 flex items-center justify-center text-wood-300">
                            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <span class="text-xs font-medium text-nature-600 bg-nature-50 px-2 py-1 rounded-full capitalize">{{ $gallery->category }}</span>
                        <h3 class="text-sm font-bold text-wood-800 mt-2">{{ $gallery->title }}</h3>
                        @if($gallery->description)
                        <p class="text-wood-500 text-xs mt-1">{{ $gallery->description }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
