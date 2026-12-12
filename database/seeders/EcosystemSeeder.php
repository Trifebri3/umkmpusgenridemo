<?php

namespace Database\Seeders;

use App\Models\Consultation;
use App\Models\Material;
use App\Models\Order;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use App\Models\VerificationFormField;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EcosystemSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Consultation::truncate();
        Order::truncate();
        Product::truncate();
        Umkm::truncate();
        Material::truncate();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        $users = [
            [
                'name' => 'Rina Wijaya',
                'email' => 'buyer@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
                'role_label' => 'Buyer',
                'title' => 'Pembeli Terdaftar',
                'avatar' => 'RW',
                'umkm_id' => null,
                'region' => null,
                'elderly_mode' => false,
            ],
            [
                'name' => 'Pak Budi Santoso',
                'email' => 'umkm@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'public',
                'role_label' => 'Public / UMKM',
                'title' => 'Kopi Lestari • Jawa Barat',
                'avatar' => 'BS',
                'umkm_id' => 'kopi-lestari',
                'region' => 'Jawa',
                'elderly_mode' => false,
            ],
            [
                'name' => 'Ibu Marni',
                'email' => 'umkm.lansia@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'public',
                'role_label' => 'Public / UMKM (Ramah Lansia)',
                'title' => 'Madu Hutan Sejahtera • Kalimantan',
                'avatar' => 'IM',
                'umkm_id' => 'madu-sejahtera',
                'region' => 'Kalimantan',
                'elderly_mode' => true,
            ],
            [
                'name' => 'Bapak Arif Hidayat',
                'email' => 'wilayah@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'admin_wilayah',
                'role_label' => 'Admin Wilayah PUSGENRI',
                'title' => 'Koordinator Wilayah Jawa',
                'avatar' => 'AH',
                'umkm_id' => null,
                'region' => 'Jawa',
                'elderly_mode' => false,
            ],
            [
                'name' => 'Ratna Dewi',
                'email' => 'pusat@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
                'role_label' => 'Superadmin PUSGENRI Pusat',
                'title' => 'Kementerian Kehutanan RI',
                'avatar' => 'RD',
                'umkm_id' => null,
                'region' => null,
                'elderly_mode' => false,
            ],
            [
                'name' => 'Dr. Hendra Kusuma',
                'email' => 'mentor@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'mentor',
                'role_label' => 'Mentor',
                'title' => 'Pendamping Agroforestri & Pemasaran',
                'avatar' => 'HK',
                'umkm_id' => null,
                'region' => null,
                'elderly_mode' => false,
            ],
            [
                'name' => 'Surya Pratama',
                'email' => 'mitra@pusgenri.id',
                'password' => Hash::make('password123'),
                'role' => 'mitra',
                'role_label' => 'Mitra / Investor',
                'title' => 'Nusantara Impact Ventures',
                'avatar' => 'SP',
                'umkm_id' => null,
                'region' => null,
                'elderly_mode' => false,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        // Core 6 Featured UMKMs
        $coreUmkms = [
            [
                'id' => 'kopi-lestari',
                'name' => 'Kopi Lestari',
                'subdomain' => 'kopilestari.pusgenri.id',
                'owner' => 'Pak Budi Santoso',
                'province' => 'Jawa Barat',
                'city' => 'Garut',
                'store_address' => 'Jl. Raya Cikuray KM 12, Kec. Cilawu, Kab. Garut',
                'region' => 'Jawa',
                'category' => 'kopi',
                'business_type' => 'Produksi',
                'status' => 'Terverifikasi',
                'assigned_mentor_email' => 'mentor@pusgenri.id',
                'assigned_mentor_name' => 'Dr. Hendra Kusuma',
                'mentorship_stage' => 'Mandiri & Ekspor',
                'mentorship_progress' => 92,
                'map_x' => 35,
                'map_y' => 74,
                'latitude' => -7.284500,
                'longitude' => 107.912300,
                'template' => 'natural',
                'brand_color' => '#164B32',
                'tagline' => 'Kopi Arabika Agroforestri dari Lereng Gunung Cikuray',
                'story' => 'Kopi Lestari lahir dari kelompok tani hutan di Garut yang menanam kopi di bawah naungan pohon pinus dan alpukat.',
                'phone' => '0812-3456-7890',
                'banner_image' => '/images/prod-madu.jpg',
                'testimonials' => [
                    ['author' => 'Andi Pratama', 'city' => 'Jakarta', 'text' => 'Aroma kopinya wangi sekali, terasa bersih dan tidak terlalu asam.'],
                ],
                'articles' => [
                    [
                        'id' => 'art-kopi-1',
                        'title' => 'Panen Raya Kopi Arabika di Bawah Naungan Pinus Gunung Cikuray',
                        'category' => 'Panen & Produksi',
                        'date' => '10 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1000&q=80',
                        'views' => 2450,
                        'likes' => 184,
                        'shares' => 56,
                        'body' => '<p>Musim panen tahun ini membawa berkah bagi 45 petani hutan anggota KUPS Kopi Lestari di lereng Gunung Cikuray, Garut. Sejak pukul enam pagi, para petani sudah memetik buah kopi merah bersama di bawah kabut pegunungan.</p><h3>Sistem Agroforestri Menjaga Hutan & Rasa Kopi</h3><p>Dengan sistem agroforestri menanam kopi di bawah tegakan pohon pinus dan alpukat, buah kopi matang lebih lambat sehingga menghasilkan rasa manis alami dan aroma floral yang khas, sekaligus menjaga resapan air lereng gunung.</p><blockquote>"Kami membuktikan bahwa menjaga hutan tetap hijau justru membuat hasil panen kopi kami lebih berkualitas dan bernilai tinggi di pasar nasional." — Pak Budi Santoso, Ketua KUPS Kopi Lestari.</blockquote><ul><li>100% petik merah pilihan oleh petani hutan binaan.</li><li>Tanpa pembukaan lahan baru atau penebangan pohon induk.</li><li>Pengolahan pascapanen bersih menggunakan air mata air pegunungan.</li></ul>',
                    ],
                    [
                        'id' => 'art-kopi-2',
                        'title' => 'Pelatihan Pascapanen & Foto Liputan Lapangan Bersama Mentor PUSGENRI',
                        'category' => 'Pelestarian Hutan',
                        'date' => '02 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1380,
                        'likes' => 97,
                        'shares' => 29,
                        'body' => '<p>Bersama mentor PUSGENRI, kelompok tani hutan Garut mempraktikkan pencatatan kadar air biji kopi dan standar pengeringan di rumah pengering bertingkat.</p><h3>Menuju Pasar Ekspor Berkelanjutan</h3><p>Setiap karung kopi kini dilengkapi catatan blok tanam dan tanggal panen agar pembeli mengetahui asal-usul kopi secara transparan.</p>',
                    ],
                ],
            ],
            [
                'id' => 'madu-sejahtera',
                'name' => 'Madu Hutan Sejahtera',
                'subdomain' => 'madusejahtera.pusgenri.id',
                'owner' => 'Ibu Marni',
                'province' => 'Kalimantan Tengah',
                'city' => 'Kapuas',
                'store_address' => 'Desa Mantangai Hulu, Kec. Mantangai, Kab. Kapuas',
                'region' => 'Kalimantan',
                'category' => 'kehutanan',
                'business_type' => 'Produksi',
                'status' => 'Terverifikasi',
                'assigned_mentor_email' => 'mentor@pusgenri.id',
                'assigned_mentor_name' => 'Dr. Hendra Kusuma',
                'mentorship_stage' => 'Pengembangan Kemasan',
                'mentorship_progress' => 78,
                'map_x' => 47,
                'map_y' => 47,
                'latitude' => -2.416500,
                'longitude' => 114.482100,
                'template' => 'artisan',
                'brand_color' => '#8B5A2B',
                'tagline' => 'Madu Hutan Murni Panen Lestari dari Rimba Kalimantan',
                'story' => 'Dipanen secara lestari tanpa merusak sarang lebah liar Apis dorsata oleh masyarakat adat Dayak di Kapuas.',
                'phone' => '0813-9876-5432',
                'banner_image' => '/images/prod-madu.jpg',
                'testimonials' => [],
                'articles' => [
                    [
                        'id' => 'art-madu-1',
                        'title' => 'Panen Lestari Madu Hutan Kalimantan Tanpa Merusak Sarang Lebah',
                        'category' => 'Pelestarian Hutan',
                        'date' => '09 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1920,
                        'likes' => 145,
                        'shares' => 48,
                        'body' => '<p>Masyarakat adat di Mantangai Hulu, Kabupaten Kapuas, mempraktikkan teknik panen tiris lestari yang hanya mengambil bagian kantong madu matang tanpa mengganggu anakan lebah liar <em>Apis dorsata</em>.</p><h3>Menjaga Pohon Sialang sebagai Rumah Lebah</h3><p>Dengan menjaga kelestarian hutan rawa gambut dan pohon sialang, koloni lebah tetap kembali bersarang setiap musim berbunga, memberikan sumber penghidupan berkelanjutan bagi warga desa.</p><blockquote>"Hutan yang sehat memberi nektar melimpah, dan lebah membantu penyerbukan alami seluruh tanaman hutan." — Ibu Marni.</blockquote>',
                    ],
                    [
                        'id' => 'art-madu-2',
                        'title' => 'Standarisasi Higienis Rumah Panen Madu Masyarakat Adat Kapuas',
                        'category' => 'Promo & Kegiatan',
                        'date' => '01 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1150,
                        'likes' => 88,
                        'shares' => 22,
                        'body' => '<p>Setelah mengikuti pendampingan PUSGENRI, kelompok pemanen madu hutan kini memiliki ruang penyaringan higienis berstandar pangan serta alat ukur kadar air digital.</p>',
                    ],
                ],
            ],
            [
                'id' => 'bambu-mandiri',
                'name' => 'Kerajinan Bambu Mandiri',
                'subdomain' => 'bambumandiri.pusgenri.id',
                'owner' => 'Pak Slamet',
                'province' => 'Jawa Tengah',
                'city' => 'Wonosobo',
                'store_address' => 'Jl. Dieng KM 6, Kec. Mojotengah, Kab. Wonosobo',
                'region' => 'Jawa',
                'category' => 'kriya',
                'business_type' => 'Produksi',
                'status' => 'Terverifikasi',
                'assigned_mentor_email' => 'mentor@pusgenri.id',
                'assigned_mentor_name' => 'Dr. Hendra Kusuma',
                'mentorship_stage' => 'Digitalisasi Katalog',
                'mentorship_progress' => 85,
                'map_x' => 41,
                'map_y' => 76,
                'latitude' => -7.335200,
                'longitude' => 109.908500,
                'template' => 'modern',
                'brand_color' => '#2D7A4A',
                'tagline' => 'Anyaman Bambu Alami Pengganti Plastik Sekali Pakai',
                'story' => 'Mengolah bambu apus pilihan dari kebun rakyat Wonosobo menjadi keranjang dan dekorasi rumah.',
                'phone' => '0815-2233-4455',
                'banner_image' => '/images/prod-bambu.jpg',
                'testimonials' => [],
                'articles' => [
                    [
                        'id' => 'art-bambu-1',
                        'title' => 'Kisah 28 Pengrajin Desa Wonosobo Menganyam Bambu Apus Ramah Lingkungan',
                        'category' => 'Cerita Pengrajin',
                        'date' => '08 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1640,
                        'likes' => 121,
                        'shares' => 39,
                        'body' => '<p>Di sebuah bengkel kerja kayu terbuka di Kecamatan Kalikajar, Wonosobo, sebanyak 28 pengrajin desa mengolah bambu apus pilihan dari kebun rakyat menjadi anyaman bernilai seni tinggi.</p><h3>Alternatif Nyata Pengganti Plastik Sekali Pakai</h3><p>Bambu dipanen secara selektif dari rumpun yang sudah tua agar tunas muda terus tumbuh, lalu diawetkan secara alami melalui perendaman air mengalir.</p>',
                    ],
                ],
            ],
            [
                'id' => 'rotan-nusantara',
                'name' => 'Rotan Nusantara',
                'subdomain' => 'rotannusantara.pusgenri.id',
                'owner' => 'Ibu Hasnah',
                'province' => 'Sulawesi Tengah',
                'city' => 'Palu',
                'store_address' => 'Jl. Trans Sulawesi No. 48, Kota Palu',
                'region' => 'Sulawesi',
                'category' => 'kriya',
                'business_type' => 'Perdagangan',
                'status' => 'Perlu Pendampingan',
                'assigned_mentor_email' => 'mentor@pusgenri.id',
                'assigned_mentor_name' => 'Dr. Hendra Kusuma',
                'mentorship_stage' => 'Pemasaran Digital',
                'mentorship_progress' => 55,
                'map_x' => 61,
                'map_y' => 49,
                'latitude' => -0.891700,
                'longitude' => 119.870700,
                'template' => 'artisan',
                'brand_color' => '#164B32',
                'tagline' => 'Tas & Kriya Rotan Asli Hutan Sulawesi',
                'story' => 'Kelompok pengrajin perempuan di Sulawesi Tengah yang memanfaatkan hasil hutan bukan kayu.',
                'phone' => '0821-7788-9900',
                'banner_image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=80',
                'testimonials' => [],
                'articles' => [
                    [
                        'id' => 'art-rotan-1',
                        'title' => 'Pemberdayaan Pengrajin Perempuan Palu Mengolah Rotan Lestari Sulawesi',
                        'category' => 'Cerita Pengrajin',
                        'date' => '06 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1290,
                        'likes' => 94,
                        'shares' => 31,
                        'body' => '<p>Kelompok pengrajin perempuan di Kota Palu membuktikan bahwa hasil hutan bukan kayu (HHBK) seperti rotan dapat diolah menjadi karya kriya modern yang diminati pasar nasional hingga mancanegara.</p><h3>Dari Hutan Desa ke Pasar Digital</h3><p>Melalui pendampingan digitalisasi PUSGENRI, para ibu pengrajin kini mengelola website etalase mandiri dan menerima pesanan langsung dari berbagai kota.</p>',
                    ],
                ],
            ],
            [
                'id' => 'herbal-rimba',
                'name' => 'Produk Herbal Rimba',
                'subdomain' => 'herbalrimba.pusgenri.id',
                'owner' => 'Pak Zulkarnaen',
                'province' => 'Sumatera Barat',
                'city' => 'Bukittinggi',
                'store_address' => 'Jl. Panorama Baru No. 19, Kota Bukittinggi',
                'region' => 'Sumatera',
                'category' => 'rempah',
                'business_type' => 'Produksi',
                'status' => 'Terverifikasi',
                'mentorship_stage' => 'Sertifikasi PIRT & Halal',
                'mentorship_progress' => 80,
                'map_x' => 20,
                'map_y' => 46,
                'latitude' => -0.305500,
                'longitude' => 100.369200,
                'template' => 'natural',
                'brand_color' => '#164B32',
                'tagline' => 'Rempah & Kunyit Organik Pegunungan Sumatera',
                'story' => 'Menyediakan rempah bubuk murni tanpa pengawet dari hasil budidaya tanaman obat.',
                'phone' => '0812-6655-4433',
                'banner_image' => '/images/prod-kunyit.jpg',
                'testimonials' => [],
                'articles' => [
                    [
                        'id' => 'art-herbal-1',
                        'title' => 'Budidaya Tanaman Obat di Sela Tegakan Hutan Pegunungan Sumatera Barat',
                        'category' => 'Panen & Produksi',
                        'date' => '05 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80',
                        'views' => 1410,
                        'likes' => 106,
                        'shares' => 27,
                        'body' => '<p>Di kaki pegunungan Bukittinggi, petani hutan membudidayakan tanaman rimpang seperti kunyit, temulawak, dan jahe merah di sela tegakan pohon hutan tanpa merusak struktur tanah.</p><h3>Pengeringan Oven Surya Higienis</h3><p>Hasil panen diolah menggunakan rumah pengering tenaga surya agar kandungan kurkumin dan minyak atsiri tetap terjaga alami tanpa bahan pengawet.</p>',
                    ],
                ],
            ],
            [
                'id' => 'batik-alam',
                'name' => 'Batik Alam Nusantara',
                'subdomain' => 'batikalam.pusgenri.id',
                'owner' => 'Ibu Sri Wahyuni',
                'province' => 'DI Yogyakarta',
                'city' => 'Kulon Progo',
                'store_address' => 'Desa Jatimulyo, Kec. Girimulyo, Kab. Kulon Progo',
                'region' => 'Jawa',
                'category' => 'fashion',
                'business_type' => 'Produksi',
                'status' => 'Terverifikasi',
                'assigned_mentor_email' => 'mentor@pusgenri.id',
                'assigned_mentor_name' => 'Dr. Hendra Kusuma',
                'mentorship_stage' => 'Mandiri & Ekspor',
                'mentorship_progress' => 95,
                'map_x' => 43,
                'map_y' => 79,
                'latitude' => -7.768900,
                'longitude' => 110.129400,
                'template' => 'modern',
                'brand_color' => '#5C4033',
                'tagline' => 'Batik Ecoprint Pewarna Daun & Kulit Kayu Alami',
                'story' => 'Menggunakan daun jati, mahoni, dan secang untuk motif ecoprint ramah lingkungan.',
                'phone' => '0818-9900-1122',
                'banner_image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
                'testimonials' => [],
                'articles' => [
                    [
                        'id' => 'art-batik-1',
                        'title' => 'Mengubah Daun Gugur Jati & Mahoni Menjadi Karya Ecoprint Ramah Sungai',
                        'category' => 'Pelestarian Hutan',
                        'date' => '11 Des 2026',
                        'cover' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1000&q=80',
                        'views' => 2180,
                        'likes' => 176,
                        'shares' => 63,
                        'body' => '<p>Di Desa Jatimulyo, Kulon Progo, para perajin Batik Alam Nusantara mengumpulkan daun jati, lanang, dan kulit kayu secang yang gugur di kebun rakyat sebagai bahan pewarna alami kain.</p><h3>Zero Limbah Sintetis bagi Sungai Desa</h3><p>Karena seluruh proses pewarnaan menggunakan ekstrak tumbuhan alami, air sisa pencucian kain aman bagi ekosistem sungai dan sawah warga sekitar.</p><blockquote>"Setiap helai kain ecoprint kami membawa cerita dedaunan hutan Kulon Progo yang lestari." — Ibu Sri Wahyuni.</blockquote>',
                    ],
                ],
            ],
        ];

        foreach ($coreUmkms as $u) {
            Umkm::create($u);
        }

        // Generate 230+ additional UMKM across all Indonesian Provinces & Kabupaten/Kota for realistic National Heatmap!
        $regionalHubs = [
            ['prov' => 'Jawa Barat', 'reg' => 'Jawa', 'cities' => [['Garut', -7.22, 107.90, 9], ['Bandung', -6.91, 107.61, 8], ['Tasikmalaya', -7.32, 108.22, 5], ['Cirebon', -6.73, 108.55, 4]]],
            ['prov' => 'Jawa Tengah', 'reg' => 'Jawa', 'cities' => [['Wonosobo', -7.36, 109.90, 6], ['Semarang', -6.99, 110.42, 6], ['Banyumas', -7.42, 109.24, 5], ['Solo', -7.57, 110.82, 4]]],
            ['prov' => 'Jawa Timur', 'reg' => 'Jawa', 'cities' => [['Malang', -7.96, 112.63, 7], ['Banyuwangi', -8.21, 114.36, 6], ['Jember', -8.18, 113.70, 5], ['Surabaya', -7.25, 112.75, 4]]],
            ['prov' => 'Banten', 'reg' => 'Jawa', 'cities' => [['Lebak', -6.56, 106.25, 5], ['Pandeglang', -6.30, 106.10, 4]]],
            ['prov' => 'DKI Jakarta', 'reg' => 'Jawa', 'cities' => [['Jakarta Selatan', -6.26, 106.81, 4], ['Jakarta Timur', -6.22, 106.90, 3]]],
            ['prov' => 'DI Yogyakarta', 'reg' => 'Jawa', 'cities' => [['Kulon Progo', -7.82, 110.16, 4], ['Gunungkidul', -7.96, 110.60, 4]]],
            ['prov' => 'Aceh', 'reg' => 'Sumatera', 'cities' => [['Aceh Tengah', 4.62, 96.84, 5], ['Banda Aceh', 5.54, 95.32, 3]]],
            ['prov' => 'Sumatera Utara', 'reg' => 'Sumatera', 'cities' => [['Karo', 3.10, 98.50, 6], ['Simalungun', 2.95, 98.95, 5], ['Medan', 3.59, 98.67, 4]]],
            ['prov' => 'Sumatera Barat', 'reg' => 'Sumatera', 'cities' => [['Bukittinggi', -0.30, 100.36, 5], ['Padang', -0.94, 100.41, 4], ['Solok', -0.79, 100.65, 3]]],
            ['prov' => 'Riau', 'reg' => 'Sumatera', 'cities' => [['Pekanbaru', 0.50, 101.44, 4], ['Siak', 0.78, 102.05, 4]]],
            ['prov' => 'Jambi', 'reg' => 'Sumatera', 'cities' => [['Kerinci', -2.05, 101.42, 5], ['Jambi', -1.61, 103.61, 3]]],
            ['prov' => 'Sumatera Selatan', 'reg' => 'Sumatera', 'cities' => [['Pagar Alam', -4.02, 103.25, 5], ['Palembang', -2.97, 104.77, 4]]],
            ['prov' => 'Lampung', 'reg' => 'Sumatera', 'cities' => [['Lampung Barat', -5.02, 104.05, 6], ['Bandar Lampung', -5.42, 105.26, 4]]],
            ['prov' => 'Kalimantan Barat', 'reg' => 'Kalimantan', 'cities' => [['Kapuas Hulu', 0.85, 112.92, 5], ['Pontianak', -0.02, 109.34, 4]]],
            ['prov' => 'Kalimantan Tengah', 'reg' => 'Kalimantan', 'cities' => [['Kapuas', -2.41, 114.48, 5], ['Palangka Raya', -2.21, 113.91, 4]]],
            ['prov' => 'Kalimantan Selatan', 'reg' => 'Kalimantan', 'cities' => [['Banjar', -3.32, 114.84, 5], ['Banjarmasin', -3.31, 114.59, 3]]],
            ['prov' => 'Kalimantan Timur', 'reg' => 'Kalimantan', 'cities' => [['Balikpapan', -1.23, 116.85, 6], ['Samarinda', -0.49, 117.14, 5], ['Berau', 2.15, 117.48, 3]]],
            ['prov' => 'Sulawesi Utara', 'reg' => 'Sulawesi', 'cities' => [['Minahasa', 1.29, 124.91, 4], ['Manado', 1.47, 124.84, 3]]],
            ['prov' => 'Sulawesi Tengah', 'reg' => 'Sulawesi', 'cities' => [['Palu', -0.89, 119.87, 4], ['Poso', -1.39, 120.75, 3]]],
            ['prov' => 'Sulawesi Selatan', 'reg' => 'Sulawesi', 'cities' => [['Toraja Utara', -2.97, 119.90, 6], ['Makassar', -5.14, 119.43, 5], ['Gowa', -5.28, 119.58, 4]]],
            ['prov' => 'Sulawesi Tenggara', 'reg' => 'Sulawesi', 'cities' => [['Kendari', -3.99, 122.51, 3], ['Kolaka', -4.05, 121.60, 2]]],
            ['prov' => 'Bali', 'reg' => 'Bali & Nusa Tenggara', 'cities' => [['Gianyar', -8.54, 115.32, 5], ['Tabanan', -8.45, 115.12, 4]]],
            ['prov' => 'Nusa Tenggara Barat', 'reg' => 'Bali & Nusa Tenggara', 'cities' => [['Lombok Utara', -8.35, 116.16, 4], ['Sumbawa', -8.49, 117.42, 3]]],
            ['prov' => 'Nusa Tenggara Timur', 'reg' => 'Bali & Nusa Tenggara', 'cities' => [['Manggarai', -8.61, 120.46, 5], ['Kupang', -10.17, 123.60, 3]]],
            ['prov' => 'Maluku', 'reg' => 'Maluku & Papua', 'cities' => [['Ambon', -3.69, 128.18, 3]]],
            ['prov' => 'Papua', 'reg' => 'Maluku & Papua', 'cities' => [['Jayapura', -2.59, 140.67, 4], ['Wamena', -4.09, 138.94, 3]]],
        ];

        $prefixes = ['KUPS Rimba', 'Kopi Hutan', 'Madu Alam', 'Kriya Bambu', 'Rempah Jaya', 'Agro Lestari', 'Tenun Hutan', 'Gula Aren', 'Herbal Nusantara', 'Rotan Mandiri'];
        $owners = ['Pak Ahmad', 'Ibu Siti', 'Pak Hendra', 'Ibu Rahma', 'Pak Joko', 'Ibu Dewi', 'Pak Yusuf', 'Ibu Lestari', 'Pak Agus', 'Ibu Nur'];
        $cats = ['kopi', 'kehutanan', 'rempah', 'kriya', 'fashion', 'pangan', 'perawatan'];
        $types = ['Produksi', 'Perdagangan', 'Jasa'];
        $photos = ['/images/prod-madu.jpg', '/images/prod-bambu.jpg', '/images/prod-kunyit.jpg'];
        $stages = ['Digitalisasi Katalog', 'Pengembangan Kemasan', 'Sertifikasi PIRT & Halal', 'Mandiri & Ekspor', 'Pemasaran Digital'];

        $idx = 1;
        foreach ($regionalHubs as $hub) {
            foreach ($hub['cities'] as $cityInfo) {
                [$cityName, $baseLat, $baseLng, $count] = $cityInfo;
                for ($i = 0; $i < $count; $i++) {
                    $lat = round($baseLat + (($i % 5) - 2) * 0.035 + (($idx % 3) * 0.01), 6);
                    $lng = round($baseLng + (($i % 4) - 1.5) * 0.04 + (($idx % 5) * 0.008), 6);
                    $bizName = $prefixes[$idx % count($prefixes)] . ' ' . $cityName . ' #' . ($i + 1);
                    $cat = $cats[$idx % count($cats)];
                    $status = ($idx % 7 === 0) ? 'Perlu Pendampingan' : 'Terverifikasi';

                    Umkm::create([
                        'id' => 'umkm-' . Str::slug($cityName) . '-' . $idx,
                        'name' => $bizName,
                        'subdomain' => Str::slug($bizName) . '.pusgenri.id',
                        'owner' => $owners[$idx % count($owners)],
                        'province' => $hub['prov'],
                        'city' => $cityName,
                        'store_address' => 'Kawasan Perhutanan Sosial Kec. ' . $cityName . ', ' . $hub['prov'],
                        'region' => $hub['reg'],
                        'category' => $cat,
                        'business_type' => $types[$idx % count($types)],
                        'status' => $status,
                        'verification_status' => 'verified',
                        'assigned_mentor_email' => ($idx % 2 === 0) ? 'mentor@pusgenri.id' : 'sari.mentor@pusgenri.id',
                        'assigned_mentor_name' => ($idx % 2 === 0) ? 'Dr. Hendra Kusuma' : 'Ibu Sari Wulandari',
                        'mentorship_stage' => $stages[$idx % count($stages)],
                        'mentorship_progress' => 55 + ($idx % 45),
                        'map_x' => 40,
                        'map_y' => 60,
                        'latitude' => $lat,
                        'longitude' => $lng,
                        'template' => ['natural', 'modern', 'artisan'][$idx % 3],
                        'brand_color' => '#164B32',
                        'tagline' => 'Produk unggulan hasil hutan lestari dari ' . $cityName,
                        'story' => 'Usaha masyarakat binaan PUSGENRI di ' . $cityName . ', ' . $hub['prov'] . '.',
                        'phone' => '0812-' . rand(1000, 9999) . '-' . rand(1000, 9999),
                        'banner_image' => $photos[$idx % count($photos)],
                        'store_photo' => $photos[$idx % count($photos)],
                        'testimonials' => [],
                        'articles' => [],
                    ]);
                    $idx++;
                }
            }
        }

        $products = [
            [
                'id' => 'p1',
                'umkm_id' => 'kopi-lestari',
                'name' => 'Kopi Hutan Arabika Single Origin',
                'category' => 'kopi',
                'price' => 85000,
                'original_price' => 105000,
                'stock' => 42,
                'sold' => 286,
                'rating' => 4.9,
                'reviews_count' => 286,
                'badge' => 'Bestseller',
                'image' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80',
                'description' => 'Biji kopi Arabika pilihan dari kebun agroforestri Gunung Cikuray (1.400 mdpl). Berat bersih 250g.',
                'region' => 'Jawa Barat',
                'status' => 'published',
            ],
            [
                'id' => 'p2',
                'umkm_id' => 'madu-sejahtera',
                'name' => 'Madu Hutan Murni Asli Nusantara',
                'category' => 'kehutanan',
                'price' => 72000,
                'original_price' => 90000,
                'stock' => 18,
                'sold' => 193,
                'rating' => 4.8,
                'reviews_count' => 193,
                'badge' => 'Produk Baru',
                'image' => '/images/prod-madu.jpg',
                'description' => 'Madu hutan murni 250 ml hasil panen lestari dari rimba Kalimantan Tengah.',
                'region' => 'Kalimantan Tengah',
                'status' => 'published',
            ],
            [
                'id' => 'p3',
                'umkm_id' => 'herbal-rimba',
                'name' => 'Kunyit Bubuk Organik Kualitas Premium',
                'category' => 'rempah',
                'price' => 28000,
                'original_price' => null,
                'stock' => 64,
                'sold' => 167,
                'rating' => 4.9,
                'reviews_count' => 167,
                'badge' => 'UMKM Binaan',
                'image' => '/images/prod-kunyit.jpg',
                'description' => '100% kunyit kuning organik yang dikeringkan secara higienis dan digiling halus. Kemasan 150g.',
                'region' => 'Sumatera Barat',
                'status' => 'published',
            ],
            [
                'id' => 'p4',
                'umkm_id' => 'bambu-mandiri',
                'name' => 'Kerajinan Anyaman Bambu Serbaguna',
                'category' => 'kriya',
                'price' => 120000,
                'original_price' => 145000,
                'stock' => 9,
                'sold' => 124,
                'rating' => 4.8,
                'reviews_count' => 124,
                'badge' => 'Ramah Lingkungan',
                'image' => '/images/prod-bambu.jpg',
                'description' => 'Tas dan keranjang anyaman tangan dari bambu apus pilihan.',
                'region' => 'Jawa Tengah',
                'status' => 'published',
            ],
            [
                'id' => 'p5',
                'umkm_id' => 'batik-alam',
                'name' => 'Batik Alam Nusantara Ecoprint',
                'category' => 'fashion',
                'price' => 275000,
                'original_price' => 320000,
                'stock' => 14,
                'sold' => 98,
                'rating' => 4.9,
                'reviews_count' => 98,
                'badge' => 'Terlaris',
                'image' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80',
                'description' => 'Kain katun primisima dengan teknik ecoprint daun jati dan pewarna alami.',
                'region' => 'DI Yogyakarta',
                'status' => 'published',
            ],
            [
                'id' => 'p6',
                'umkm_id' => 'rotan-nusantara',
                'name' => 'Tas Rotan Handmade Sulawesi',
                'category' => 'kriya',
                'price' => 185000,
                'original_price' => null,
                'stock' => 4,
                'sold' => 76,
                'rating' => 4.7,
                'reviews_count' => 76,
                'badge' => 'UMKM Binaan',
                'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80',
                'description' => 'Tas selempang rotan bulat hasil anyaman pengrajin Sulawesi Tengah.',
                'region' => 'Sulawesi Tengah',
                'status' => 'published',
            ],
            [
                'id' => 'p7',
                'umkm_id' => 'kopi-lestari',
                'name' => 'Teh Cascara Kulit Kopi Hutan',
                'category' => 'kopi',
                'price' => 45000,
                'original_price' => 55000,
                'stock' => 30,
                'sold' => 64,
                'rating' => 4.8,
                'reviews_count' => 64,
                'badge' => 'Ramah Lingkungan',
                'image' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80',
                'description' => 'Seduhan kulit buah kopi arabika kering kaya antioksidan.',
                'region' => 'Jawa Barat',
                'status' => 'published',
            ],
            [
                'id' => 'p8',
                'umkm_id' => 'madu-sejahtera',
                'name' => 'Propolis & Sabun Madu Alami',
                'category' => 'perawatan',
                'price' => 58000,
                'original_price' => null,
                'stock' => 25,
                'sold' => 52,
                'rating' => 4.9,
                'reviews_count' => 52,
                'badge' => 'Produk Baru',
                'image' => '/images/prod-madu.jpg',
                'description' => 'Sabun batang alami berbahan madu hutan dan lilin lebah murni.',
                'region' => 'Kalimantan Tengah',
                'status' => 'published',
            ],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }

        $orders = [
            [
                'id' => 'ORD-2026-0841',
                'buyer_name' => 'Rina Wijaya',
                'buyer_city' => 'Jakarta Selatan',
                'umkm_id' => 'kopi-lestari',
                'items' => [
                    ['productId' => 'p1', 'name' => 'Kopi Hutan Arabika Single Origin', 'qty' => 2, 'price' => 85000, 'image' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80'],
                ],
                'total' => 170000,
                'payment_method' => 'QRIS (Demo)',
                'status' => 'Pesanan Baru',
                'created_label' => 'Hari ini, 14:20 WIB',
            ],
            [
                'id' => 'ORD-2026-0839',
                'buyer_name' => 'Bapak Hendro',
                'buyer_city' => 'Bandung',
                'umkm_id' => 'madu-sejahtera',
                'items' => [
                    ['productId' => 'p2', 'name' => 'Madu Hutan Murni Asli Nusantara', 'qty' => 1, 'price' => 72000, 'image' => '/images/prod-madu.jpg'],
                ],
                'total' => 72000,
                'payment_method' => 'Transfer Bank (Demo)',
                'status' => 'Dikirim',
                'created_label' => 'Kemarin, 09:15 WIB',
            ],
            [
                'id' => 'ORD-2026-0835',
                'buyer_name' => 'Siti Aminah',
                'buyer_city' => 'Semarang',
                'umkm_id' => 'bambu-mandiri',
                'items' => [
                    ['productId' => 'p4', 'name' => 'Kerajinan Anyaman Bambu Serbaguna', 'qty' => 1, 'price' => 120000, 'image' => '/images/prod-bambu.jpg'],
                ],
                'total' => 120000,
                'payment_method' => 'COD (Demo)',
                'status' => 'Selesai',
                'created_label' => '3 hari lalu',
            ],
        ];

        foreach ($orders as $o) {
            Order::create($o);
        }

        $consultations = [
            [
                'id' => 'c1',
                'umkm_id' => 'kopi-lestari',
                'mentor_name' => 'Dr. Hendra Kusuma',
                'topic' => 'Strategi Kemasan Ekspor & Foto Produk',
                'date_label' => 'Senin, 16 Des 2026 • 10:00 WIB',
                'type' => 'Video Call Singkat',
                'status' => 'Terjadwal',
                'note' => 'Siapkan contoh kemasan 250g terbaru untuk kita bahas bersama.',
            ],
            [
                'id' => 'c2',
                'umkm_id' => 'madu-sejahtera',
                'mentor_name' => 'Dr. Hendra Kusuma',
                'topic' => 'Cara Mudah Tambah Produk & Update Stok',
                'date_label' => 'Selasa, 17 Des 2026 • 13:30 WIB',
                'type' => 'Pendampingan WhatsApp',
                'status' => 'Terjadwal',
                'note' => 'Ibu Marni sudah lancar foto produk. Pertemuan berikut bahas pencatatan pesanan.',
            ],
            [
                'id' => 'c3',
                'umkm_id' => 'rotan-nusantara',
                'mentor_name' => 'Dr. Hendra Kusuma',
                'topic' => 'Pembaruan Stok Tas Rotan Menjelang Akhir Tahun',
                'date_label' => 'Rabu, 18 Des 2026 • 09:30 WIB',
                'type' => 'Kunjungan / Daring',
                'status' => 'Menunggu Konfirmasi',
                'note' => 'Stok tas rotan tinggal 4 unit, perlu rencana produksi bulan depan.',
            ],
        ];

        foreach ($consultations as $c) {
            Consultation::create($c);
        }

        $materials = [
            [
                'id' => 'm1',
                'title' => 'Panduan Foto Produk Pakai HP di Rumah',
                'category' => 'Pemasaran',
                'duration' => '5 menit baca',
                'summary' => 'Cukup pakai cahaya jendela pagi hari dan alas kayu atau kain polos agar produk terlihat bersih dan menarik.',
            ],
            [
                'id' => 'm2',
                'title' => 'Cara Menentukan Harga Jual yang Menguntungkan',
                'category' => 'Keuangan Usaha',
                'duration' => '7 menit baca',
                'summary' => 'Hitung biaya bahan, kemasan, dan ongkos kirim agar usaha tetap untung tanpa memberatkan pembeli.',
            ],
            [
                'id' => 'm3',
                'title' => 'Mengemas Madu & Minuman Agar Aman Dikirim Jauh',
                'category' => 'Pengemasan',
                'duration' => '4 menit video',
                'summary' => 'Langkah sederhana membungkus botol kaca supaya tidak pecah saat dikirim ke luar pulau.',
            ],
        ];

        foreach ($materials as $m) {
            Material::create($m);
        }

        VerificationFormField::truncate();
        $fields = [
            [
                'field_key' => 'jenis_usaha_kehutanan',
                'label' => 'Jenis Usaha / Komoditas Kehutanan',
                'type' => 'select',
                'placeholder' => 'Pilih jenis komoditas utama',
                'options' => ['Kopi & Agroforestri', 'Madu Hutan & Lebah', 'Bambu & Rotan', 'Rempah & Herbal', 'Batik Ecoprint / Kriya', 'Pangan Hutan Lainnya'],
                'required' => true,
                'sort_order' => 1,
            ],
            [
                'field_key' => 'sk_perhutanan_sosial',
                'label' => 'Nomor SK Perhutanan Sosial / Izin KUPS (Jika Ada)',
                'type' => 'text',
                'placeholder' => 'Contoh: SK.1234/MENLHK-PSKL/2024 atau tulis Belum Ada',
                'options' => null,
                'required' => false,
                'sort_order' => 2,
            ],
            [
                'field_key' => 'jumlah_anggota',
                'label' => 'Jumlah Anggota Kelompok / Pengrajin yang Terlibat',
                'type' => 'text',
                'placeholder' => 'Contoh: 25 kepala keluarga',
                'options' => null,
                'required' => true,
                'sort_order' => 3,
            ],
            [
                'field_key' => 'kebutuhan_pendampingan',
                'label' => 'Kebutuhan Pendampingan Utama Saat Ini',
                'type' => 'textarea',
                'placeholder' => 'Contoh: Bantuan desain kemasan, foto produk, atau izin PIRT/Halal',
                'options' => null,
                'required' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($fields as $f) {
            VerificationFormField::create($f);
        }
    }
}
