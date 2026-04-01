<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdditionalMountainsSeeder extends Seeder
{
    public function run()
    {
        $mountains = [
            [
                'nama_gunung' => 'Gunung Leuser',
                'tinggi_mdpl' => 3404,
                'lokasi' => 'Aceh',
                'deskripsi' => 'Salah satu paru-paru dunia dengan keanekaragaman hayati yang luar biasa di Taman Nasional Gunung Leuser.',
                'status' => 'buka',
                'latitude' => 3.7942,
                'longitude' => 97.2155,
                'foto' => 'https://images.unsplash.com/photo-1588666309990-d68f08e3d4a6?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Sinabung',
                'tinggi_mdpl' => 2460,
                'lokasi' => 'Karo, Sumatera Utara',
                'deskripsi' => 'Gunung api aktif yang terkenal dengan erupsi panjangnya, memiliki pemandangan dataran tinggi Karo yang indah.',
                'status' => 'tutup', // Sering erupsi
                'latitude' => 3.1700,
                'longitude' => 98.3920,
                'foto' => 'https://images.unsplash.com/photo-1596395819057-e37f6cb00989?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Gede',
                'tinggi_mdpl' => 2958,
                'lokasi' => 'Cianjur - Sukabumi, Jawa Barat',
                'deskripsi' => 'Favorit pendaki Jakarta. Memiliki Alun-alun Suryakencana yang luas dan penuh bunga Edelweiss.',
                'status' => 'buka',
                'latitude' => -6.7900,
                'longitude' => 106.9600,
                'foto' => 'https://images.unsplash.com/photo-1624391672323-fa53f2c525f0?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Pangrango',
                'tinggi_mdpl' => 3019,
                'lokasi' => 'Cianjur - Sukabumi, Jawa Barat',
                'deskripsi' => 'Tetangga Gunung Gede, menawarkan jalur yang lebih liar dan alami melalui Lembah Mandalawangi.',
                'status' => 'buka',
                'latitude' => -6.7770,
                'longitude' => 106.9630,
                'foto' => 'https://images.unsplash.com/photo-1627663523555-46740612440f?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Papandayan',
                'tinggi_mdpl' => 2665,
                'lokasi' => 'Garut, Jawa Barat',
                'deskripsi' => 'Gunung yang ramah pemula dengan kawah belerang yang eksotis dan Hutan Mati yang ikonik.',
                'status' => 'buka',
                'latitude' => -7.3160,
                'longitude' => 107.7330,
                'foto' => 'https://images.unsplash.com/photo-1655848259744-1f600fb16bc2?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Cikuray',
                'tinggi_mdpl' => 2821,
                'lokasi' => 'Garut, Jawa Barat',
                'deskripsi' => 'Gunung tertinggi di Garut, terkenal dengan lautan awan yang sangat memukau dari puncaknya.',
                'status' => 'buka',
                'latitude' => -7.3210,
                'longitude' => 107.8600,
                'foto' => 'https://images.unsplash.com/photo-1658406795415-392176985472?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Ciremai',
                'tinggi_mdpl' => 3078,
                'lokasi' => 'Kuningan - Majalengka, Jawa Barat',
                'deskripsi' => 'Atap Jawa Barat. Jalur pendakiannya cukup terjal namun menawarkan pemandangan Laut Jawa dari puncak.',
                'status' => 'buka',
                'latitude' => -6.8920,
                'longitude' => 108.4070,
                'foto' => 'https://images.unsplash.com/photo-1664426511119-967a5b399120?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Salak',
                'tinggi_mdpl' => 2211,
                'lokasi' => 'Bogor - Sukabumi, Jawa Barat',
                'deskripsi' => 'Terkenal dengan jalur yang menantang dan mistis, serta keasrian hutannya yang masih sangat terjaga.',
                'status' => 'buka',
                'latitude' => -6.7170,
                'longitude' => 106.7330,
                'foto' => 'https://images.unsplash.com/photo-1662973164998-333068e4c8bc?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Sindoro',
                'tinggi_mdpl' => 3136,
                'lokasi' => 'Temanggung - Wonosobo, Jawa Tengah',
                'deskripsi' => 'Gunung kembar Sumbing yang memiliki kawah aktif dan pemandangan sunrise yang spektakuler.',
                'status' => 'buka',
                'latitude' => -7.3000,
                'longitude' => 109.9970,
                'foto' => 'https://images.unsplash.com/photo-1616422709210-671dd389178f?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Sumbing',
                'tinggi_mdpl' => 3371,
                'lokasi' => 'Temanggung - Wonosobo - Magelang, Jawa Tengah',
                'deskripsi' => 'Gunung tertinggi kedua di Jawa Tengah, trek yang menantang namun sangat indah.',
                'status' => 'buka',
                'latitude' => -7.3840,
                'longitude' => 110.0750,
                'foto' => 'https://images.unsplash.com/photo-1615412497049-74e9f783359d?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Lawu',
                'tinggi_mdpl' => 3265,
                'lokasi' => 'Karanganyar (Jateng) - Magetan (Jatim)',
                'deskripsi' => 'Gunung "sejuta umat" dengan warung tertinggi Mbok Yem. Kaya akan situs sejarah dan spiritual.',
                'status' => 'buka',
                'latitude' => -7.6250,
                'longitude' => 111.1900,
                'foto' => 'https://images.unsplash.com/photo-1596464522435-faf7f04135ac?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Merbabu',
                'tinggi_mdpl' => 3145,
                'lokasi' => 'Magelang - Boyolali - Semarang, Jawa Tengah',
                'deskripsi' => 'Terkenal dengan pemandangan sabana yang sangat luas dan indah di jalur Selo.',
                'status' => 'buka',
                'latitude' => -7.4550,
                'longitude' => 110.4400,
                'foto' => 'https://images.unsplash.com/photo-1698267703889-06c41f9acba5?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Raung',
                'tinggi_mdpl' => 3332,
                'lokasi' => 'Banyuwangi - Bondowoso - Jember, Jawa Timur',
                'deskripsi' => 'Memiliki kaldera kering terbesar di Jawa dan jalur "Sirotol Mustaqim" yang ekstrem.',
                'status' => 'buka',
                'latitude' => -8.1250,
                'longitude' => 114.0420,
                'foto' => 'https://images.unsplash.com/photo-1634638703058-f9ced3f10f44?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Ijen',
                'tinggi_mdpl' => 2799,
                'lokasi' => 'Banyuwangi - Bondowoso, Jawa Timur',
                'deskripsi' => 'Fenomena Blue Fire yang mendunia, hanya ada dua di dunia. Kawah asam terbesar di dunia.',
                'status' => 'buka',
                'latitude' => -8.0580,
                'longitude' => 114.2420,
                'foto' => 'https://images.unsplash.com/photo-1555058170-94d5f5016a2c?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Arjuno',
                'tinggi_mdpl' => 3339,
                'lokasi' => 'Malang - Pasuruan, Jawa Timur',
                'deskripsi' => 'Gunung dengan situs-situs bersejarah peninggalan kerajaan Majapahit di sepanjang jalurnya.',
                'status' => 'buka',
                'latitude' => -7.7660,
                'longitude' => 112.5830,
                'foto' => 'https://images.unsplash.com/photo-1632128710381-81d06e2329d2?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Welirang',
                'tinggi_mdpl' => 3156,
                'lokasi' => 'Malang - Pasuruan, Jawa Timur',
                'deskripsi' => 'Tetangga Arjuno, gunung belerang aktif dengan kawah yang masih ditambang secara tradisional.',
                'status' => 'buka',
                'latitude' => -7.7250,
                'longitude' => 112.5670,
                'foto' => 'https://images.unsplash.com/photo-1650893359677-744038136bc2?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Agung',
                'tinggi_mdpl' => 3031,
                'lokasi' => 'Karangasem, Bali',
                'deskripsi' => 'Gunung tertinggi dan tersuci di Bali. Puncaknya menyajikan pemandangan pulau Bali dan Lombok.',
                'status' => 'buka',
                'latitude' => -8.3430,
                'longitude' => 115.5080,
                'foto' => 'https://images.unsplash.com/photo-1695551717387-a2f64f3d2f26?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Batur',
                'tinggi_mdpl' => 1717,
                'lokasi' => 'Bangli, Bali',
                'deskripsi' => 'Gunung purba dengan kaldera yang luas dan danau Batur yang indah. Spot sunrise populer.',
                'status' => 'buka',
                'latitude' => -8.2420,
                'longitude' => 115.3750,
                'foto' => 'https://images.unsplash.com/photo-1505993597083-3bd19fb75e57?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Tambora',
                'tinggi_mdpl' => 2850,
                'lokasi' => 'Dompu - Bima, Nusa Tenggara Barat',
                'deskripsi' => 'Terkenal dengan letusan dahsyat tahun 1815 yang mengubah iklim dunia. Memiliki kaldera raksasa.',
                'status' => 'buka',
                'latitude' => -8.2500,
                'longitude' => 118.0000,
                'foto' => 'https://images.unsplash.com/photo-1704287958822-3f25530f337a?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Latimojong (Rante Mario)',
                'tinggi_mdpl' => 3478,
                'lokasi' => 'Enrekang, Sulawesi Selatan',
                'deskripsi' => 'Atap Sulawesi dengan puncak Rante Mario. Jalurnya melewati hutan lumut yang eksotis.',
                'status' => 'buka',
                'latitude' => -3.5130,
                'longitude' => 120.0200,
                'foto' => 'https://images.unsplash.com/photo-1662541432422-92e946006451?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
             [
                'nama_gunung' => 'Gunung Binaiya',
                'tinggi_mdpl' => 3027,
                'lokasi' => 'Pulau Seram, Maluku',
                'deskripsi' => 'Puncak tertinggi di Kepulauan Maluku, terkenal dengan medan yang bervariasi dari hutan hujan hingga batuan karst tajam.',
                'status' => 'buka',
                'latitude' => -3.1750,
                'longitude' => 129.4560,
                'foto' => 'https://images.unsplash.com/photo-1671368764352-3f5f4c640f25?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ],
            [
                'nama_gunung' => 'Gunung Bukit Raya',
                'tinggi_mdpl' => 2278,
                'lokasi' => 'Kalimantan Barat - Kalimantan Tengah',
                'deskripsi' => 'Puncak tertinggi di Kalimantan (bagian Indonesia). Ekspedisi menembus hutan hujan tropis Borneo yang lebat.',
                'status' => 'buka',
                'latitude' => -0.6620,
                'longitude' => 112.7230,
                'foto' => 'https://images.unsplash.com/photo-1644496481654-0e77a2a83e8e?fm=jpg&q=80&w=1200&auto=format&fit=crop'
            ]
        ];

        foreach ($mountains as $data) {
            // Update photo for existing mountains or insert new ones
            DB::table('gunungs')->updateOrInsert(
                ['nama_gunung' => $data['nama_gunung']],
                [
                    'tinggi_mdpl' => $data['tinggi_mdpl'],
                    'lokasi' => $data['lokasi'],
                    'deskripsi' => $data['deskripsi'],
                    'status' => $data['status'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'foto' => $data['foto'] ?? null,
                    'updated_at' => now(),
                ]
            );
            $this->command->info("Synced: " . $data['nama_gunung']);
        }
    }
}
