<div>
    <section class="pt-32 pb-16 bg-gradient-to-br from-wood-700 to-wood-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Hubungi Kami</h1>
            <p class="text-cream-200 text-lg">Kami siap melayani pertanyaan dan pemesanan Anda</p>
        </div>
    </section>
    <section class="py-16 bg-cream-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div class="bg-white rounded-3xl p-8 border border-cream-200">
                    <h2 class="text-2xl font-bold text-wood-800 mb-6">Kirim Pesan</h2>
                    @if($submitted)
                    <div class="bg-nature-50 border border-nature-200 rounded-2xl p-6 text-center">
                        <p class="text-nature-700 font-semibold">Pesan berhasil dikirim!</p>
                        <p class="text-nature-600 text-sm mt-1">Kami akan segera menghubungi Anda.</p>
                    </div>
                    @else
                    <form wire:submit="submit" class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-wood-700 mb-1">Nama</label>
                            <input wire:model="name" type="text" class="w-full px-4 py-3 rounded-xl border border-cream-200 text-sm focus:ring-2 focus:ring-wood-300 focus:outline-none">
                            @error('name')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-wood-700 mb-1">Email</label>
                            <input wire:model="email" type="email" class="w-full px-4 py-3 rounded-xl border border-cream-200 text-sm focus:ring-2 focus:ring-wood-300 focus:outline-none">
                            @error('email')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-wood-700 mb-1">Telepon</label>
                            <input wire:model="phone" type="text" class="w-full px-4 py-3 rounded-xl border border-cream-200 text-sm focus:ring-2 focus:ring-wood-300 focus:outline-none">
                            @error('phone')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-wood-700 mb-1">Pesan</label>
                            <textarea wire:model="message" rows="4" class="w-full px-4 py-3 rounded-xl border border-cream-200 text-sm focus:ring-2 focus:ring-wood-300 focus:outline-none"></textarea>
                            @error('message')<span class="text-red-500 text-xs">{{ $message }}</span>@enderror
                        </div>
                        <button type="submit" class="w-full bg-wood-500 hover:bg-wood-600 text-white font-semibold py-3 rounded-full transition-all">Kirim Pesan</button>
                    </form>
                    @endif
                </div>
                <div class="space-y-6">
                    <div class="bg-white rounded-3xl p-8 border border-cream-200">
                        <h2 class="text-2xl font-bold text-wood-800 mb-6">Informasi Kontak</h2>
                        <div class="space-y-4 text-sm text-wood-600">
                            <p><strong class="text-wood-800">Alamat:</strong><br>Gesisngan RT 1 RW 9, Kel. Luwang, Kec. Gatak, Kab. Sukoharjo</p>
                            <p><strong class="text-wood-800">WhatsApp:</strong> 081326666168</p>
                            <p><strong class="text-wood-800">Jam Kerja:</strong> Senin - Sabtu, 07.30 - 16.30</p>
                        </div>
                        <a href="https://wa.me/6281326666168?text={{ urlencode('Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.') }}" target="_blank" class="mt-6 w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-full transition-all">Chat WhatsApp</a>
                    </div>
                    <div class="bg-white rounded-3xl overflow-hidden border border-cream-200">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.2!2d110.7!3d-7.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzYnMDAuMCJTIDExMMKwNDInMDAuMCJF!5e0!3m2!1sid!2sid!4v1" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" class="w-full"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
