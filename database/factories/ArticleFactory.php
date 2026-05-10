<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $articles = [
            [
                'title' => '5 Tips Memilih Furniture Rotan Berkualitas',
                'category' => 'tips',
                'excerpt' => 'Panduan lengkap untuk memilih furniture rotan yang berkualitas tinggi dan tahan lama untuk rumah Anda.',
                'content' => '<h2>1. Perhatikan Kualitas Bahan Rotan</h2><p>Rotan berkualitas memiliki warna yang merata, tidak ada bercak hitam atau tanda kerusakan. Periksa juga kelenturan rotan — rotan yang baik akan terasa kuat namun fleksibel.</p><h2>2. Cek Kerangka dan Sambungan</h2><p>Furniture rotan yang baik memiliki rangka yang kokoh dengan sambungan yang rapat dan kuat. Pastikan tidak ada celah pada anyaman dan sambungan terasa solid.</p><h2>3. Perhatikan Finishing</h2><p>Finishing yang baik membuat furniture rotan lebih tahan lama dan tampak elegan. Finishing natural memberikan kesan alami, sementara finishing warna memberikan tampilan modern.</p><h2>4. Sesuaikan dengan Kebutuhan</h2><p>Pilih furniture rotan sesuai kebutuhan ruangan Anda. Untuk outdoor, pilih rotan yang sudah dilapisi anti-air. Untuk indoor, rotan natural memberikan sentuhan estetik yang sempurna.</p><h2>5. Pilih Produsen Terpercaya</h2><p>Belilah dari produsen atau pengrajin rotan yang sudah berpengalaman. Mereka akan menggunakan bahan terbaik dan teknik produksi yang tepat.</p>',
            ],
            [
                'title' => 'Cara Merawat Furniture Rotan Agar Awet',
                'category' => 'perawatan',
                'excerpt' => 'Pelajari cara merawat furniture rotan dengan benar agar tetap indah dan tahan lama selama bertahun-tahun.',
                'content' => '<h2>Pembersihan Rutin</h2><p>Bersihkan furniture rotan secara rutin menggunakan kain lembut yang sedikit lembab. Hindari penggunaan air berlebihan yang bisa membuat rotan lembab dan berjamur.</p><h2>Hindari Paparan Sinar Matahari Langsung</h2><p>Sinar matahari langsung dalam waktu lama dapat membuat rotan kering dan rapuh. Letakkan furniture di area yang teduh atau gunakan tirai untuk melindunginya.</p><h2>Gunakan Pelembab Rotan</h2><p>Oleskan minyak lemon atau produk pelembab rotan secara berkala untuk menjaga kelembutan dan kelenturan serat rotan.</p><h2>Perbaiki Kerusakan Kecil Segera</h2><p>Jika ada anyaman yang mulai lepas, segera perbaiki sebelum kerusakan menyebar. Gunakan lem kayu untuk merekatkan anyaman yang longgar.</p>',
            ],
            [
                'title' => 'Inspirasi Desain Interior dengan Furniture Rotan',
                'category' => 'desain',
                'excerpt' => 'Dapatkan inspirasi desain interior menggunakan furniture rotan untuk menciptakan suasana natural dan elegan.',
                'content' => '<h2>Gaya Bohemian</h2><p>Furniture rotan sangat cocok dengan gaya bohemian yang mengedepankan nuansa natural dan earthy. Padukan kursi rotan dengan tanaman hijau dan tekstil bermotif untuk tampilan boho yang sempurna.</p><h2>Gaya Scandinavian</h2><p>Kombinasikan furniture rotan dengan warna-warna netral dan desain minimalis khas Skandinavia. Kursi rotan natural dengan cushion berwarna putih atau abu-abu muda menciptakan ruangan yang hangat dan modern.</p><h2>Gaya Coastal</h2><p>Untuk nuansa pantai yang segar, padukan furniture rotan dengan aksesori berwarna biru laut dan putih. Cocok untuk rumah di daerah pesisir atau villa liburan.</p><h2>Gaya Industrial</h2><p>Meskipun terkesan kontras, furniture rotan bisa menjadi aksen menarik di ruangan bergaya industrial. Kursi rotan di antara elemen besi dan beton memberikan sentuhan kehangatan yang unik.</p>',
            ],
            [
                'title' => 'Mengapa Furniture Rotan Semakin Populer',
                'category' => 'inspirasi',
                'excerpt' => 'Temukan alasan mengapa furniture rotan kembali menjadi tren dan semakin diminati oleh masyarakat modern.',
                'content' => '<h2>Material Ramah Lingkungan</h2><p>Rotan adalah material alami yang dapat diperbaharui. Tanaman rotan tumbuh dengan cepat dan tidak memerlukan penebangan pohon besar, menjadikannya pilihan yang ramah lingkungan.</p><h2>Ringan namun Kuat</h2><p>Salah satu keunggulan utama rotan adalah bobotnya yang ringan namun tetap kuat dan tahan lama. Ini memudahkan penataan ulang ruangan tanpa memerlukan tenaga ekstra.</p><h2>Estetika Natural</h2><p>Tekstur alami rotan memberikan sentuhan kehangatan dan keindahan natural yang sulit ditiru oleh material sintetis. Setiap produk memiliki karakter unik berkat serat alaminya.</p><h2>Versatil</h2><p>Furniture rotan bisa digunakan untuk berbagai keperluan — dari ruang tamu, kamar tidur, teras, hingga area komersial seperti kafe dan restoran. Fleksibilitasnya menjadikan rotan pilihan favorit para desainer interior.</p>',
            ],
            [
                'title' => 'Panduan Memilih Warna Furniture Rotan',
                'category' => 'tips',
                'excerpt' => 'Tips memilih warna furniture rotan yang tepat untuk menyesuaikan dengan konsep interior rumah Anda.',
                'content' => '<h2>Rotan Natural</h2><p>Warna rotan natural cocok untuk hampir semua konsep interior. Warna kuning kecoklatan alami memberikan kesan hangat dan alami yang timeless.</p><h2>Rotan Putih</h2><p>Furniture rotan berwarna putih cocok untuk ruangan dengan konsep minimalis, Skandinavia, atau coastal. Memberikan kesan bersih dan luas pada ruangan.</p><h2>Rotan Coklat Tua</h2><p>Warna coklat tua memberikan kesan mewah dan klasik. Cocok untuk ruangan bergaya tradisional atau vintage dengan karakter yang kuat.</p><h2>Rotan Hitam</h2><p>Untuk tampilan yang modern dan bold, rotan hitam bisa menjadi pilihan menarik. Cocok dipadukan dengan interior bergaya kontemporer atau industrial.</p>',
            ],
            [
                'title' => 'Keunikan Furniture Rotan Handmade Sukoharjo',
                'category' => 'inspirasi',
                'excerpt' => 'Mengenal keunikan dan keistimewaan furniture rotan handmade dari pengrajin Sukoharjo yang terkenal kualitasnya.',
                'content' => '<h2>Warisan Budaya</h2><p>Sukoharjo telah lama dikenal sebagai sentra kerajinan rotan di Jawa Tengah. Keahlian menganyam rotan telah diwariskan dari generasi ke generasi, menghasilkan produk dengan kualitas yang terjaga.</p><h2>Teknik Tradisional</h2><p>Pengrajin di Sukoharjo masih menggunakan teknik anyaman tradisional yang menghasilkan detail dan kekuatan yang sulit ditandingi oleh produksi massal. Setiap produk dibuat dengan penuh ketelitian.</p><h2>Customizable</h2><p>Keunggulan produk handmade adalah kemampuan untuk disesuaikan dengan keinginan pelanggan. Ukuran, warna, dan desain bisa dimodifikasi sesuai kebutuhan.</p><h2>Nilai Ekonomis</h2><p>Membeli langsung dari pengrajin Sukoharjo memberikan harga yang lebih terjangkau dibandingkan membeli dari toko retail. Kualitas terjamin dengan harga produsen.</p>',
            ],
            [
                'title' => 'Furniture Rotan untuk Kafe dan Restoran',
                'category' => 'desain',
                'excerpt' => 'Ide dan tips menggunakan furniture rotan untuk menciptakan suasana kafe dan restoran yang instagrammable.',
                'content' => '<h2>Menciptakan Ambiance Natural</h2><p>Furniture rotan menciptakan suasana hangat dan natural yang sangat disukai pengunjung kafe. Padukan dengan tanaman indoor dan pencahayaan warm untuk ambiance yang sempurna.</p><h2>Pilihan Produk untuk Kafe</h2><p>Untuk area indoor, gunakan kursi rotan dengan cushion empuk. Untuk area outdoor atau semi-outdoor, pilih rotan yang sudah difinishing anti-air dan anti-UV.</p><h2>Mix and Match</h2><p>Jangan takut untuk mencampur berbagai jenis furniture rotan. Kombinasi kursi rotan berbeda model justru menciptakan kesan eclectic yang menarik dan instagrammable.</p><h2>Pertimbangan Praktis</h2><p>Pilih furniture rotan yang mudah dibersihkan dan tahan terhadap penggunaan intensif. Investasi pada kualitas akan menghemat biaya penggantian dalam jangka panjang.</p>',
            ],
            [
                'title' => 'Perawatan Rotan di Musim Hujan',
                'category' => 'perawatan',
                'excerpt' => 'Tips khusus merawat furniture rotan saat musim hujan agar tidak lembab, berjamur, atau rusak.',
                'content' => '<h2>Hindari Kelembaban Berlebih</h2><p>Musim hujan membawa kelembaban tinggi yang bisa merusak furniture rotan. Pastikan ruangan memiliki ventilasi yang baik dan gunakan dehumidifier jika perlu.</p><h2>Keringkan Segera</h2><p>Jika furniture rotan terkena air hujan, segera keringkan dengan kain bersih dan biarkan di area yang berangin. Jangan gunakan pengering rambut karena panas berlebih bisa merusak rotan.</p><h2>Gunakan Anti-Jamur</h2><p>Oleskan cairan anti-jamur pada furniture rotan sebelum musim hujan tiba. Ini akan memberikan perlindungan ekstra terhadap pertumbuhan jamur dan lumut.</p><h2>Simpan di Tempat Kering</h2><p>Untuk furniture outdoor, pertimbangkan untuk memindahkannya ke area yang terlindung selama musim hujan atau gunakan cover pelindung.</p>',
            ],
        ];

        $article = fake()->randomElement($articles);

        return [
            'title' => $article['title'],
            'slug' => Str::slug($article['title']),
            'excerpt' => $article['excerpt'],
            'content' => $article['content'],
            'image' => null,
            'category' => $article['category'],
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'meta_title' => $article['title'].' - Rame Rotan',
            'meta_description' => $article['excerpt'],
        ];
    }

    /**
     * Mark the article as published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
