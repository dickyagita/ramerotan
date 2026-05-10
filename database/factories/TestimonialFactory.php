<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $testimonials = [
            [
                'name' => 'Budi Santoso',
                'position' => 'Pemilik Kafe, Yogyakarta',
                'content' => 'Furniture rotan dari Rame Rotan benar-benar berkualitas tinggi. Kami memesan set meja kursi untuk kafe kami dan hasilnya sangat memuaskan. Pelanggan kami sering memuji dekorasi kafe kami.',
                'rating' => 5,
            ],
            [
                'name' => 'Sari Dewi',
                'position' => 'Interior Designer',
                'content' => 'Sebagai interior designer, saya sangat selektif dalam memilih furniture. Rame Rotan selalu memberikan produk terbaik dengan finishing yang rapi dan desain yang elegan. Recommended!',
                'rating' => 5,
            ],
            [
                'name' => 'Ahmad Hidayat',
                'position' => 'Pemilik Villa, Bali',
                'content' => 'Sudah 3 kali pesan furniture rotan di sini. Kualitasnya konsisten bagus, harganya juga sangat bersahabat dibandingkan tempat lain. Pengiriman ke Bali juga aman dan tepat waktu.',
                'rating' => 5,
            ],
            [
                'name' => 'Rina Kusuma',
                'position' => 'Ibu Rumah Tangga, Solo',
                'content' => 'Saya pesan kursi teras rotan dan meja tamu. Barangnya sangat bagus, kokoh dan nyaman. Proses pemesanan juga mudah lewat WhatsApp. Terima kasih Rame Rotan!',
                'rating' => 4,
            ],
            [
                'name' => 'Dimas Prasetyo',
                'position' => 'Pemilik Resort, Semarang',
                'content' => 'Kami mempercayakan kebutuhan furniture resort kami kepada Rame Rotan. Mereka sangat profesional, bisa custom sesuai kebutuhan, dan hasilnya selalu memuaskan.',
                'rating' => 5,
            ],
            [
                'name' => 'Linda Wijaya',
                'position' => 'Pemilik Restoran, Jakarta',
                'content' => 'Produk Rame Rotan memberikan sentuhan natural yang cantik untuk restoran saya. Tamu-tamu sering bertanya furniture ini beli dimana. Pasti akan repeat order lagi!',
                'rating' => 5,
            ],
        ];

        $testimonial = fake()->randomElement($testimonials);

        return [
            'name' => $testimonial['name'],
            'position' => $testimonial['position'],
            'content' => $testimonial['content'],
            'avatar' => null,
            'rating' => $testimonial['rating'],
            'is_active' => true,
        ];
    }
}
