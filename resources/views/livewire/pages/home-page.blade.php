<div>
    {{-- Hero Section --}}
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 bg-gradient-to-br from-wood-800/90 via-wood-700/80 to-nature-800/70"></div>
        <div class="absolute inset-0 hero-parallax opacity-30" style="background-image: url('https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=1920&q=80')"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="animate-fade-in-up">
                <span class="inline-block px-4 py-1.5 bg-white/10 backdrop-blur-sm rounded-full text-cream-200 text-sm font-medium mb-6 border border-white/20">🪑 Handmade Furniture Rotan Berkualitas</span>
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    {{ $banners->first()?->title ?? 'Furniture Rotan Berkualitas Tinggi' }}
                </h1>
                <p class="text-lg md:text-xl text-cream-200 max-w-2xl mx-auto mb-10 leading-relaxed">
                    {{ $banners->first()?->subtitle ?? 'Handmade oleh pengrajin berpengalaman dengan bahan rotan pilihan terbaik dari Sukoharjo' }}
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('products.index') }}" wire:navigate class="btn-smooth btn-glow-wood inline-flex items-center gap-2 bg-wood-500 hover:bg-wood-600 text-white font-semibold px-8 py-4 rounded-full">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        Lihat Katalog
                    </a>
                    <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="btn-smooth btn-glow-green inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-4 rounded-full">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        Hubungi WhatsApp
                    </a>
                </div>
            </div>
        </div>
        {{-- Decorative bottom wave --}}
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 120L60 105C120 90 240 60 360 52.5C480 45 600 60 720 67.5C840 75 960 75 1080 67.5C1200 60 1320 45 1380 37.5L1440 30V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="currentColor" class="text-cream-50"/></svg>
        </div>
    </section>

    {{-- Tentang Usaha --}}
    <section class="py-24 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-reveal="left">
                    <div class="relative">
                        <div class="bg-wood-200 rounded-3xl aspect-[4/3] overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1631679706909-1844bbd07221?w=800&q=80" alt="Workshop Rame Rotan" class="w-full h-full object-cover">
                        </div>
                        <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-xl p-6 max-w-[200px]">
                            <div class="text-3xl font-bold text-wood-600">10+</div>
                            <div class="text-sm text-wood-500">Tahun Pengalaman</div>
                        </div>
                    </div>
                </div>
                <div data-reveal="right">
                    <span class="inline-block px-3 py-1 bg-nature-100 text-nature-700 text-sm font-medium rounded-full mb-4">Tentang Kami</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-wood-800 mb-6">Kerajinan Rotan <span class="text-wood-500">Berkualitas</span> dari Sukoharjo</h2>
                    <p class="text-wood-600 leading-relaxed mb-6">Rame Rotan adalah industri produksi furniture berbahan dasar rotan yang berlokasi di Sukoharjo, Jawa Tengah. Didirikan oleh Bapak Purwanto, usaha ini telah menghasilkan berbagai produk furniture rotan berkualitas tinggi yang dikerjakan secara handmade oleh pengrajin berpengalaman.</p>
                    <p class="text-wood-600 leading-relaxed mb-8">Kami berkomitmen menggunakan bahan rotan pilihan terbaik dan teknik anyaman tradisional untuk menghasilkan furniture yang tidak hanya indah, tetapi juga kuat dan tahan lama.</p>
                    <a href="{{ route('about') }}" wire:navigate class="inline-flex items-center gap-2 text-wood-600 font-semibold hover:text-wood-500 transition-colors">
                        Selengkapnya
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-reveal>
                <span class="inline-block px-3 py-1 bg-wood-100 text-wood-700 text-sm font-medium rounded-full mb-4">Mengapa Kami</span>
                <h2 class="text-3xl md:text-4xl font-bold text-wood-800">Keunggulan <span class="text-wood-500">Rame Rotan</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                $advantages = [
                    ['icon' => '✋', 'title' => 'Handmade', 'desc' => 'Setiap produk dikerjakan secara handmade oleh pengrajin berpengalaman dengan ketelitian tinggi.'],
                    ['icon' => '🌿', 'title' => 'Bahan Berkualitas', 'desc' => 'Menggunakan rotan pilihan terbaik yang telah melalui proses pengolahan khusus.'],
                    ['icon' => '🎨', 'title' => 'Custom Design', 'desc' => 'Menerima pesanan custom sesuai desain dan kebutuhan pelanggan.'],
                    ['icon' => '💰', 'title' => 'Harga Terjangkau', 'desc' => 'Harga langsung dari produsen tanpa perantara, lebih terjangkau.'],
                    ['icon' => '🏭', 'title' => 'Produksi Sendiri', 'desc' => 'Workshop produksi sendiri dengan quality control ketat di setiap tahap.'],
                    ['icon' => '🚚', 'title' => 'Pengiriman Aman', 'desc' => 'Packing rapi dan pengiriman ke seluruh Indonesia dengan aman.'],
                ];
                @endphp
                @foreach($advantages as $i => $adv)
                <div data-reveal data-reveal-delay="{{ $i + 1 }}" class="advantage-card bg-cream-50 rounded-2xl p-8 border border-cream-200">
                    <div class="advantage-icon text-4xl mb-4">{{ $adv['icon'] }}</div>
                    <h3 class="text-lg font-bold text-wood-800 mb-2">{{ $adv['title'] }}</h3>
                    <p class="text-wood-600 text-sm leading-relaxed">{{ $adv['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Produk Unggulan --}}
    <section class="py-24 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-16" data-reveal>
                <div>
                    <span class="inline-block px-3 py-1 bg-wood-100 text-wood-700 text-sm font-medium rounded-full mb-4">Koleksi Terbaik</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-wood-800">Produk <span class="text-wood-500">Unggulan</span></h2>
                </div>
                <a href="{{ route('products.index') }}" wire:navigate class="hidden md:inline-flex items-center gap-2 text-wood-600 font-semibold hover:text-wood-500 transition-colors">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $i => $product)
                <a href="{{ route('products.show', $product->slug) }}" wire:navigate data-reveal data-reveal-delay="{{ ($i % 4) + 1 }}" class="card-smooth group bg-white rounded-2xl overflow-hidden shadow-sm border border-cream-200">
                    <div class="aspect-square overflow-hidden bg-cream-100">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ Storage::disk('public')->url($product->images[0]) }}" alt="{{ $product->name }}" class="img-smooth w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-wood-300">
                                <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-medium text-nature-600 bg-nature-50 px-2 py-1 rounded-full">{{ $product->category->name }}</span>
                        <h3 class="text-sm font-bold text-wood-800 mt-2 group-hover:text-wood-500 transition-colors">{{ $product->name }}</h3>
                        <p class="text-wood-500 font-bold mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="mt-8 text-center md:hidden">
                <a href="{{ route('products.index') }}" wire:navigate class="inline-flex items-center gap-2 bg-wood-500 hover:bg-wood-600 text-white font-semibold px-6 py-3 rounded-full transition-all duration-300">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-reveal>
                <span class="inline-block px-3 py-1 bg-nature-100 text-nature-700 text-sm font-medium rounded-full mb-4">Testimoni</span>
                <h2 class="text-3xl md:text-4xl font-bold text-wood-800">Kata <span class="text-wood-500">Pelanggan Kami</span></h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($testimonials as $i => $testimonial)
                <div data-reveal data-reveal-delay="{{ ($i % 3) + 1 }}" class="card-smooth bg-cream-50 rounded-2xl p-8 border border-cream-200">
                    <div class="flex items-center gap-1 mb-4">
                        @for($s = 0; $s < $testimonial->rating; $s++)
                        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-wood-600 text-sm leading-relaxed mb-6 italic">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-wood-300 rounded-full flex items-center justify-center text-white font-bold text-sm">
                            {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-wood-800">{{ $testimonial->name }}</div>
                            <div class="text-xs text-wood-500">{{ $testimonial->position }}</div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-24 bg-gradient-to-br from-wood-700 to-wood-800 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-reveal>
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Tertarik dengan Produk Kami?</h2>
            <p class="text-cream-200 text-lg mb-10 max-w-2xl mx-auto">Hubungi kami sekarang untuk konsultasi gratis, pemesanan, atau informasi lebih lanjut tentang furniture rotan berkualitas.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="btn-smooth btn-glow-green inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-4 rounded-full">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                    Chat via WhatsApp
                </a>
                <a href="{{ route('contact') }}" wire:navigate class="btn-smooth inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold px-8 py-4 rounded-full border border-white/30">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </section>
</div>
