<?php

namespace Database\Factories;

use App\Models\HeroBanner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroBanner>
 */
class HeroBannerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $banners = [
            [
                'title' => 'Furniture Rotan Berkualitas Tinggi',
                'subtitle' => 'Handmade oleh pengrajin berpengalaman dengan bahan rotan pilihan terbaik dari Sukoharjo',
                'cta_text' => 'Lihat Katalog',
                'cta_url' => '/produk',
            ],
            [
                'title' => 'Sentuhan Natural untuk Rumah Anda',
                'subtitle' => 'Koleksi furniture rotan premium yang menggabungkan keindahan alam dengan desain modern',
                'cta_text' => 'Hubungi Kami',
                'cta_url' => '/kontak',
            ],
            [
                'title' => 'Custom Design Sesuai Keinginan',
                'subtitle' => 'Wujudkan furniture rotan impian Anda dengan layanan custom design dari Rame Rotan',
                'cta_text' => 'Konsultasi Gratis',
                'cta_url' => 'https://wa.me/6281326666168',
            ],
        ];

        $banner = fake()->randomElement($banners);

        return [
            'title' => $banner['title'],
            'subtitle' => $banner['subtitle'],
            'image' => null,
            'cta_text' => $banner['cta_text'],
            'cta_url' => $banner['cta_url'],
            'sort_order' => fake()->numberBetween(0, 5),
            'is_active' => true,
        ];
    }
}
