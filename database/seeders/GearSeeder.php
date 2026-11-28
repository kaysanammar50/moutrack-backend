<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GearCategory;
use App\Models\GearItem;
use App\Models\ArticleRekomendasi;

class GearSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Gear
        $tendaCat = GearCategory::firstOrCreate(['slug' => 'tenda-shelter'], [
            'nama_kategori' => 'Tenda & Shelter',
            'icon' => 'fa-campground',
            'deskripsi' => 'Pilihan tenda tahan badai dan shelter darurat terbaik untuk pendakian gunung di Indonesia.'
        ]);

        $carrierCat = GearCategory::firstOrCreate(['slug' => 'carrier-tas-gunung'], [
            'nama_kategori' => 'Carrier & Tas Gunung',
            'icon' => 'fa-hiking',
            'deskripsi' => 'Rekomendasi tas carrier 40L - 70L dengan backsystem ergonomis & sirkulasi udara baik.'
        ]);

        $sepatuCat = GearCategory::firstOrCreate(['slug' => 'sepatu-gunung'], [
            'nama_kategori' => 'Sepatu & Footwear',
            'icon' => 'fa-shoe-prints',
            'deskripsi' => 'Sepatu gunung tahan air (waterproof) dengan grip outsole anti-selip di jalur berlumpur.'
        ]);

        // 2. Sample Gear Items (dengan link TikTok Shop, Shopee, Tokopedia)
        GearItem::firstOrCreate(['slug' => 'eiger-rhino-60l'], [
            'kategori_id' => $carrierCat->id,
            'nama_produk' => 'Eiger Rhino 60L Carrier',
            'brand' => 'Eiger',
            'harga_estimasi' => 1250000,
            'rating' => 4.9,
            'review_singkat' => 'Carrier tangguh kapasitas 60 liter dengan frame aluminium ganda dan raincover bawaan.',
            'kelebihan' => 'Jahitan sangat kuat, Backsystem dapat disesuaikan, Beban terbagi merata',
            'kekurangan' => 'Bobot agak berat dibanding carrier ultra-light',
            'link_tiktok' => 'https://vt.tiktok.com/ZS.../?aff=mountrack',
            'link_shopee' => 'https://shopee.co.id/product/eiger-rhino-60l',
            'link_tokopedia' => 'https://tokopedia.com/eiger-official/rhino-60l',
            'badge' => 'Pilihan Utama Pendaki',
            'is_active' => true,
        ]);

        GearItem::firstOrCreate(['slug' => 'naturehike-mongar-2'], [
            'kategori_id' => $tendaCat->id,
            'nama_produk' => 'Naturehike Mongar 2 Ultralight',
            'brand' => 'Naturehike',
            'harga_estimasi' => 1450000,
            'rating' => 4.8,
            'review_singkat' => 'Tenda 2 pintu ganda kapasitas 2 orang berbobot hanya 1.8kg dengan tahan air PU 4000mm.',
            'kelebihan' => 'Sangat ringan (Ultralight), Vestibule luas di 2 sisi, Tahan hujan lebat',
            'kekurangan' => 'Frame pasak butuh ketelitian saat angin kencang',
            'link_tiktok' => 'https://vt.tiktok.com/ZS.../?aff=mountrack',
            'link_shopee' => 'https://shopee.co.id/product/naturehike-mongar-2',
            'link_tokopedia' => 'https://tokopedia.com/naturehike/mongar-2',
            'badge' => 'Viral di TikTok',
            'is_active' => true,
        ]);

        GearItem::firstOrCreate(['slug' => 'sepatu-eiger-pollux-waterproof'], [
            'kategori_id' => $sepatuCat->id,
            'nama_produk' => 'Eiger Pollux Waterproof Boot',
            'brand' => 'Eiger',
            'harga_estimasi' => 950000,
            'rating' => 4.7,
            'review_singkat' => 'Sepatu mid-cut tahan air dengan teknologi Tropic Waterproof dan sol Vibram anti slip.',
            'kelebihan' => 'Proteksi ankle kokoh, Waterproof efektif, Cengkraman sol kuat di batu basah',
            'kekurangan' => 'Perlu penyesuaian (break-in) 2-3 kali pemakaian awal',
            'link_tiktok' => 'https://vt.tiktok.com/ZS.../?aff=mountrack',
            'link_shopee' => 'https://shopee.co.id/product/eiger-pollux',
            'link_tokopedia' => 'https://tokopedia.com/eiger/pollux',
            'badge' => 'Best Value Waterproof',
            'is_active' => true,
        ]);

        // 3. Sample Artikel SEO Rekomendasi
        ArticleRekomendasi::firstOrCreate(['slug' => 'rekomendasi-carrier-gunung-terbaik-2026'], [
            'judul' => '7 Rekomendasi Carrier 50L - 60L Terbaik & Tahan Lama 2026',
            'meta_title' => '7 Rekomendasi Carrier 50L - 60L Terbaik 2026 | Mountrack',
            'meta_description' => 'Cari tas gunung carrier 50L-60L yang kuat dan nyaman di punggung? Simak 7 rekomendasi carrier lokal & luar terbaik dengan harga terjangkau.',
            'meta_keywords' => 'rekomendasi carrier, tas gunung 60l, eiger rhino, carrier murah berkualitas, perlengkapan pendaki',
            'ringkasan' => 'Daftar tas gunung carrier terbaik pilihan pendaki Indonesia untuk ekspedisi 2-4 hari.',
            'konten_html' => '<p>Memilih tas carrier yang tepat sangat menentukan kenyamanan dan keselamatan punggung Anda selama mendaki gunung...</p>',
            'views_count' => 128,
            'is_published' => true,
        ]);
    }
}
