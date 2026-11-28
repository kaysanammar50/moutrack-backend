<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GearItem;
use App\Models\GearCategory;
use Illuminate\Support\Str;

class AdminGearController extends Controller
{
    public function index()
    {
        $gears = GearItem::with('category')->latest()->paginate(15);
        return view('admin.gear.index', compact('gears'));
    }

    public function create()
    {
        $categories = GearCategory::all();
        return view('admin.gear.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:gear_categories,id',
            'harga_estimasi' => 'required|numeric',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_galeri.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'link_tiktok' => 'nullable|url',
            'link_shopee' => 'nullable|url',
            'link_tokopedia' => 'nullable|url',
        ]);

        // Otomatis buat slug rapi SEO dari nama produk
        $baseSlug = Str::slug($request->nama_produk);
        $slug = $baseSlug;
        $count = 1;
        while (GearItem::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        // Handle foto utama
        $fotoUtamaPath = null;
        if ($request->hasFile('foto_produk')) {
            $fotoUtamaPath = $request->file('foto_produk')->store('gears', 'public');
        }

        // Handle foto galeri multi-upload
        $fotoGaleriPaths = [];
        if ($request->hasFile('foto_galeri')) {
            foreach ($request->file('foto_galeri') as $file) {
                $fotoGaleriPaths[] = $file->store('gears', 'public');
            }
        }

        if (!$fotoUtamaPath && !empty($fotoGaleriPaths)) {
            $fotoUtamaPath = $fotoGaleriPaths[0];
        }

        GearItem::create([
            'nama_produk' => $request->nama_produk,
            'kategori_id' => $request->kategori_id,
            'brand' => $request->brand,
            'slug' => $slug,
            'harga_estimasi' => $request->harga_estimasi,
            'foto_produk' => $fotoUtamaPath,
            'foto_galeri' => $fotoGaleriPaths,
            'rating' => $request->input('rating', 5.0),
            'review_singkat' => $request->review_singkat,
            'kelebihan' => $request->kelebihan,
            'kekurangan' => $request->kekurangan,
            'link_tiktok' => $request->link_tiktok,
            'link_shopee' => $request->link_shopee,
            'link_tokopedia' => $request->link_tokopedia,
            'badge' => $request->badge,
            'is_active' => true,
        ]);

        return redirect()->route('admin-gear.index')->with('success', 'Produk & Auto-Slug SEO berhasil disimpan!');
    }

    public function edit($id)
    {
        $gear = GearItem::findOrFail($id);
        $categories = GearCategory::all();
        return view('admin.gear.edit', compact('gear', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $gear = GearItem::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori_id' => 'required|exists:gear_categories,id',
            'harga_estimasi' => 'required|numeric',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_galeri.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'link_tiktok' => 'nullable|url',
            'link_shopee' => 'nullable|url',
            'link_tokopedia' => 'nullable|url',
        ]);

        // Re-generate slug jika nama berubah
        if ($gear->nama_produk !== $request->nama_produk) {
            $baseSlug = Str::slug($request->nama_produk);
            $slug = $baseSlug;
            $count = 1;
            while (GearItem::where('slug', $slug)->where('id', '!=', $gear->id)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            $gear->slug = $slug;
        }

        if ($request->hasFile('foto_produk')) {
            $gear->foto_produk = $request->file('foto_produk')->store('gears', 'public');
        }

        if ($request->hasFile('foto_galeri')) {
            $galeri = [];
            foreach ($request->file('foto_galeri') as $file) {
                $galeri[] = $file->store('gears', 'public');
            }
            $gear->foto_galeri = array_merge($gear->foto_galeri ?? [], $galeri);
        }

        $gear->nama_produk = $request->nama_produk;
        $gear->kategori_id = $request->kategori_id;
        $gear->brand = $request->brand;
        $gear->harga_estimasi = $request->harga_estimasi;
        $gear->rating = $request->input('rating', $gear->rating);
        $gear->review_singkat = $request->review_singkat;
        $gear->kelebihan = $request->kelebihan;
        $gear->kekurangan = $request->kekurangan;
        $gear->link_tiktok = $request->link_tiktok;
        $gear->link_shopee = $request->link_shopee;
        $gear->link_tokopedia = $request->link_tokopedia;
        $gear->badge = $request->badge;
        $gear->save();

        return redirect()->route('admin-gear.index')->with('success', 'Data produk & link affiliate berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $gear = GearItem::findOrFail($id);
        $gear->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
