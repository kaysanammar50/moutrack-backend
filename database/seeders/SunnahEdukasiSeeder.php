<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\EdukasiModel;
use Carbon\Carbon;

class SunnahEdukasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $gunungId = 1; // Default Semeru

        $articles = [
            [
                'gunung_id' => $gunungId,
                'judul' => 'Sunnah Saat Mendaki & Menurun (Takbir & Tasbih)',
                'kategori' => 'ibadah', // Sesuai ENUM
                'deskripsi' => "Dari Jabir bin Abdillah radhiyallahu 'anhuma, ia berkata: \n\n'Apabila kami naik (jalan menanjak), kami bertakbir (Allahu Akbar), dan apabila kami turun (jalan menurun), kami bertasbih (Subhanallah).' (HR. Bukhari)\n\nHikmahnya adalah menyadari kebesaran Allah saat kita berada di tempat tinggi, dan menyucikan Allah dari kekurangan saat kita berada di tempat rendah.",
                'foto' => 'https://images.unsplash.com/photo-1504280501179-fac52dd23085?q=80&w=2070&auto=format&fit=crop', 
                'sumber' => 'HR. Bukhari',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'gunung_id' => $gunungId,
                'judul' => 'Adab Safar: Niat & Doa',
                'kategori' => 'adab', // Sesuai ENUM
                'deskripsi' => "Sebelum memulai pendakian, luruskan niat bahwa perjalanan ini untuk mentadabburi ciptaan Allah (Tadabbur Alam), bukan untuk kesombongan.\n\nJangan lupa membaca doa keluar rumah:\n'Bismillahi tawakkaltu 'alallah, laa hawla wa laa quwwata illaa billah'\n\nDan doa naik kendaraan:\n'Subhanalladzi sakhkhara lana hadza wa ma kunna lahu muqrinin...'",
                'foto' => 'https://images.unsplash.com/photo-1528659556209-66e855073070?q=80&w=2070&auto=format&fit=crop',
                'sumber' => 'Kitab Adab Safar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'gunung_id' => $gunungId,
                'judul' => 'Larangan Merusak Alam (Hifdzul Bi\'ah)',
                'kategori' => 'kebersihan', // Sesuai ENUM
                'deskripsi' => "Islam sangat menjaga kelestarian alam. Rasulullah SAW melarang menebang pohon tanpa alasan yang hajiyat (mendesak) dan melarang membunuh hewan sembarangan.\n\n'Janganlah kamu berbuat kerusakan di muka bumi sesudah (Allah) memperbaikinya...' (QS. Al-A'raf: 56)\n\nSebagai pendaki muslim, wajib membawa turun sampah kita kembali.",
                'foto' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb7d5763?q=80&w=2070&auto=format&fit=crop',
                'sumber' => 'Fiqih Lingkungan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'gunung_id' => $gunungId,
                'judul' => 'Panduan Shalat di Gunung',
                'kategori' => 'ibadah', // Sesuai ENUM
                'deskripsi' => "Shalat adalah kewajiban yang tidak boleh ditinggalkan meski di puncak gunung.\n\n1. Wudhu: Jika air langka, boleh Tayamum.\n2. Arah Kiblat: Gunakan kompas atau patokan matahari terbenam (Barat).\n3. Tempat: Pastikan tempat suci dari najis.",
                'foto' => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae?q=80&w=2070&auto=format&fit=crop',
                'sumber' => 'Fiqih Shalat Safar',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'gunung_id' => $gunungId,
                'judul' => 'Tadabbur Alam',
                'kategori' => 'ibadah', // Sesuai ENUM
                'deskripsi' => "Pendakian bukan sekadar menaklukkan puncak, tapi menaklukkan ego. Melihat gunung yang kokoh, seharusnya mengingatkan kita betapa kecilnya manusia di hadapan Pencipta.\n\n'Dan gunung-gunung dipancangkan-Nya dengan teguh.' (QS. An-Nazi'at: 32)",
                'foto' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=2070&auto=format&fit=crop',
                'sumber' => 'Al-Quran',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('edukasis')->insert($articles);
    }
}
