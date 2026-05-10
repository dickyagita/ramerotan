<div>
    <section class="pt-32 pb-16 bg-gradient-to-br from-wood-700 to-wood-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Artikel</h1>
            <p class="text-cream-200 text-lg">Tips, inspirasi, dan informasi seputar furniture rotan</p>
        </div>
    </section>

    <section class="py-16 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-center gap-2 mb-12">
                <button wire:click="$set('selectedCategory', '')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === '' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Semua</button>
                <button wire:click="$set('selectedCategory', 'tips')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'tips' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Tips Furniture</button>
                <button wire:click="$set('selectedCategory', 'perawatan')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'perawatan' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Perawatan</button>
                <button wire:click="$set('selectedCategory', 'desain')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'desain' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Desain Interior</button>
                <button wire:click="$set('selectedCategory', 'inspirasi')" class="filter-pill px-4 py-2 rounded-full text-sm font-medium {{ $selectedCategory === 'inspirasi' ? 'bg-wood-500 text-white' : 'bg-white text-wood-600 border border-cream-200' }}">Inspirasi</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" wire:loading.class="opacity-50">
                @forelse($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" wire:navigate class="card-smooth group bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200">
                    <div class="aspect-video overflow-hidden bg-cream-100">
                        @if($article->image)
                            <img src="{{ Storage::disk('public')->url($article->image) }}" alt="{{ $article->title }}" class="img-smooth w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-wood-300">
                                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-xs font-medium text-nature-600 bg-nature-50 px-2 py-1 rounded-full capitalize">{{ $article->category }}</span>
                            <span class="text-xs text-wood-400">{{ $article->published_at?->format('d M Y') }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-wood-800 group-hover:text-wood-500 transition-colors mb-2">{{ $article->title }}</h3>
                        <p class="text-wood-600 text-sm line-clamp-2">{{ $article->excerpt }}</p>
                    </div>
                </a>
                @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-wood-500 text-lg">Belum ada artikel</p>
                </div>
                @endforelse
            </div>
            <div class="mt-12">{{ $articles->links() }}</div>
        </div>
    </section>
</div>
