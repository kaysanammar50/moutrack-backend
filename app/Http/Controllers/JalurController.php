<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JalurModel;
use App\Models\GunungModel;
use App\Models\NotifikasiModel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JalurController extends Controller
{
    // =======================
    // TAMPILKAN LIST JALUR + SEARCH & FILTER
    // =======================
    public function index(Request $request)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // Cek role staff
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'officer', 'sar'])) {
            abort(403, 'Akses ditolak');
        }

        // Ambil parameter search & filter dari form
        $search = $request->input('search');
        $filterKesulitan = $request->input('tingkat_kesulitan');

        // Query dasar
        $query = JalurModel::with('gunung');

        // 🚩 Filter by assigned mountain if not admin
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $query->where('gunung_id', $user->gunung_id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $jalurs = $query->when($search, function ($query, $search) {
                // cari berdasarkan nama jalur atau nama gunung (grouped to preserve scoped filter)
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_jalur', 'like', "%{$search}%")
                      ->orWhereHas('gunung', function ($mountainQuery) use ($search) {
                          $mountainQuery->where('nama_gunung', 'like', "%{$search}%");
                      });
                });
            })
            ->when($filterKesulitan, function ($query, $filterKesulitan) {
                // filter berdasarkan tingkat kesulitan
                return $query->where('tingkat_kesulitan', $filterKesulitan);
            })
            ->orderBy('nama_jalur', 'asc')
            ->paginate(10);

        return view('jalur.index', compact('jalurs', 'search', 'filterKesulitan'));
    }

    // =======================
    // FORM TAMBAH
    // =======================
    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'admin') {
            if ($user->gunung_id) {
                $gunungs = GunungModel::where('id', $user->gunung_id)->get();
            } else {
                return redirect('/jalur')->with('error', 'Anda harus ditugaskan ke gunung tertentu sebelum menambah jalur.');
            }
        } else {
            $gunungs = GunungModel::all();
        }
        
        return view('jalur.create', compact('gunungs'));
    }

    // =======================
    // SIMPAN DATA BARU
    // =======================

public function store(Request $request)
{
    $request->validate([
        'gunung_id' => 'required',
        'nama_jalur' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'estimasi_waktu' => 'required|string',
        'tingkat_kesulitan' => 'required|string',
        'foto_peta' => 'nullable|mimes:jpg,jpeg,png,pdf,webp,svg|max:51200', // Increased to 50MB for HD images
        'geo_json' => 'nullable|file|max:5120', // Max 5MB for GeoJSON/GPX
    ], [
        'foto_peta.mimes' => 'File harus berformat JPG, JPEG, PNG, atau PDF',
        'foto_peta.max' => 'Ukuran file tidak boleh lebih dari 50MB', // Updated message
        'geo_json.max' => 'File peta tidak boleh lebih dari 5MB',
    ]);

    $pathJson = null;
    if ($request->hasFile('geo_json')) {
        $file = $request->file('geo_json');
        $ext = strtolower($file->getClientOriginalExtension());
        
        if (in_array($ext, ['gpx', 'xml'])) {
            $pathJson = $this->convertGpxToGeoJson($file);
        } elseif ($ext === 'kml') {
            $pathJson = $this->convertKmlToGeoJson($file);
        } else {
            $pathJson = file_get_contents($file->getRealPath());
        }
    }

    $fotoPeta = null;
    if ($request->hasFile('foto_peta')) {
        try {
            $file = $request->file('foto_peta');
            $mimeType = $file->getMimeType();
            
            // Jika file adalah gambar atau PDF, simpan langsung
            if (str_starts_with($mimeType, 'image/') || $mimeType === 'application/pdf') {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Pastikan folder ada
                $directory = public_path('storage/foto_peta');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                
                $fotoPeta = $file->storeAs('foto_peta', $filename, 'public');
            } else {
                // Untuk file lain, simpan langsung
                $fotoPeta = $file->store('foto_peta', 'public');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload file: ' . $e->getMessage());
        }
    }

    $jalur = JalurModel::create([
        'gunung_id' => $request->gunung_id,
        'nama_jalur' => $request->nama_jalur,
        'deskripsi' => $request->deskripsi,
        'estimasi_waktu' => $request->estimasi_waktu,
        'tingkat_kesulitan' => $request->tingkat_kesulitan,
        'foto_peta' => $fotoPeta,
        'path_json' => $pathJson,
    ]);

    NotifikasiModel::create([
        'judul'   => 'Jalur Baru Ditambahkan',
        'isi'     => 'Data Jalur "' . $jalur->nama_jalur . '" berhasil ditambahkan.',
        'dibaca'  => 0,
        'user_id' => Auth::id(),
    ]);

    return redirect('/jalur')->with('success', 'Data jalur berhasil ditambahkan');
}

    // =======================
    // FORM EDIT
    // =======================
    public function edit($id)
    {
        $jalur = JalurModel::findOrFail($id);
        $gunungs = GunungModel::all();
        return view('jalur.edit', compact('jalur', 'gunungs'));
    }

    // =======================
    // UPDATE DATA
    // =======================
    public function update(Request $request, $id)
    {
        $jalur = JalurModel::findOrFail($id);

        $request->validate([
            'gunung_id' => 'required',
            'nama_jalur' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'estimasi_waktu' => 'required|string',
            'tingkat_kesulitan' => 'required|string',
            'foto_peta' => 'nullable|mimes:jpg,jpeg,png,pdf,webp,svg|max:51200', // Increased to 50MB for HD images
            'geo_json' => 'nullable|file|max:5120',
        ], [
            'foto_peta.mimes' => 'File harus berformat JPG, JPEG, PNG, atau PDF',
            'foto_peta.max' => 'Ukuran file tidak boleh lebih dari 50MB', // Updated message
            'geo_json.max' => 'File peta tidak boleh lebih dari 5MB',
        ]);

        $fotoPeta = $jalur->foto_peta;

        if ($request->hasFile('foto_peta')) {
            if ($jalur->foto_peta && Storage::exists('public/' . $jalur->foto_peta)) {
                Storage::delete('public/' . $jalur->foto_peta);
            }
            
            try {
                $file = $request->file('foto_peta');
                $mimeType = $file->getMimeType();
                
                // Jika file adalah gambar atau PDF, simpan langsung
                if (str_starts_with($mimeType, 'image/') || $mimeType === 'application/pdf') {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    
                    // Pastikan folder ada
                    $directory = public_path('storage/foto_peta');
                    if (!file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    
                    $fotoPeta = $file->storeAs('foto_peta', $filename, 'public');
                } else {
                    // Untuk file lain, simpan langsung
                    $fotoPeta = $file->store('foto_peta', 'public');
                }
            } catch (\Exception $e) {
                return back()->withErrors(['foto_peta' => 'Gagal memproses file: ' . $e->getMessage()]);
            }
        }

        $pathJson = $jalur->path_json;
        if ($request->hasFile('geo_json')) {
            $file = $request->file('geo_json');
            $ext = strtolower($file->getClientOriginalExtension());
            
            if (in_array($ext, ['gpx', 'xml'])) {
                $pathJson = $this->convertGpxToGeoJson($file);
            } elseif ($ext === 'kml') {
                $pathJson = $this->convertKmlToGeoJson($file);
            } else {
                $pathJson = file_get_contents($file->getRealPath());
            }
        }

        $jalur->update([
            'gunung_id' => $request->gunung_id,
            'nama_jalur' => $request->nama_jalur,
            'deskripsi' => $request->deskripsi,
            'estimasi_waktu' => $request->estimasi_waktu,
            'tingkat_kesulitan' => $request->tingkat_kesulitan,
            'foto_peta' => $fotoPeta,
            'path_json' => $pathJson,
        ]);

        return redirect('/jalur')->with('success', 'Data jalur berhasil diperbarui');
    }

    // =======================
    // DETAIL
    // =======================
    public function show($id)
    {
        $jalur = JalurModel::with('gunung')->findOrFail($id);
        return view('jalur.show', compact('jalur'));
    }

    // =======================
    // HAPUS DATA
    // =======================
    public function destroy($id)
    {
        $jalur = JalurModel::findOrFail($id);

        if ($jalur->foto_peta && Storage::exists('public/' . $jalur->foto_peta)) {
            Storage::delete('public/' . $jalur->foto_peta);
        }

        $jalur->delete();
        return redirect('/jalur')->with('success', 'Data jalur berhasil dihapus');
    }

    /**
     * Helper to convert GPX to GeoJSON
     */
    private function convertGpxToGeoJson($file)
    {
        try {
            $xml = simplexml_load_file($file->getRealPath());
            if (!$xml) return null;

            $features = [];
            
            // 1. Extract Tracks (<trk>)
            foreach ($xml->trk as $trk) {
                foreach ($trk->trkseg as $seg) {
                    $coordinates = [];
                    foreach ($seg->trkpt as $pt) {
                        $lon = (float) $pt['lon'];
                        $lat = (float) $pt['lat'];
                        $ele = isset($pt->ele) ? (float) $pt->ele : null;
                        
                        $coord = [$lon, $lat];
                        if ($ele !== null) $coord[] = $ele;
                        
                        $coordinates[] = $coord;
                    }

                    if (!empty($coordinates)) {
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => [
                                'name' => (string) $trk->name,
                                'type' => 'track'
                            ],
                            'geometry' => [
                                'type' => 'LineString',
                                'coordinates' => $coordinates
                            ]
                        ];
                    }
                }
            }

            // 2. Extract Routes (<rte>)
            foreach ($xml->rte as $rte) {
                $coordinates = [];
                foreach ($rte->rtept as $pt) {
                    $lon = (float) $pt['lon'];
                    $lat = (float) $pt['lat'];
                    $ele = isset($pt->ele) ? (float) $pt->ele : null;
                    
                    $coord = [$lon, $lat];
                    if ($ele !== null) $coord[] = $ele;
                    
                    $coordinates[] = $coord;
                }

                if (!empty($coordinates)) {
                    $features[] = [
                        'type' => 'Feature',
                        'properties' => [
                            'name' => (string) $rte->name,
                            'type' => 'route'
                        ],
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => $coordinates
                        ]
                    ];
                }
            }

            // 3. Extract Waypoints (<wpt>)
            foreach ($xml->wpt as $wpt) {
                $lon = (float) $wpt['lon'];
                $lat = (float) $wpt['lat'];
                $ele = isset($wpt->ele) ? (float) $wpt->ele : null;
                $name = (string) $wpt->name;
                $desc = (string) $wpt->desc;

                $features[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'name' => $name,
                        'description' => $desc,
                        'type' => 'waypoint'
                    ],
                    'geometry' => [
                        'type' => 'Point',
                        'coordinates' => $ele !== null ? [$lon, $lat, $ele] : [$lon, $lat]
                    ]
                ];
            }

            $geoJson = [
                'type' => 'FeatureCollection',
                'features' => $features
            ];

            return json_encode($geoJson);
        } catch (\Exception $e) {
            \Log::error('GPX to GeoJSON conversion failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Helper to convert KML to GeoJSON
     */
    private function convertKmlToGeoJson($file)
    {
        try {
            $xml = simplexml_load_file($file->getRealPath());
            if (!$xml) return null;

            $features = [];
            $xml->registerXPathNamespace('kml', 'http://www.opengis.net/kml/2.2');
            $placemarks = $xml->xpath('//kml:Placemark') ?: $xml->xpath('//Placemark');

            foreach ($placemarks as $placemark) {
                $name = (string) $placemark->name;
                $desc = (string) $placemark->description;

                // LineString
                $lineStrings = $placemark->xpath('.//kml:LineString/kml:coordinates') ?: $placemark->xpath('.//LineString/coordinates');
                foreach ($lineStrings as $coordStr) {
                    $rawCoords = explode(' ', trim((string) $coordStr));
                    $coordinates = [];
                    foreach ($rawCoords as $raw) {
                        $parts = explode(',', trim($raw));
                        if (count($parts) >= 2) {
                            $lon = (float) $parts[0];
                            $lat = (float) $parts[1];
                            $ele = isset($parts[2]) ? (float) $parts[2] : null;
                            $c = [$lon, $lat];
                            if ($ele !== null) $c[] = $ele;
                            $coordinates[] = $c;
                        }
                    }
                    if (!empty($coordinates)) {
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => ['name' => $name, 'description' => $desc, 'type' => 'track'],
                            'geometry' => ['type' => 'LineString', 'coordinates' => $coordinates]
                        ];
                    }
                }

                // Point
                $points = $placemark->xpath('.//kml:Point/kml:coordinates') ?: $placemark->xpath('.//Point/coordinates');
                foreach ($points as $coordStr) {
                    $parts = explode(',', trim((string) $coordStr));
                    if (count($parts) >= 2) {
                        $lon = (float) $parts[0];
                        $lat = (float) $parts[1];
                        $ele = isset($parts[2]) ? (float) $parts[2] : null;
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => ['name' => $name, 'description' => $desc, 'type' => 'waypoint'],
                            'geometry' => ['type' => 'Point', 'coordinates' => $ele !== null ? [$lon, $lat, $ele] : [$lon, $lat]]
                        ];
                    }
                }
            }

            return json_encode([
                'type' => 'FeatureCollection',
                'features' => $features
            ]);
        } catch (\Exception $e) {
            \Log::error('KML to GeoJSON conversion failed: ' . $e->getMessage());
            return null;
        }
    }
}
