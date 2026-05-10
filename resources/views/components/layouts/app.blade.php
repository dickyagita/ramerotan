<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $metaTitle ?? 'Rame Rotan - Furniture Rotan Berkualitas Sukoharjo' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Rame Rotan memproduksi furniture rotan berkualitas tinggi secara handmade di Sukoharjo.' }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $metaTitle ?? 'Rame Rotan' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Furniture Rotan Berkualitas Tinggi' }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-cream-50 text-wood-800 font-sans antialiased">

    {{-- Navigation --}}
    <nav id="main-navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-white/90 backdrop-blur-lg shadow-sm" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Logo --}}
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-wood-500 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
                    </div>
                    <div>
                        <span class="text-xl font-bold text-wood-700">Rame</span>
                        <span class="text-xl font-bold text-nature-600">Rotan</span>
                    </div>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Beranda</a>
                    <a href="{{ route('about') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Tentang Kami</a>
                    <a href="{{ route('products.index') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Produk</a>
                    <a href="{{ route('gallery') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Galeri</a>
                    <a href="{{ route('articles.index') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Artikel</a>
                    <a href="{{ route('contact') }}" wire:navigate class="nav-link text-sm font-medium text-wood-700 hover:text-wood-500">Kontak</a>
                    <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="btn-smooth btn-glow-nature inline-flex items-center gap-2 bg-nature-600 hover:bg-nature-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.612.638l4.67-1.228A11.947 11.947 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.556-.764-6.343-2.063l-.442-.331-3.088.813.827-3.022-.364-.578A9.953 9.953 0 012 12C2 6.486 6.486 2 12 2s10 4.486 10 10-4.486 10-10 10z"/></svg>
                        WhatsApp
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-wood-700 hover:bg-wood-100 transition-colors">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden pb-4 bg-white/95 backdrop-blur-md rounded-b-2xl shadow-lg -mx-4 px-4">
                <div class="flex flex-col gap-1 pt-2">
                    <a href="{{ route('home') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Beranda</a>
                    <a href="{{ route('about') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Tentang Kami</a>
                    <a href="{{ route('products.index') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Produk</a>
                    <a href="{{ route('gallery') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Galeri</a>
                    <a href="{{ route('articles.index') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Artikel</a>
                    <a href="{{ route('contact') }}" wire:navigate @click="mobileOpen = false" class="px-4 py-3 rounded-xl text-sm font-medium text-wood-700 hover:bg-wood-50 transition-colors">Kontak</a>
                    <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="mx-4 mt-2 flex items-center justify-center gap-2 bg-nature-600 text-white text-sm font-semibold px-5 py-3 rounded-full">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-wood-800 text-cream-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                {{-- About --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-wood-500 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
                        </div>
                        <div>
                            <span class="text-xl font-bold text-white">Rame</span>
                            <span class="text-xl font-bold text-nature-400">Rotan</span>
                        </div>
                    </div>
                    <p class="text-cream-300 text-sm leading-relaxed">Industri produksi furniture berbahan dasar rotan. Handmade berkualitas tinggi dari pengrajin berpengalaman di Sukoharjo.</p>
                </div>

                {{-- Navigation --}}
                <div>
                    <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Navigasi</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Beranda</a></li>
                        <li><a href="{{ route('about') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('products.index') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Produk</a></li>
                        <li><a href="{{ route('gallery') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Galeri</a></li>
                        <li><a href="{{ route('articles.index') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Artikel</a></li>
                        <li><a href="{{ route('contact') }}" wire:navigate class="text-cream-300 hover:text-white text-sm transition-colors">Kontak</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Kontak</h3>
                    <ul class="space-y-3 text-sm text-cream-300">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-nature-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Gesisngan RT 1 RW 9, Kel. Luwang, Kec. Gatak, Kab. Sukoharjo
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0 text-nature-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            081326666168
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0 text-nature-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Senin - Sabtu, 07.30 - 16.30
                        </li>
                    </ul>
                </div>

                {{-- Social --}}
                <div>
                    <h3 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Sosial Media</h3>
                    <div class="flex gap-3">
                        <a href="#" class="social-icon w-10 h-10 bg-wood-700 hover:bg-wood-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-cream-200" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0022 12.06C22 6.53 17.5 2.04 12 2.04Z"/></svg>
                        </a>
                        <a href="#" class="social-icon w-10 h-10 bg-wood-700 hover:bg-wood-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-cream-200" fill="currentColor" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 01-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 017.8 2m-.2 2A3.6 3.6 0 004 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 003.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 110 2.5 1.25 1.25 0 010-2.5M12 7a5 5 0 110 10 5 5 0 010-10m0 2a3 3 0 100 6 3 3 0 000-6z"/></svg>
                        </a>
                        <a href="#" class="social-icon w-10 h-10 bg-wood-700 hover:bg-wood-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-cream-200" fill="currentColor" viewBox="0 0 24 24"><path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0015.54 3h-3.09v12.4a2.592 2.592 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 004.3 1.38V7.3s-1.88.09-3.24-1.48z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Copyright --}}
        <div class="border-t border-wood-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm text-cream-400">&copy; {{ date('Y') }} Rame Rotan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Button --}}
    <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="wa-float fixed bottom-6 right-6 z-50 w-14 h-14 bg-green-500 hover:bg-green-600 rounded-full flex items-center justify-center shadow-2xl" aria-label="Chat WhatsApp">
        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.612.638l4.67-1.228A11.947 11.947 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-2.352 0-4.556-.764-6.343-2.063l-.442-.331-3.088.813.827-3.022-.364-.578A9.953 9.953 0 012 12C2 6.486 6.486 2 12 2s10 4.486 10 10-4.486 10-10 10z"/></svg>
    </a>

    @livewireScripts
</body>
</html>
