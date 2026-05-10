<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            'Kursi Teras Rotan Natural',
            'Kursi Makan Rotan Klasik',
            'Kursi Santai Rotan Premium',
            'Kursi Ayunan Rotan',
            'Meja Tamu Rotan Oval',
            'Meja Makan Rotan Set',
            'Meja Kopi Rotan Minimalis',
            'Meja Sudut Rotan',
            'Rak Buku Rotan 3 Tingkat',
            'Rak Dinding Rotan Dekoratif',
            'Rak Sepatu Rotan',
            'Sofa Rotan 2 Seater',
            'Sofa Rotan L-Shape',
            'Sofa Daybed Rotan',
            'Vas Dekorasi Rotan',
            'Lampu Gantung Rotan',
            'Cermin Dinding Rotan',
            'Keranjang Cucian Rotan',
            'Keranjang Penyimpanan Rotan Set',
            'Set Meja Kursi Cafe Rotan',
            'Bar Stool Rotan',
            'Bench Rotan Panjang',
        ];

        $name = fake()->unique()->randomElement($products);

        $sizes = [
            '80 x 60 x 45 cm',
            '120 x 80 x 75 cm',
            '60 x 60 x 50 cm',
            '150 x 70 x 80 cm',
            '100 x 100 x 45 cm',
            '90 x 50 x 40 cm',
            '200 x 90 x 75 cm',
        ];

        $materials = [
            'Rotan Alami',
            'Rotan Sintetis',
            'Rotan Alami & Kayu Jati',
            'Rotan Alami Premium',
            'Rotan Kombinasi Bambu',
        ];

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->generateDescription($name),
            'price' => fake()->randomElement([
                350000, 450000, 550000, 750000, 850000,
                1200000, 1500000, 1800000, 2500000, 3500000,
                4500000, 5000000, 6500000, 7500000,
            ]),
            'images' => null,
            'size' => fake()->randomElement($sizes),
            'material' => fake()->randomElement($materials),
            'is_featured' => fake()->boolean(30),
            'is_active' => true,
            'meta_title' => $name.' - Rame Rotan',
            'meta_description' => 'Beli '.$name.' berkualitas tinggi dari Rame Rotan. Handmade, bahan premium, harga terjangkau.',
        ];
    }

    /**
     * Generate a realistic product description in Indonesian.
     */
    private function generateDescription(string $name): string
    {
        $descriptions = [
            "Produk {$name} ini dibuat secara handmade oleh pengrajin berpengalaman kami di Sukoharjo. Menggunakan bahan rotan pilihan berkualitas tinggi yang telah melalui proses pengolahan khusus untuk ketahanan maksimal.\n\nSetiap detail dikerjakan dengan cermat untuk menghasilkan furniture yang tidak hanya indah dipandang, tetapi juga nyaman dan tahan lama. Cocok untuk melengkapi ruang tamu, teras, atau area santai Anda.",
            "Hadirkan sentuhan natural dan elegan ke rumah Anda dengan {$name} dari Rame Rotan. Diproduksi menggunakan teknik anyaman tradisional yang telah diwariskan turun-temurun.\n\nMaterial rotan yang kami gunakan dipilih secara selektif untuk memastikan kekuatan dan keindahan alami. Finishing halus dan presisi membuat produk ini sempurna untuk interior modern maupun klasik.",
            "{$name} merupakan salah satu produk unggulan kami yang menggabungkan keindahan desain tradisional dengan sentuhan modern. Setiap unit diproduksi dengan standar kualitas tinggi.\n\nRotan yang digunakan berasal dari sumber terpercaya dan diolah melalui proses anti-rayap serta anti-jamur. Produk ini sangat cocok untuk penggunaan indoor maupun semi-outdoor.",
        ];

        return fake()->randomElement($descriptions);
    }

    /**
     * Mark the product as featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }
}
