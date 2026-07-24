<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\Favorite;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@explorepati.test'],
            ['name' => 'Administrator Explore Pati', 'password' => 'password', 'role' => 'admin', 'status' => 'active']
        );

        $user = User::updateOrCreate(
            ['email' => 'user@explorepati.test'],
            ['name' => 'User Demo Explore Pati', 'password' => 'password', 'role' => 'user', 'phone' => '081200002026', 'address' => 'Pati, Jawa Tengah', 'status' => 'active']
        );

        $categoryData = [
            ['name' => 'Alam', 'icon' => '🌿', 'description' => 'Waduk, kebun, bukit, hutan, dan suasana hijau.'],
            ['name' => 'Pantai', 'icon' => '🌊', 'description' => 'Destinasi pesisir utara dengan panorama laut.'],
            ['name' => 'Religi', 'icon' => '🕌', 'description' => 'Tempat ibadah dan wisata bernilai sejarah spiritual.'],
            ['name' => 'Kuliner', 'icon' => '🍲', 'description' => 'Makanan khas Pati dan pengalaman rasa lokal.'],
            ['name' => 'Rekreasi', 'icon' => '🎡', 'description' => 'Tempat santai keluarga dan kegiatan edukatif.'],
            ['name' => 'Sejarah', 'icon' => '🏛️', 'description' => 'Warisan lokal, cerita daerah, dan bangunan bersejarah.'],
            ['name' => 'Edukasi', 'icon' => '📚', 'description' => 'Wisata belajar untuk pelajar dan keluarga.'],
        ];

        $categories = collect($categoryData)->mapWithKeys(function ($item) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                ['name' => $item['name'], 'icon' => $item['icon'], 'description' => $item['description'], 'status' => 'active']
            );
            return [$category->slug => $category];
        });

        $destinations = [
            ['Waduk Gunung Rowo', 'alam', 'Gembong', 'Jl. Raya Gunung Rowo, Gembong, Pati', 'assets/images/waduk-gunung-rowo.jpg', 'Waduk tenang dengan panorama hijau yang cocok untuk wisata keluarga dan foto sore hari.', 'Waduk Gunung Rowo menawarkan suasana alam yang tenang, udara segar, dan pemandangan perbukitan. Destinasi ini cocok untuk pengunjung yang ingin bersantai, berfoto, atau menikmati suasana Pati bagian utara dengan ritme perjalanan yang ringan.', true],
            ['Pantai Banyutowo', 'pantai', 'Dukuhseti', 'Banyutowo, Dukuhseti, Pati', 'assets/images/pantai-banyutowo.jpg', 'Pantai pesisir utara dengan suasana santai dan kuliner laut.', 'Pantai Banyutowo menjadi pilihan wisata pesisir untuk menikmati udara laut, sunrise, dan aktivitas masyarakat sekitar. Pengunjung dapat menikmati suasana pantai yang sederhana, ramah keluarga, dan mudah dijadikan tujuan singkat saat berwisata ke wilayah Dukuhseti.', true],
            ['Goa Pancur', 'rekreasi', 'Kayen', 'Jimbaran, Kayen, Pati', 'assets/images/goa-pancur.jpg', 'Wisata goa alam dengan nuansa petualangan dan area keluarga.', 'Goa Pancur menghadirkan pengalaman wisata alam berbasis goa yang menarik untuk pengunjung muda dan keluarga. Lingkungannya cocok untuk rekreasi ringan, pembelajaran alam, serta eksplorasi destinasi lokal yang memiliki karakter berbeda dari wisata pantai.', true],
            ['Agrowisata Jollong', 'alam', 'Gembong', 'Jollong, Sitiluhur, Gembong, Pati', 'assets/images/jollong.jpg', 'Agrowisata perkebunan dengan udara sejuk dan lanskap hijau.', 'Agrowisata Jollong dikenal dengan suasana perkebunan dan udara dataran tinggi yang lebih sejuk. Tempat ini cocok untuk rekreasi keluarga, kegiatan foto, edukasi pertanian, dan perjalanan santai di kawasan Gembong.', true],
            ['Hutan Pinus Pangonan', 'alam', 'Tlogowungu', 'Pangonan, Tlogowungu, Pati', 'assets/images/hutan-pinus.jpg', 'Hutan pinus dengan suasana teduh untuk healing dan foto.', 'Hutan Pinus Pangonan menawarkan suasana teduh, jalur santai, dan spot foto bernuansa alam. Destinasi ini dapat menjadi pilihan bagi wisatawan yang mencari tempat sejuk tanpa harus melakukan perjalanan terlalu berat.', false],
            ['Masjid Agung Pati', 'religi', 'Pati Kota', 'Pusat Kota Pati, Jawa Tengah', 'assets/images/masjid-agung.jpg', 'Ikon religi dan pusat kegiatan masyarakat di kawasan kota.', 'Masjid Agung Pati menjadi salah satu ikon religi yang mudah dijangkau di pusat kota. Destinasi ini cocok untuk wisata religi, singgah ibadah, serta mengenal suasana sosial masyarakat Pati di kawasan perkotaan.', false],
            ['Nasi Gandul Pati', 'kuliner', 'Pati Kota', 'Kawasan kuliner Pati Kota', 'assets/images/nasi-gandul.jpg', 'Kuliner khas Pati dengan cita rasa gurih dan identitas lokal kuat.', 'Nasi Gandul merupakan kuliner khas Pati yang sering dicari wisatawan. Menu ini memiliki rasa gurih khas dan menjadi pengalaman kuliner penting ketika mengunjungi Pati, terutama bagi pengunjung dari luar daerah.', true],
            ['Peta Wisata Pati', 'edukasi', 'Pati', 'Kabupaten Pati, Jawa Tengah', 'assets/images/map-pati.jpg', 'Panduan visual untuk mengenal sebaran wisata Pati.', 'Peta wisata membantu pengunjung memahami sebaran destinasi di Kabupaten Pati. Fitur ini dapat dikembangkan menjadi rekomendasi rute dan titik tujuan wisata sesuai kategori pilihan.', false],
        ];

        $destinationModels = collect($destinations)->map(function ($item) use ($categories) {
            return Destination::updateOrCreate(
                ['slug' => Str::slug($item[0])],
                [
                    'category_id' => $categories[$item[1]]->id,
                    'name' => $item[0],
                    'short_description' => $item[5],
                    'description' => $item[6],
                    'address' => $item[3],
                    'district' => $item[2],
                    'main_image' => $item[4],
                    'status' => 'active',
                    'is_featured' => $item[7],
                ]
            );
        });

        foreach ($destinationModels as $destination) {
            Gallery::updateOrCreate(
                ['title' => $destination->name.' - Foto Utama'],
                ['destination_id' => $destination->id, 'image' => $destination->main_image, 'caption' => $destination->short_description, 'status' => 'active']
            );
        }

        foreach ($destinationModels->take(5) as $destination) {
            Review::updateOrCreate(
                ['user_id' => $user->id, 'destination_id' => $destination->id],
                ['rating' => rand(4, 5), 'comment' => 'Destinasi ini menarik untuk dikunjungi. Informasinya membantu saya menentukan rencana perjalanan di Pati.', 'status' => 'approved']
            );
        }

        foreach ($destinationModels->take(3) as $destination) {
            Favorite::firstOrCreate(['user_id' => $user->id, 'destination_id' => $destination->id]);
            Activity::create(['user_id' => $user->id, 'type' => 'seed_activity', 'description' => 'Menyimpan '.$destination->name.' ke favorit', 'destination_id' => $destination->id]);
        }

        ContactMessage::updateOrCreate(
            ['email' => 'pengunjung@example.com', 'subject' => 'Rekomendasi wisata keluarga'],
            ['name' => 'Pengunjung Demo', 'phone' => '081234567890', 'message' => 'Saya ingin rekomendasi wisata keluarga di Pati untuk perjalanan satu hari.', 'status' => 'new']
        );
    }
}
