<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\HeroBanner;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin Rame Rotan',
            'email' => 'admin@ramerotan.com',
        ]);

        // Categories
        $categories = [
            ['name' => 'Kursi Rotan', 'description' => 'Koleksi kursi rotan handmade berkualitas tinggi untuk berbagai kebutuhan.', 'sort_order' => 1],
            ['name' => 'Meja Rotan', 'description' => 'Meja rotan elegan dengan berbagai ukuran dan desain modern.', 'sort_order' => 2],
            ['name' => 'Rak Rotan', 'description' => 'Rak rotan fungsional dan dekoratif untuk penyimpanan stylish.', 'sort_order' => 3],
            ['name' => 'Sofa Rotan', 'description' => 'Sofa rotan nyaman dan premium untuk ruang tamu dan teras.', 'sort_order' => 4],
            ['name' => 'Dekorasi Rotan', 'description' => 'Aksesori dekorasi rotan untuk mempercantik interior rumah Anda.', 'sort_order' => 5],
            ['name' => 'Keranjang Rotan', 'description' => 'Keranjang rotan serbaguna untuk penyimpanan dan dekorasi.', 'sort_order' => 6],
            ['name' => 'Furniture Cafe', 'description' => 'Set furniture rotan khusus untuk kafe, restoran, dan area komersial.', 'sort_order' => 7],
        ];

        $categoryModels = [];
        foreach ($categories as $i => $cat) {
            $categoryModels[$cat['name']] = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'image' => 'categories/category-'.($i + 1).'.jpg',
                'sort_order' => $cat['sort_order'],
                'is_active' => true,
            ]);
        }

        // Products
        $products = [
            ['name' => 'Kursi Teras Rotan Natural', 'category' => 'Kursi Rotan', 'price' => 850000, 'size' => '60 x 55 x 80 cm', 'material' => 'Rotan Alami', 'featured' => true],
            ['name' => 'Kursi Makan Rotan Klasik', 'category' => 'Kursi Rotan', 'price' => 650000, 'size' => '45 x 50 x 90 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Kursi Santai Rotan Premium', 'category' => 'Kursi Rotan', 'price' => 1200000, 'size' => '70 x 75 x 100 cm', 'material' => 'Rotan Alami Premium', 'featured' => true],
            ['name' => 'Kursi Ayunan Rotan', 'category' => 'Kursi Rotan', 'price' => 2500000, 'size' => '100 x 80 x 120 cm', 'material' => 'Rotan Alami & Besi', 'featured' => true],
            ['name' => 'Meja Tamu Rotan Oval', 'category' => 'Meja Rotan', 'price' => 1500000, 'size' => '120 x 60 x 45 cm', 'material' => 'Rotan Alami & Kaca', 'featured' => true],
            ['name' => 'Meja Makan Rotan Set', 'category' => 'Meja Rotan', 'price' => 3500000, 'size' => '150 x 90 x 75 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Meja Kopi Rotan Minimalis', 'category' => 'Meja Rotan', 'price' => 750000, 'size' => '80 x 80 x 40 cm', 'material' => 'Rotan Alami', 'featured' => true],
            ['name' => 'Meja Sudut Rotan', 'category' => 'Meja Rotan', 'price' => 450000, 'size' => '40 x 40 x 55 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Rak Buku Rotan 3 Tingkat', 'category' => 'Rak Rotan', 'price' => 1800000, 'size' => '80 x 35 x 120 cm', 'material' => 'Rotan & Kayu Jati', 'featured' => false],
            ['name' => 'Rak Dinding Rotan Dekoratif', 'category' => 'Rak Rotan', 'price' => 350000, 'size' => '60 x 15 x 40 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Rak Sepatu Rotan', 'category' => 'Rak Rotan', 'price' => 550000, 'size' => '70 x 30 x 60 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Sofa Rotan 2 Seater', 'category' => 'Sofa Rotan', 'price' => 4500000, 'size' => '140 x 70 x 80 cm', 'material' => 'Rotan Alami Premium', 'featured' => true],
            ['name' => 'Sofa Rotan L-Shape', 'category' => 'Sofa Rotan', 'price' => 7500000, 'size' => '250 x 180 x 80 cm', 'material' => 'Rotan Alami Premium', 'featured' => true],
            ['name' => 'Sofa Daybed Rotan', 'category' => 'Sofa Rotan', 'price' => 5500000, 'size' => '200 x 90 x 75 cm', 'material' => 'Rotan Alami Premium', 'featured' => false],
            ['name' => 'Lampu Gantung Rotan', 'category' => 'Dekorasi Rotan', 'price' => 450000, 'size' => '35 x 35 x 40 cm', 'material' => 'Rotan Alami', 'featured' => true],
            ['name' => 'Cermin Dinding Rotan', 'category' => 'Dekorasi Rotan', 'price' => 350000, 'size' => '60 x 60 cm', 'material' => 'Rotan & Kaca', 'featured' => false],
            ['name' => 'Vas Dekorasi Rotan', 'category' => 'Dekorasi Rotan', 'price' => 175000, 'size' => '25 x 25 x 35 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Keranjang Cucian Rotan', 'category' => 'Keranjang Rotan', 'price' => 250000, 'size' => '40 x 40 x 55 cm', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Keranjang Penyimpanan Set', 'category' => 'Keranjang Rotan', 'price' => 350000, 'size' => 'S/M/L', 'material' => 'Rotan Alami', 'featured' => false],
            ['name' => 'Set Meja Kursi Cafe Rotan', 'category' => 'Furniture Cafe', 'price' => 3500000, 'size' => 'Meja 80x80cm + 4 Kursi', 'material' => 'Rotan Alami Premium', 'featured' => true],
            ['name' => 'Bar Stool Rotan', 'category' => 'Furniture Cafe', 'price' => 750000, 'size' => '40 x 40 x 75 cm', 'material' => 'Rotan & Besi', 'featured' => false],
            ['name' => 'Bench Rotan Panjang', 'category' => 'Furniture Cafe', 'price' => 1800000, 'size' => '150 x 45 x 45 cm', 'material' => 'Rotan Alami', 'featured' => false],
        ];

        $descriptions = [
            'Produk handmade berkualitas tinggi dari pengrajin berpengalaman kami di Sukoharjo. Menggunakan bahan rotan pilihan yang telah melalui proses pengolahan khusus untuk ketahanan maksimal. Setiap detail dikerjakan dengan cermat untuk menghasilkan furniture yang tidak hanya indah dipandang, tetapi juga nyaman dan tahan lama.',
            'Hadirkan sentuhan natural dan elegan ke rumah Anda dengan produk dari Rame Rotan. Diproduksi menggunakan teknik anyaman tradisional yang telah diwariskan turun-temurun. Material rotan yang kami gunakan dipilih secara selektif untuk memastikan kekuatan dan keindahan alami.',
            'Produk unggulan kami yang menggabungkan keindahan desain tradisional dengan sentuhan modern. Setiap unit diproduksi dengan standar kualitas tinggi. Rotan yang digunakan berasal dari sumber terpercaya dan diolah melalui proses anti-rayap serta anti-jamur.',
        ];

        foreach ($products as $i => $product) {
            $imgIndex = ($i % 22) + 1;
            Product::create([
                'category_id' => $categoryModels[$product['category']]->id,
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => fake()->randomElement($descriptions),
                'price' => $product['price'],
                'images' => ['products/product-'.$imgIndex.'.jpg'],
                'size' => $product['size'],
                'material' => $product['material'],
                'is_featured' => $product['featured'],
                'is_active' => true,
                'meta_title' => $product['name'].' - Rame Rotan',
                'meta_description' => 'Beli '.$product['name'].' berkualitas tinggi dari Rame Rotan. Handmade, bahan premium, harga terjangkau.',
            ]);
        }

        // Testimonials
        $testimonials = [
            ['name' => 'Budi Santoso', 'position' => 'Pemilik Kafe, Yogyakarta', 'content' => 'Furniture rotan dari Rame Rotan benar-benar berkualitas tinggi. Kami memesan set meja kursi untuk kafe kami dan hasilnya sangat memuaskan. Pelanggan kami sering memuji dekorasi kafe kami.', 'rating' => 5],
            ['name' => 'Sari Dewi', 'position' => 'Interior Designer', 'content' => 'Sebagai interior designer, saya sangat selektif dalam memilih furniture. Rame Rotan selalu memberikan produk terbaik dengan finishing yang rapi dan desain yang elegan. Highly recommended!', 'rating' => 5],
            ['name' => 'Ahmad Hidayat', 'position' => 'Pemilik Villa, Bali', 'content' => 'Sudah 3 kali pesan furniture rotan di sini. Kualitasnya konsisten bagus, harganya juga sangat bersahabat dibandingkan tempat lain. Pengiriman ke Bali juga aman dan tepat waktu.', 'rating' => 5],
            ['name' => 'Rina Kusuma', 'position' => 'Ibu Rumah Tangga, Solo', 'content' => 'Saya pesan kursi teras rotan dan meja tamu. Barangnya sangat bagus, kokoh dan nyaman. Proses pemesanan juga mudah lewat WhatsApp. Terima kasih Rame Rotan!', 'rating' => 4],
            ['name' => 'Dimas Prasetyo', 'position' => 'Pemilik Resort, Semarang', 'content' => 'Kami mempercayakan kebutuhan furniture resort kami kepada Rame Rotan. Mereka sangat profesional, bisa custom sesuai kebutuhan, dan hasilnya selalu memuaskan.', 'rating' => 5],
            ['name' => 'Linda Wijaya', 'position' => 'Pemilik Restoran, Jakarta', 'content' => 'Produk Rame Rotan memberikan sentuhan natural yang cantik untuk restoran saya. Tamu-tamu sering bertanya furniture ini beli dimana. Pasti akan repeat order lagi!', 'rating' => 5],
        ];

        foreach ($testimonials as $i => $testimonial) {
            Testimonial::create([
                ...$testimonial,
                'avatar' => 'testimonials/avatar-'.($i + 1).'.jpg',
                'is_active' => true,
            ]);
        }

        // Galleries
        $galleries = [
            ['title' => 'Suasana Workshop Rame Rotan', 'category' => 'workshop', 'sort_order' => 1],
            ['title' => 'Area Kerja Pengrajin', 'category' => 'workshop', 'sort_order' => 2],
            ['title' => 'Proses Anyaman Rotan', 'category' => 'produksi', 'sort_order' => 3],
            ['title' => 'Tahap Pembentukan Rangka', 'category' => 'produksi', 'sort_order' => 4],
            ['title' => 'Proses Finishing Natural', 'category' => 'produksi', 'sort_order' => 5],
            ['title' => 'Quality Control Produk', 'category' => 'produksi', 'sort_order' => 6],
            ['title' => 'Pengiriman ke Pelanggan', 'category' => 'pengiriman', 'sort_order' => 7],
            ['title' => 'Packing Furniture Rotan', 'category' => 'pengiriman', 'sort_order' => 8],
            ['title' => 'Set Furniture Cafe Rotan', 'category' => 'hasil', 'sort_order' => 9],
            ['title' => 'Display Showroom', 'category' => 'hasil', 'sort_order' => 10],
        ];

        foreach ($galleries as $i => $gallery) {
            Gallery::create([
                ...$gallery,
                'image' => 'galleries/gallery-'.($i + 1).'.jpg',
                'description' => fake()->sentence(8),
                'is_active' => true,
            ]);
        }

        // Hero Banners
        HeroBanner::create([
            'title' => 'Furniture Rotan Berkualitas Tinggi',
            'subtitle' => 'Handmade oleh pengrajin berpengalaman dengan bahan rotan pilihan terbaik dari Sukoharjo',
            'image' => 'banners/banner-1.jpg',
            'cta_text' => 'Lihat Katalog',
            'cta_url' => '/produk',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroBanner::create([
            'title' => 'Sentuhan Natural untuk Rumah Anda',
            'subtitle' => 'Koleksi furniture rotan premium yang menggabungkan keindahan alam dengan desain modern',
            'image' => 'banners/banner-2.jpg',
            'cta_text' => 'Hubungi Kami',
            'cta_url' => '/kontak',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HeroBanner::create([
            'title' => 'Custom Design Sesuai Keinginan',
            'subtitle' => 'Wujudkan furniture rotan impian Anda dengan layanan custom design dari Rame Rotan',
            'image' => 'banners/banner-3.jpg',
            'cta_text' => 'Konsultasi Gratis',
            'cta_url' => 'https://wa.me/6281326666168',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Articles
        $articles = [
            ['title' => '5 Tips Memilih Furniture Rotan Berkualitas', 'category' => 'tips', 'excerpt' => 'Panduan lengkap untuk memilih furniture rotan yang berkualitas tinggi dan tahan lama untuk rumah Anda.'],
            ['title' => 'Cara Merawat Furniture Rotan Agar Awet', 'category' => 'perawatan', 'excerpt' => 'Pelajari cara merawat furniture rotan dengan benar agar tetap indah dan tahan lama selama bertahun-tahun.'],
            ['title' => 'Inspirasi Desain Interior dengan Furniture Rotan', 'category' => 'desain', 'excerpt' => 'Dapatkan inspirasi desain interior menggunakan furniture rotan untuk menciptakan suasana natural dan elegan.'],
            ['title' => 'Mengapa Furniture Rotan Semakin Populer', 'category' => 'inspirasi', 'excerpt' => 'Temukan alasan mengapa furniture rotan kembali menjadi tren dan semakin diminati oleh masyarakat modern.'],
            ['title' => 'Panduan Memilih Warna Furniture Rotan', 'category' => 'tips', 'excerpt' => 'Tips memilih warna furniture rotan yang tepat untuk menyesuaikan dengan konsep interior rumah Anda.'],
            ['title' => 'Keunikan Furniture Rotan Handmade Sukoharjo', 'category' => 'inspirasi', 'excerpt' => 'Mengenal keunikan dan keistimewaan furniture rotan handmade dari pengrajin Sukoharjo.'],
            ['title' => 'Furniture Rotan untuk Kafe dan Restoran', 'category' => 'desain', 'excerpt' => 'Ide dan tips menggunakan furniture rotan untuk menciptakan suasana kafe yang instagrammable.'],
            ['title' => 'Perawatan Rotan di Musim Hujan', 'category' => 'perawatan', 'excerpt' => 'Tips khusus merawat furniture rotan saat musim hujan agar tidak lembab atau rusak.'],
        ];

        foreach ($articles as $i => $article) {
            Article::create([
                'title' => $article['title'],
                'slug' => Str::slug($article['title']),
                'excerpt' => $article['excerpt'],
                'content' => '<p>'.fake()->paragraphs(5, true).'</p>',
                'image' => 'articles/article-'.($i + 1).'.jpg',
                'category' => $article['category'],
                'is_published' => true,
                'published_at' => now()->subDays($i * 7),
                'meta_title' => $article['title'].' - Rame Rotan',
                'meta_description' => $article['excerpt'],
            ]);
        }

        // Default Settings
        $settings = [
            'site_name' => 'Rame Rotan',
            'site_description' => 'Industri Furniture Rotan Berkualitas Tinggi',
            'owner_name' => 'Purwanto',
            'phone' => '081326666168',
            'whatsapp' => '081326666168',
            'email' => 'info@ramerotan.com',
            'address' => 'Gesisngan RT 1 RW 9, Kel. Luwang, Kec. Gatak, Kab. Sukoharjo',
            'google_maps_url' => 'https://maps.app.goo.gl/MFBMPJqm8AmcJ8mEA',
            'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.2!2d110.7!3d-7.6!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzYnMDAuMCJTIDExMMKwNDInMDAuMCJF!5e0!3m2!1sid!2sid!4v1',
            'working_hours' => 'Senin - Sabtu, 07.30 - 16.30',
            'facebook' => 'https://facebook.com/ramerotan',
            'instagram' => 'https://instagram.com/ramerotan',
            'tiktok' => 'https://tiktok.com/@ramerotan',
            'meta_title' => 'Rame Rotan - Furniture Rotan Berkualitas Sukoharjo',
            'meta_description' => 'Rame Rotan memproduksi furniture rotan berkualitas tinggi secara handmade di Sukoharjo. Kursi, meja, sofa, rak, dan dekorasi rotan dengan harga terjangkau.',
            'whatsapp_message' => 'Halo Rame Rotan, saya tertarik dengan produk furniture rotan Anda.',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
