<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EdukasiModel;
use App\Models\GunungModel;
use Illuminate\Support\Facades\DB;

class EducationSeeder extends Seeder
{
    public function run()
    {
        error_log("📚 Starting Education Content Seeder...");

        // Clear existing data
        DB::table('edukasis')->truncate();

        $educationData = [
            // Kategori: survival
            [
                'judul' => 'Gejala & Penanganan Hipotermia',
                'kategori' => 'survival',
                'deskripsi' => 'Hipotermia adalah kondisi darurat medis ketika tubuh kehilangan panas lebih cepat daripada panas yang dihasilkan. Pahami gejala seperti menggigil hebat, bicara melantur, dan koordinasi tubuh menurun. Penanganan: Ganti pakaian basah, beri minuman hangat, dan thermal blanket.',
                'sumber' => 'SAR Indonesia & Palang Merah',
                'link_video' => 'https://www.youtube.com/watch?v=0k3y6F8YvGg',
                'foto' => 'images/education/hypothermia.jpg'
            ],
            [
                'judul' => 'Manajemen Air & Logistik Pendakian',
                'kategori' => 'survival',
                'deskripsi' => 'Kalkulasi kebutuhan air harian (minimum 2-3 liter per orang). Jangan mengandalkan sumber air di peta tanpa verifikasi kondisi musim. Bawa filter air atau tablet pemurni jika harus mengambil air dari alam.',
                'sumber' => 'Outdoor Education Centers',
                'link_video' => 'https://www.youtube.com/watch?v=1T4L4pTOnOQ',
                'foto' => 'images/education/water_management.jpg'
            ],
            [
                'judul' => 'Cara Menggunakan Navigasi Darat',
                'kategori' => 'survival',
                'deskripsi' => 'Teknologi GPS bisa gagal (baterai habis/sinyal buruk). Pelajari cara menentukan titik koordinat, orientasi peta, dan cara menggunakan kompas bidik untuk navigasi cadangan.',
                'sumber' => 'Wanadri Hiking Manual',
                'link_video' => 'https://www.youtube.com/watch?v=R0uI1xMh-N0',
                'foto' => 'images/education/navigation.jpg'
            ],
            [
                'judul' => 'Memilih Sepatu Hiking yang Tepat',
                'kategori' => 'survival',
                'deskripsi' => 'Sepatu adalah investasi terpenting. Pilih yang memiliki grip tinggi, waterproof (Gore-Tex), dan menutupi pergelangan kaki (mid/high cut) untuk mencegah cedera engkel di jalur berbatu.',
                'sumber' => 'Gear Expert Review',
                'link_video' => 'https://www.youtube.com/watch?v=uD9XF_p3g2Q',
                'foto' => 'images/education/shoes.jpg'
            ],

            // Kategori: kebersihan
            [
                'judul' => 'Prinsip Leave No Trace (LNT)',
                'kategori' => 'kebersihan',
                'deskripsi' => '7 Prinsip LNT: Rencanakan pendakian, daki & kemping di tempat yang benar, kelola sampah dengan benar, jangan ambil apapun, minimalkan bekas api unggun, hormati satwa liar, dan hargai pendaki lain.',
                'sumber' => 'LNT.org',
                'link_video' => 'https://www.youtube.com/watch?v=fXvUfI_FfWc',
                'foto' => 'images/education/lnt.jpg'
            ],
            [
                'judul' => 'Bahaya Tissue Basah di Gunung',
                'kategori' => 'kebersihan',
                'deskripsi' => 'Tissue basah mengandung plastik (non-biodegradable) yang sulit terurai dalam waktu puluhan tahun. Selalu bawa kembali tissue basah Anda ke bawah atau gunakan air/tissue kering.',
                'sumber' => 'Environmental Guide',
                'link_video' => 'https://www.youtube.com/watch?v=kYI6j-id_h8',
                'foto' => 'images/education/waste.jpg'
            ],

            // Kategori: adab
            [
                'judul' => 'Etika Bertemu Pendaki Lain',
                'kategori' => 'adab',
                'deskripsi' => 'Pendaki yang naik memiliki prioritas jalan daripada yang turun. Saling sapa adalah budaya pendaki Indonesia. Jangan memutar musik keras-keras (speaker portable) karena mengganggu ketenangan alam.',
                'sumber' => 'Hiking Manners 101',
                'link_video' => 'https://www.youtube.com/watch?v=5UfG3G6nF2M',
                'foto' => 'images/education/etiquette.jpg'
            ],
            [
                'judul' => 'Menghormati Kearifan Lokal (Local Wisdom)',
                'kategori' => 'adab',
                'deskripsi' => 'Setiap gunung memiliki aturan adat yang berbeda. Izin di basecamp bukan sekadar administrasi, tapi juga bentuk penghormatan pada masyarakat sekitar lereng gunung.',
                'sumber' => 'Cultural Heritage',
                'link_video' => 'https://www.youtube.com/watch?v=x0w8I6tO89E',
                'foto' => 'images/education/culture.jpg'
            ],

            // Kategori: ibadah
            [
                'judul' => 'Tata Cara Sholat di Gunung (Tayammum)',
                'kategori' => 'ibadah',
                'deskripsi' => 'Keterbatasan air bukan halangan. Pelajari tata cara tayammum menggunakan debu atau permukaan batu yang bersih. Sholat bisa dilakukan dengan cara Jama\' dan Qoshor saat melakukan perjalanan jauh (musafir).',
                'sumber' => 'Panduan Ibadah Musafir',
                'link_video' => 'https://www.youtube.com/watch?v=KzY_K6d-d1U',
                'foto' => 'images/education/prayer.jpg'
            ],
            [
                'judul' => 'Menjaga Lisan di Alam Bebas',
                'kategori' => 'ibadah',
                'deskripsi' => 'Dalam keyakinan masyarakat Indonesia, menjaga ucapan (tidak sombong/takabur) di gunung adalah bagian dari adab dan keselamatan batin selama melakukan pendakian.',
                'sumber' => 'Spiritual Hiking',
                'link_video' => 'https://www.youtube.com/watch?v=UqN6vJCcKts',
                'foto' => 'images/education/spiritual.jpg'
            ],

            // Kategori: mitos
            [
                'judul' => 'Mitos Pasar Setan di Gunung Lawu',
                'kategori' => 'mitos',
                'deskripsi' => 'Legenda tentang suara riuh pasar di malam hari di area puncak Lawu. Pendaki disarankan untuk "membeli" secara simbolis dengan melempar koin jika mendengar suara tersebut untuk menghindari gangguan.',
                'sumber' => 'Urban Legend Indonesia',
                'link_video' => 'https://www.youtube.com/watch?v=mD_1G0R68y8',
                'foto' => 'images/education/myth_lawu.jpg'
            ],
            [
                'judul' => 'Misteri Jalur Pendakian Gunung Salak',
                'kategori' => 'mitos',
                'deskripsi' => 'Dikenal karena jalurnya yang mistis dan sering membuat pendaki tersesat. Masyarakat percaya adanya "kerajaan gaib" di area puncak manik. Tetap waspada dan jangan melanggar pantangan lokal.',
                'sumber' => 'Folklore Jawa Barat',
                'link_video' => 'https://www.youtube.com/watch?v=Bv0V_dI9_2U',
                'foto' => 'images/education/myth_salak.jpg'
            ],
            [
                'judul' => 'Legenda Dewi Anjani di Rinjani',
                'kategori' => 'mitos',
                'deskripsi' => 'Sosok ratu jin yang dipercaya menghuni Gunung Rinjani dan Danau Segara Anak. Masyarakat Sasak rutin melakukan upacara ritual sebagai bentuk penghormatan kepada sang dewi.',
                'sumber' => 'Mythology Lombok',
                'link_video' => 'https://www.youtube.com/watch?v=H7uXIdQd_nI',
                'foto' => 'images/education/myth_rinjani.jpg'
            ],

            // Extra survival tips
            [
                'judul' => 'Teknik Packing Carrier Efisien',
                'kategori' => 'survival',
                'deskripsi' => 'Barang ringan di bawah, barang berat di tengah dekat punggung. Pastikan distribusi beban merata agar tidak cepat lelah dan menjaga keseimbangan tubuh di jalur curam.',
                'sumber' => 'Backpacking Pro',
                'link_video' => 'https://www.youtube.com/watch?v=d_kX97p6Lms',
                'foto' => 'images/education/packing.jpg'
            ],
            [
                'judul' => 'Pertolongan Pertama RICE (Sprain)',
                'kategori' => 'survival',
                'deskripsi' => 'Metode RICE: Rest, Ice, Compression, Elevation. Segera lakukan jika terjadi cedera engkel sebelum melakukan evakuasi ke basecamp terdekat.',
                'sumber' => 'Medical Outdoor',
                'link_video' => 'https://www.youtube.com/watch?v=OBA0XvO1e2k',
                'foto' => 'images/education/rice.jpg'
            ]
        ];

        $mountainIds = GunungModel::pluck('id')->toArray();

        foreach ($educationData as $data) {
            // Assign a random mountain ID (must not be null)
            $data['gunung_id'] = $mountainIds[array_rand($mountainIds)];
            EdukasiModel::create($data);
        }

        error_log("✅ Seeded " . count($educationData) . " education articles.");
        error_log("🎉 Education seeder completed!");
    }
}
