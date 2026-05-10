<div>
    <section class="pt-32 pb-8 bg-cream-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-wood-500 mb-6">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-wood-700">Beranda</a> /
                <a href="{{ route('articles.index') }}" wire:navigate class="hover:text-wood-700">Artikel</a> /
                <span class="text-wood-700">{{ Str::limit($article->title, 40) }}</span>
            </nav>
        </div>
    </section>

    <section class="pb-24 bg-cream-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="bg-white rounded-3xl overflow-hidden shadow-sm border border-cream-200">
                @if($article->image)
                <div class="aspect-video overflow-hidden">
                    <img src="{{ Storage::disk('public')->url($article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
                @endif
                <div class="p-8 md:p-12">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-xs font-medium text-nature-600 bg-nature-50 px-2 py-1 rounded-full capitalize">{{ $article->category }}</span>
                        <span class="text-xs text-wood-400">{{ $article->published_at?->format('d M Y') }}</span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-wood-800 mb-6">{{ $article->title }}</h1>
                    @if($article->excerpt)
                    <p class="text-lg text-wood-600 mb-8 leading-relaxed border-l-4 border-wood-300 pl-4 italic">{{ $article->excerpt }}</p>
                    @endif
                    <div class="prose prose-lg max-w-none text-wood-600 prose-headings:text-wood-800 prose-a:text-wood-500">
                        {!! $article->content !!}
                    </div>
                </div>
            </article>

            {{-- Related Articles --}}
            @if($relatedArticles->count())
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-wood-800 mb-8">Artikel Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedArticles as $ra)
                    <a href="{{ route('articles.show', $ra->slug) }}" wire:navigate class="card-smooth group bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200">
                        <div class="aspect-video bg-cream-100 overflow-hidden">
                            @if($ra->image)
                                <img src="{{ Storage::disk('public')->url($ra->image) }}" alt="{{ $ra->title }}" class="img-smooth w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-wood-300">
                                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-wood-800 group-hover:text-wood-500">{{ $ra->title }}</h3>
                            <span class="text-xs text-wood-400 mt-1">{{ $ra->published_at?->format('d M Y') }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
