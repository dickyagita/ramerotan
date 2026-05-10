<div>
    <section class="pt-32 pb-16 bg-gradient-to-br from-wood-700 to-wood-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 animate-fade-in-up">Katalog Produk</h1>
            <p class="text-cream-200 text-lg animate-fade-in">Jelajahi koleksi furniture rotan berkualitas tinggi</p>
        </div>
    </section>

    <section class="py-16 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-12">
                <div class="flex flex-wrap items-center gap-2">
                    <button wire:click="$set('selectedCategory', '')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === '' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Semua</button>
                    @foreach($categories as $cat)
                    <button wire:click="$set('selectedCategory', '{{ $cat->id }}')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory == $cat->id ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="relative w-full md:w-72">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-wood-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2.5 rounded-full border border-cream-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-wood-300">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" wire:loading.class="opacity-50">
                @forelse($products as $product)
                <a href="{{ route('products.show', $product->slug) }}" wire:navigate class="card-smooth group bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200">
                    <div class="aspect-square overflow-hidden bg-cream-100">
                        @if($product->images && count($product->images))
                            <img src="{{ Storage::disk('public')->url($product->images[0]) }}" alt="{{ $product->name }}" class="img-smooth w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-wood-300"><svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-medium text-nature-600 bg-nature-50 px-2 py-1 rounded-full">{{ $product->category->name }}</span>
                        <h3 class="text-sm font-bold text-wood-800 mt-2 group-hover:text-wood-500 transition-colors">{{ $product->name }}</h3>
                        <p class="text-wood-500 font-bold mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-wood-500 text-lg">Produk tidak ditemukan</p>
                </div>
                @endforelse
            </div>
            <div class="mt-12">{{ $products->links() }}</div>
        </div>
    </section>
</div>
