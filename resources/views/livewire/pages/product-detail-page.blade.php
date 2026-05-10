<div>
    <section class="pt-32 pb-8 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="text-sm text-wood-500 mb-6">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-wood-700">Beranda</a> /
                <a href="{{ route('products.index') }}" wire:navigate class="hover:text-wood-700">Produk</a> /
                <span class="text-wood-700">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <section class="pb-24 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Image Gallery --}}
                <div x-data="{ activeImage: 0 }" data-reveal="left">
                    <div class="aspect-square bg-white rounded-3xl overflow-hidden border border-cream-200 shadow-sm mb-4">
                        @if($product->images && count($product->images))
                            @foreach($product->images as $i => $img)
                            <img x-show="activeImage === {{ $i }}" src="{{ Storage::disk('public')->url($img) }}" alt="{{ $product->name }}" class="w-full h-full object-cover" x-transition>
                            @endforeach
                        @else
                            <div class="w-full h-full flex items-center justify-center text-wood-300">
                                <svg class="w-24 h-24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    @if($product->images && count($product->images) > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($product->images as $i => $img)
                        <button @click="activeImage = {{ $i }}" :class="activeImage === {{ $i }} ? 'ring-2 ring-wood-500' : ''" class="aspect-square rounded-xl overflow-hidden bg-white border border-cream-200">
                            <img src="{{ Storage::disk('public')->url($img) }}" alt="" class="w-full h-full object-cover">
                        </button>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Product Info --}}
                <div data-reveal="right">
                    <span class="inline-block px-3 py-1 bg-nature-100 text-nature-700 text-sm font-medium rounded-full mb-4">{{ $product->category->name }}</span>
                    <h1 class="text-3xl font-bold text-wood-800 mb-4">{{ $product->name }}</h1>
                    <p class="text-3xl font-bold text-wood-500 mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    {{-- Specs --}}
                    <div class="bg-white rounded-2xl p-6 border border-cream-200 mb-6">
                        <h3 class="text-sm font-semibold text-wood-700 uppercase tracking-wider mb-4">Spesifikasi</h3>
                        <div class="space-y-3">
                            @if($product->size)
                            <div class="flex justify-between text-sm"><span class="text-wood-500">Ukuran</span><span class="text-wood-800 font-medium">{{ $product->size }}</span></div>
                            @endif
                            @if($product->material)
                            <div class="flex justify-between text-sm"><span class="text-wood-500">Material</span><span class="text-wood-800 font-medium">{{ $product->material }}</span></div>
                            @endif
                            <div class="flex justify-between text-sm"><span class="text-wood-500">Kategori</span><span class="text-wood-800 font-medium">{{ $product->category->name }}</span></div>
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="prose prose-sm text-wood-600 mb-8 leading-relaxed">
                        {!! nl2br(e($product->description)) !!}
                    </div>

                    {{-- WhatsApp CTA --}}
                    <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk ' . $product->name . '. Bisa info lebih lanjut?') }}" target="_blank" class="btn-smooth btn-glow-green w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-4 rounded-full">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        Pesan via WhatsApp
                    </a>
                </div>
            </div>

            {{-- Related Products --}}
            @if($relatedProducts->count())
            <div class="mt-24" data-reveal>
                <h2 class="text-2xl font-bold text-wood-800 mb-8">Produk Terkait</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rp)
                    <a href="{{ route('products.show', $rp->slug) }}" wire:navigate class="card-smooth group bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200">
                        <div class="aspect-square overflow-hidden bg-cream-100">
                            @if($rp->images && count($rp->images))
                                <img src="{{ Storage::disk('public')->url($rp->images[0]) }}" alt="{{ $rp->name }}" class="img-smooth w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-wood-300"><svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-bold text-wood-800 group-hover:text-wood-500">{{ $rp->name }}</h3>
                            <p class="text-wood-500 font-bold mt-1 text-sm">Rp {{ number_format($rp->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
