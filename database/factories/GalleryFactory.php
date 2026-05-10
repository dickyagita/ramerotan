<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['workshop', 'produksi', 'pengiriman', 'hasil'];
        $category = fake()->randomElement($categories);

        $titles = [
            'workshop' => [
                'Suasana Workshop Rame Rotan',
                'Area Kerja Pengrajin',
                'Gudang Bahan Baku Rotan',
                'Workshop Finishing Produk',
            ],
            'produksi' => [
                'Proses Anyaman Rotan',
                'Tahap Pembentukan Rangka',
                'Proses Finishing Natural',
                'Quality Control Produk',
            ],
            'pengiriman' => [
                'Pengiriman ke Pelanggan Jakarta',
                'Packing Furniture Rotan',
                'Loading Barang ke Ekspedisi',
            ],
            'hasil' => [
                'Set Furniture Cafe Rotan',
                'Kursi Rotan Premium Finished',
                'Interior dengan Furniture Rotan',
                'Display Showroom Rame Rotan',
            ],
        ];

        return [
            'title' => fake()->randomElement($titles[$category]),
            'description' => fake()->sentence(10),
            'image' => null,
            'category' => $category,
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => true,
        ];
    }
}
