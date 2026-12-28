<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\DailyTip;
use App\Models\Education;
use App\Models\EmergencyContact;
use App\Models\MythFact;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Dummy (Admin & User)
        User::updateOrCreate(
            ['email' => 'admin@sehat.test'],
            [
                'name' => 'Admin Sehat',
                'role' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@sehat.test'],
            [
                'name' => 'Budi Santoso',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 2. 6 Kategori Kesehatan
        $categoriesData = [
            [
                'name' => 'Gizi',
                'slug' => 'gizi',
                'icon' => 'utensils',
                'color_hex' => '#10B981',
            ],
            [
                'name' => 'Mental',
                'slug' => 'mental',
                'icon' => 'brain',
                'color_hex' => '#8B5CF6',
            ],
            [
                'name' => 'P3K',
                'slug' => 'p3k',
                'icon' => 'heart-pulse',
                'color_hex' => '#EF4444',
            ],
            [
                'name' => 'Ibu & Anak',
                'slug' => 'ibu-anak',
                'icon' => 'baby',
                'color_hex' => '#EC4899',
            ],
            [
                'name' => 'Pencegahan',
                'slug' => 'pencegahan',
                'icon' => 'shield-check',
                'color_hex' => '#3B82F6',
            ],
            [
                'name' => 'Kebugaran',
                'slug' => 'kebugaran',
                'icon' => 'activity',
                'color_hex' => '#F59E0B',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        // 3. 8 Materi Edukasi Minim Teks
        $educationsData = [
            [
                'category_id' => $categories['gizi']->id,
                'title' => 'Panduan Isi Piringku untuk Gizi Seimbang',
                'slug' => 'panduan-isi-piringku-gizi-seimbang',
                'short_summary' => 'Pola makan seimbang membantu menjaga energi harian dan mencegah penyakit tidak menular. Terapkan pembagian porsi sederhana di setiap waktu makan.',
                'key_points' => [
                    'Setengah piring diisi sayur dan buah beragam warna.',
                    'Seperempat piring berisi karbohidrat kompleks seperti nasi merah atau ubi.',
                    'Seperempat piring untuk protein hewani dan nabati.',
                    'Batasi gula maksimal 4 sendok makan dan garam 1 sendok teh per hari.',
                ],
                'image_path' => null,
                'read_time' => 3,
                'views' => 128,
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['gizi']->id,
                'title' => 'Pentingnya Hidrasi Cukup Setiap Hari',
                'slug' => 'pentingnya-hidrasi-cukup-setiap-hari',
                'short_summary' => 'Kekurangan cairan ringan dapat menurunkan fokus dan memicu kelelahan. Minum air putih secara teratur menjaga fungsi organ tetap optimal.',
                'key_points' => [
                    'Minum sekitar 8 gelas atau 2 liter air putih setiap hari.',
                    'Pantau warna urine; kuning pucat menandakan hidrasi baik.',
                    'Kurangi minuman berpemanis kemasan yang tinggi kalori.',
                ],
                'image_path' => null,
                'read_time' => 2,
                'views' => 94,
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['mental']->id,
                'title' => 'Teknik Pernapasan 4-7-8 untuk Redakan Stres',
                'slug' => 'teknik-pernapasan-4-7-8-redakan-stres',
                'short_summary' => 'Stres berkepanjangan dapat mengganggu kualitas tidur dan daya tahan tubuh. Latihan pernapasan terstruktur membantu menenangkan sistem saraf dalam hitungan menit.',
                'key_points' => [
                    'Tarik napas perlahan melalui hidung selama 4 detik.',
                    'Tahan napas dengan rileks selama 7 detik.',
                    'Hembuskan napas perlahan lewat mulut selama 8 detik.',
                    'Ulangi siklus sebanyak 4 kali saat merasa cemas atau sebelum tidur.',
                ],
                'image_path' => null,
                'read_time' => 2,
                'views' => 156,
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['p3k']->id,
                'title' => 'Pertolongan Pertama Luka Bakar Ringan di Rumah',
                'slug' => 'pertolongan-pertama-luka-bakar-ringan',
                'short_summary' => 'Penanganan cepat pada luka bakar ringan mencegah kerusakan jaringan lebih dalam dan infeksi. Hindari mengoleskan bahan rumah tangga yang justru memperparah luka.',
                'key_points' => [
                    'Aliri luka dengan air dingin mengalir selama 10-20 menit.',
                    'Jangan oleskan pasta gigi, mentega, atau minyak pada luka.',
                    'Tutup longgar dengan kasa steril tanpa memecahkan lepuhan.',
                    'Segera ke fasilitas kesehatan jika luka lebar atau melepuh parah.',
                ],
                'image_path' => null,
                'read_time' => 3,
                'views' => 210,
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['ibu-anak']->id,
                'title' => 'Cegah Stunting Sejak 1000 Hari Pertama Kehidupan',
                'slug' => 'cegah-stunting-1000-hari-pertama-kehidupan',
                'short_summary' => 'Periode kehamilan hingga anak usia dua tahun menentukan tumbuh kembang otak dan fisiknya. Asupan gizi tepat dan pemantauan rutin adalah kunci pencegahan.',
                'key_points' => [
                    'Penuhi kebutuhan zat besi dan asam folat ibu selama kehamilan.',
                    'Berikan ASI eksklusif selama 6 bulan pertama kehidupan bayi.',
                    'Lanjutkan MPASI kaya protein hewani seperti telur, ikan, dan daging.',
                    'Rutin pantau berat dan tinggi badan anak di Posyandu setiap bulan.',
                ],
                'image_path' => null,
                'read_time' => 4,
                'views' => 175,
                'is_featured' => true,
            ],
            [
                'category_id' => $categories['pencegahan']->id,
                'title' => 'Langkah 3M Plus untuk Cegah Demam Berdarah',
                'slug' => 'langkah-3m-plus-cegah-demam-berdarah',
                'short_summary' => 'Nyamuk Aedes aegypti berkembang biak cepat di genangan air bersih sekitar rumah. Pemberantasan sarang nyamuk secara rutin jauh lebih efektif daripada sekadar fogging.',
                'key_points' => [
                    'Menguras bak mandi dan tempat penampungan air minimal seminggu sekali.',
                    'Menutup rapat wadah penyimpanan air agar tidak jadi tempat bertelur.',
                    'Mendaur ulang atau menyingkirkan barang bekas penampung air hujan.',
                    'Gunakan kelambu, losion anti-nyamuk, atau tanaman pengusir nyamuk.',
                ],
                'image_path' => null,
                'read_time' => 3,
                'views' => 142,
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['pencegahan']->id,
                'title' => 'Cuci Tangan Pakai Sabun: 6 Langkah WHO',
                'slug' => 'cuci-tangan-pakai-sabun-6-langkah-who',
                'short_summary' => 'Kebiasaan mencuci tangan pakai sabun mampu memutus rantai penularan diare dan infeksi saluran pernapasan. Lakukan selama minimal 20 detik sebelum makan dan setelah dari toilet.',
                'key_points' => [
                    'Gosok telapak tangan, punggung tangan, dan sela-sela jari.',
                    'Bersihkan ujung jari dan ibu jari dengan gerakan memutar.',
                    'Bilas di bawah air mengalir lalu keringkan dengan tisu atau handuk bersih.',
                ],
                'image_path' => null,
                'read_time' => 2,
                'views' => 89,
                'is_featured' => false,
            ],
            [
                'category_id' => $categories['kebugaran']->id,
                'title' => 'Aktivitas Fisik 150 Menit per Minggu untuk Jantung Sehat',
                'slug' => 'aktivitas-fisik-150-menit-per-minggu',
                'short_summary' => 'Bergerak aktif secara rutin menurunkan risiko penyakit jantung, diabetes, dan obesitas. Anda tidak harus ke gym; jalan cepat atau bersepeda santai sudah sangat bermanfaat.',
                'key_points' => [
                    'Lakukan olahraga intensitas sedang 30 menit sehari, 5 hari seminggu.',
                    'Pilih aktivitas yang disukai seperti jalan cepat, senam, atau berenang.',
                    'Kurangi waktu duduk terlalu lama dengan peregangan setiap 1 jam.',
                ],
                'image_path' => null,
                'read_time' => 3,
                'views' => 112,
                'is_featured' => false,
            ],
        ];

        foreach ($educationsData as $edu) {
            Education::updateOrCreate(
                ['slug' => $edu['slug']],
                $edu
            );
        }

        // 4. 6 Soal Mitos vs Fakta
        $mythsFactsData = [
            [
                'statement' => 'Minum air es saat makan membuat lemak membeku di perut.',
                'is_fact' => false,
                'explanation' => 'Suhu tubuh manusia akan langsung menghangatkan air yang diminum sehingga tidak membekukan lemak makanan.',
                'is_active' => true,
            ],
            [
                'statement' => 'Mengoleskan pasta gigi pada luka bakar membantu mendinginkan kulit.',
                'is_fact' => false,
                'explanation' => 'Pasta gigi dapat memerangkap panas dan mengiritasi jaringan luka bakar sehingga meningkatkan risiko infeksi.',
                'is_active' => true,
            ],
            [
                'statement' => 'Vaksinasi tetap aman dan penting diberikan meski anak terlihat sehat.',
                'is_fact' => true,
                'explanation' => 'Vaksin justru bekerja melatih sistem kekebalan tubuh anak sebelum terpapar penyakit menular berbahaya.',
                'is_active' => true,
            ],
            [
                'statement' => 'Tidur kurang dari 6 jam setiap malam dapat meningkatkan risiko hipertensi.',
                'is_fact' => true,
                'explanation' => 'Kurang tidur kronis mengganggu regulasi hormon stres dan tekanan darah dalam tubuh.',
                'is_active' => true,
            ],
            [
                'statement' => 'Mandi malam hari secara langsung menyebabkan penyakit rematik.',
                'is_fact' => false,
                'explanation' => 'Rematik disebabkan oleh gangguan autoimun atau peradangan sendi, bukan karena mandi di malam hari.',
                'is_active' => true,
            ],
            [
                'statement' => 'Antibiotik harus dihabiskan sesuai resep dokter meski gejala sudah membaik.',
                'is_fact' => true,
                'explanation' => 'Menghentikan antibiotik terlalu cepat dapat memicu bakteri bertahan hidup dan menjadi kebal terhadap obat.',
                'is_active' => true,
            ],
        ];

        foreach ($mythsFactsData as $item) {
            MythFact::updateOrCreate(
                ['statement' => $item['statement']],
                $item
            );
        }

        // 5. 5 Tips Harian Singkat
        $tipsData = [
            [
                'tip_text' => 'Minum segelas air putih segera setelah bangun tidur untuk mengembalikan cairan tubuh.',
                'category_label' => 'Hidrasi',
                'is_active' => true,
            ],
            [
                'tip_text' => 'Terapkan aturan 20-20-20: setiap 20 menit menatap layar, lihat objek sejauh 20 kaki selama 20 detik.',
                'category_label' => 'Kesehatan Mata',
                'is_active' => true,
            ],
            [
                'tip_text' => 'Berjemur di bawah sinar matahari pagi selama 10-15 menit untuk membantu sintesis vitamin D.',
                'category_label' => 'Imunitas',
                'is_active' => true,
            ],
            [
                'tip_text' => 'Pilih tangga daripada lift jika hanya naik 1-2 lantai untuk menambah aktivitas fisik harian.',
                'category_label' => 'Kebugaran',
                'is_active' => true,
            ],
            [
                'tip_text' => 'Jauhkan gawai 30 menit sebelum tidur agar kualitas istirahat malam lebih nyenyak.',
                'category_label' => 'Kualitas Tidur',
                'is_active' => true,
            ],
        ];

        foreach ($tipsData as $tip) {
            DailyTip::updateOrCreate(
                ['tip_text' => $tip['tip_text']],
                $tip
            );
        }

        // 6. 4 Kontak Darurat Indonesia
        $contactsData = [
            [
                'name' => 'Layanan Panggilan Darurat Nasional',
                'phone_number' => '112',
                'description' => 'Nomor tunggal bebas pulsa untuk kondisi darurat terpadu (medis, kebakaran, bencana, dan keamanan) di seluruh Indonesia.',
                'icon' => 'phone-call',
                'sort_order' => 1,
            ],
            [
                'name' => 'Ambulans & Gawat Darurat Medis (PSC 119)',
                'phone_number' => '118 / 119',
                'description' => 'Layanan cepat tanggap kegawatdaruratan medis dan ambulans Kementerian Kesehatan RI 24 jam.',
                'icon' => 'ambulance',
                'sort_order' => 2,
            ],
            [
                'name' => 'Layanan SAPA KemenPPPA',
                'phone_number' => '129',
                'description' => 'Sahabat Perempuan dan Anak untuk pelaporan darurat kekerasan, perlindungan anak, dan pendampingan psikososial.',
                'icon' => 'shield-alert',
                'sort_order' => 3,
            ],
            [
                'name' => 'Kepolisian Negara RI',
                'phone_number' => '110',
                'description' => 'Layanan darurat kepolisian 24 jam untuk laporan kecelakaan lalu lintas, tindak kejahatan, dan gangguan keamanan.',
                'icon' => 'siren',
                'sort_order' => 4,
            ],
        ];

        foreach ($contactsData as $contact) {
            EmergencyContact::updateOrCreate(
                ['phone_number' => $contact['phone_number']],
                $contact
            );
        }
    }
}
