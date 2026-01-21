<?php

namespace App\Http\Controllers\GenerateImage;

use App\Http\Controllers\Controller;
use App\Models\GenerateImage\Billboard;
use App\Models\GenerateImage\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $fromForm = Billboard::where('source_type', 'form')->latest()->get();
        $fromAI   = Billboard::where('source_type', 'ai')->latest()->get();

        return view('generate-image.admin.dashboard', compact('fromForm', 'fromAI'));
    }

    public function showExtractPage()
    {
        $mapsKey = Setting::getValue('maps_api_key');
        return view('generate-image.admin.extract', compact('mapsKey'));
    }

    /**
     * Endpoint AJAX untuk ekstrak gambar via OpenAI (ChatGPT).
     */
    public function extractImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);

        $file     = $request->file('image');
        
        // Simpan gambar ke storage public (disk 'public')
        $filename = 'vendor_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path     = $file->storeAs('vendor-images', $filename, 'public');
        $imageUrl = Storage::url($path); // Output: /storage/vendor-images/filename

        $contents = base64_encode(file_get_contents($file->getRealPath()));
        $mime     = $file->getMimeType();

        $openaiKey = Setting::getValue('openai_api_key');
        if (!$openaiKey) {
            return response()->json([
                'ok'      => false,
                'message' => 'OpenAI API key belum diisi di Pengaturan API.',
            ], 422);
        }

        // Body request ke OpenAI
        $body = [
            'model'  => 'gpt-4o-mini',
            'messages' => [
                [
                    'role'    => 'system',
                    'content' =>
                        'Kamu adalah asisten yang mengekstrak informasi titik billboard/baliho dari gambar poster vendor ATAU screenshot Google Maps/Street View. ' .
                        'Balas HANYA dalam format JSON valid (tanpa teks lain) dengan field: ' .
                        'media_type, title, width_m, height_m, faces, orientation, ' .
                        'address, city, province, view_desc, latitude, longitude, maps_link. ' .
                        'Jika suatu data tidak ada di gambar, isi dengan string kosong atau 0. ' .
                        'Pastikan output adalah JSON OBJECT valid saja.',
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' =>
                                'Dari gambar ini, ekstrak informasi titik billboard/baliho. ' .
                                'KHUSUS Jika gambar adalah SCREENSHOT GOOGLE STREET VIEW: ' .
                                '1. Ambil ALAMAT LENGKAP (Jalan, Kota, Provinsi) dari kotak overlay di pojok kiri atas sebagai address, city, dan province. ' .
                                '2. Field Title diisi dengan "Lokasi: [Nama Jalan]" jika tidak ada judul spesifik. ' .
                                '3. Jika ada koordinat terlihat di gambar (misal di search bar), ambil sebagai latitude, longitude. ' .
                                'Lakukan hal yang sama untuk foto poster vendor biasa: cari ukuran (width_m, height_m), view, dll.',
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => [
                                'url' => 'data:' . $mime . ';base64,' . $contents,
                            ],
                        ],
                    ],
                ],
            ],
            // Paksa model mengembalikan JSON object
            'response_format' => [
                'type' => 'json_object',
            ],
            'temperature' => 0.1,
        ];

        try {
            $response = Http::withToken($openaiKey)
                ->post('https://api.openai.com/v1/chat/completions', $body);

            if (!$response->ok()) {
                return response()->json([
                    'ok'      => false,
                    'message' => 'OpenAI error: ' . $response->body(),
                ], 500);
            }

            $json = $response->json();
            $content = $json['choices'][0]['message']['content'] ?? '';

            if (is_array($content)) {
                $content = collect($content)->pluck('text')->implode("\n");
            }

            $content = trim($content);

            if (str_starts_with($content, '```')) {
                $content = preg_replace('/^```json\s*/i', '', $content);
                $content = preg_replace('/^```\s*/', '', $content);
                $content = preg_replace('/```$/', '', $content);
                $content = trim($content);
            }

            if (!str_starts_with($content, '{')) {
                $first = strpos($content, '{');
                $last  = strrpos($content, '}');
                if ($first !== false && $last !== false && $last > $first) {
                    $content = substr($content, $first, $last - $first + 1);
                    $content = trim($content);
                }
            }

            $parsed = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($parsed)) {
                return response()->json([
                    'ok'      => false,
                    'message' => 'Respon AI bukan JSON. Cek prompt / response.',
                    'raw'     => $content,
                ], 500);
            }

            $parsed['vendor_image'] = $imageUrl;

            return response()->json([
                'ok'   => true,
                'data' => $parsed,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => 'Gagal memanggil OpenAI: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeAIData(Request $request)
    {
        $data = $request->validate([
            'media_type'  => 'nullable|string',
            'title'       => 'nullable|string',
            'width_m'     => 'nullable|numeric',
            'height_m'    => 'nullable|numeric',
            'faces'       => 'nullable|integer',
            'orientation' => 'nullable|string',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string',
            'province'    => 'nullable|string',
            'view_desc'   => 'nullable|string',
            'latitude'    => 'nullable|string',
            'longitude'   => 'nullable|string',
            'maps_link'   => 'nullable|string',
            'notes'       => 'nullable|string',
            'vendor_image'=> 'nullable|string',
        ]);

        $data['source_type'] = 'ai';
        $data['vendor_name'] = 'AI-EXTRACT';

        $billboard = Billboard::create($data);

        return redirect()
            ->route('generate-image.admin.dashboard')
            ->with('success', 'Data AI disimpan (ID: ' . $billboard->id . ')');
    }

       public function showBillboard($id)
    {
        $billboard = Billboard::findOrFail($id);
        $mapsKey   = Setting::getValue('maps_api_key');

        return view('generate-image.admin.billboard-show', compact('billboard', 'mapsKey'));
    }

    public function updateArrow(Request $request, Billboard $billboard)
    {
        $data = $request->validate([
            'arrow_angle' => ['nullable', 'numeric'], 
            'arrows'      => ['nullable', 'array'],
            'arrows.*.start.x' => ['required', 'numeric'],
            'arrows.*.start.y' => ['required', 'numeric'],
            'arrows.*.end.x'   => ['required', 'numeric'],
            'arrows.*.end.y'   => ['required', 'numeric'],
            'arrows.*.angle'   => ['required', 'numeric'],
            'map_latitude'     => ['nullable', 'string'],
            'map_longitude'    => ['nullable', 'string'],
            'map_zoom'         => ['nullable', 'numeric'],
        ]);

        // If arrows present, use them. If only arrow_angle present (legacy), maybe convert? 
        // For now, just save what's sent.
        unset($data['arrow_angle']); // Fix: Column missing in DB, prevent SQL error behavior
        $billboard->update($data);

        return back()->with('success', 'Arah jalan menuju titik berhasil diperbarui.');
    }

    public function updateStreetView(Request $request, Billboard $billboard)
    {
        $data = $request->validate([
            'sv_heading' => ['required', 'numeric'],
            'sv_pitch'   => ['required', 'numeric'],
            'sv_zoom'    => ['required', 'numeric'],
        ]);

        // Reset validation box because view changed
        $data['validation_box'] = null;

        $billboard->update($data);

        return back()->with('success', 'Street View berhasil diperbarui.');
    }

    public function updateCoordinates(Request $request, Billboard $billboard)
    {
        $data = $request->validate([
            'latitude'  => ['required', 'string'],
            'longitude' => ['required', 'string'],
        ]);

        $billboard->update($data);

        return redirect()->route('generate-image.admin.dashboard')->with('success', 'Billboard berhasil diupdate');
    }

    /**
     * Menampilkan file gambar Street View yang sudah disimpan di storage.
     * Dipakai untuk:
     *  - Preview di Blade (img src)
     *  - html2canvas saat Download Poster
     */
    public function streetViewImage(Billboard $billboard)
    {
        if (
            !$billboard->streetview_image ||
            !Storage::disk('public')->exists($billboard->streetview_image)
        ) {
            abort(404);
        }

        return Storage::disk('public')->response($billboard->streetview_image);
    }

    /**
     * Memanggil Google Street View Static API, menyimpan file di storage/public/streetview,
     * dan meng-update field streetview_image di tabel billboards.
     *
     * Endpoint ini dipanggil via AJAX sebelum proses Download Poster.
     */
    public function captureStreetView(Request $request, Billboard $billboard)
    {
        // 1) Ambil Maps API key dari Settings
        $mapsKey = Setting::getValue('maps_api_key');

        if (!$mapsKey) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Google Maps API key belum diisi di Settings.',
                ], 422);
            }
            return back()->withErrors('Google Maps API key belum diisi di Settings.');
        }

        // 2) Pastikan koordinat ada
        if (!$billboard->latitude || !$billboard->longitude) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Koordinat belum lengkap. Isi Latitude & Longitude terlebih dahulu.',
                ], 422);
            }
            return back()->withErrors('Koordinat belum lengkap. Isi Latitude & Longitude terlebih dahulu.');
        }

        $lat = $billboard->latitude;
        $lng = $billboard->longitude;

        // 3) Ambil heading / pitch / zoom (kalau sudah pernah disimpan), default 0/0/1
        $heading = $billboard->sv_heading ?? 0;
        $pitch   = $billboard->sv_pitch   ?? 0;
        $zoom    = $billboard->sv_zoom    ?? 1;

        // 4) Build URL Street View Static API
        $size = '800x600';
        $url  = 'https://maps.googleapis.com/maps/api/streetview?' . http_build_query([
            'size'    => $size,
            'location'=> $lat . ',' . $lng,
            'heading' => $heading,
            'pitch'   => $pitch,
            'fov'     => min(120, max(10, 180 / pow(2, $zoom))), // Convert Zoom to FOV
            'key'     => $mapsKey,
        ]);

        // 5) Panggil Google
        $response = Http::get($url);
        if (!$response->ok()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memanggil Street View Static API.',
                ], 500);
            }
            return back()->withErrors('Gagal memanggil Street View Static API.');
        }

        $binary = $response->body();
        if (empty($binary)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Respons Street View kosong.',
                ], 500);
            }
            return back()->withErrors('Respons Street View kosong.');
        }

        // 6) Simpan ke storage/public/streetview/...
        $dir  = 'streetview';
        $name = 'sv_' . $billboard->id . '_' . time() . '.jpg';
        $path = $dir . '/' . $name;

        Storage::disk('public')->put($path, $binary);

        $billboard->streetview_image = $path;
        $billboard->save();

        $imageUrl = route('generate-image.admin.billboard.streetViewImage', $billboard->id);

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'image_url' => $imageUrl,
            ]);
        }

        return back()->with('success', 'Gambar Street View berhasil dibuat.');
    }



    public function destroy($id)
    {
        if (!in_array(auth()->user()->role, ['superadmin', 'pimpinan', 'super_gen_image', 'admin'])) {
            return back()->withErrors('Anda tidak memiliki akses untuk menghapus data.');
        }

        $billboard = Billboard::findOrFail($id);

        if ($billboard->streetview_image && Storage::disk('public')->exists($billboard->streetview_image)) {
            Storage::disk('public')->delete($billboard->streetview_image);
        }

        $billboard->delete();

        return redirect()->route('generate-image.admin.dashboard')->with('success', 'Billboard berhasil dihapus');
    }

    // === EDIT & UPDATE DATA ===
    public function edit($id)
    {
        $billboard = Billboard::findOrFail($id);
        $mapsKey   = Setting::getValue('maps_api_key');
        return view('generate-image.admin.billboard-edit', compact('billboard', 'mapsKey'));
    }

    public function update(Request $request, $id)
    {
        $billboard = Billboard::findOrFail($id);
        
        $data = $request->validate([
            'media_type'  => 'nullable|string',
            'title'       => 'nullable|string',
            'width_m'     => 'nullable|numeric',
            'height_m'    => 'nullable|numeric',
            'faces'       => 'nullable|integer',
            'orientation' => 'nullable|string',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string',
            'province'    => 'nullable|string',
            'view_desc'   => 'nullable|string',
            'latitude'    => 'nullable|string',
            'longitude'   => 'nullable|string',
            'vendor_name' => 'nullable|string',
            'vendor_whatsapp' => 'nullable|string',
            'maps_link'   => 'nullable|string',
            'notes'       => 'nullable|string',
        ]);

        $billboard->update($data);

        return redirect()->route('generate-image.admin.dashboard')->with('success', 'Data Titik #'.$billboard->id.' berhasil diperbarui.');
    }

    public function uploadVendorImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|max:5120', // Max 5MB
        ]);

        $billboard = Billboard::findOrFail($id);
        $file = $request->file('image');

        $filename = 'vendor_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('vendor-images', $filename, 'public');
        
        // Save relative path to DB, NOT the URL
        $billboard->update(['vendor_image' => $path]);

        // Return the route URL that serves this image
        $imageUrl = route('generate-image.admin.billboard.vendorImage', $billboard->id);

        return response()->json([
            'success' => true,
            'image_url' => $imageUrl,
            'message' => 'Gambar vendor berhasil diunggah.'
        ]);
    }

    public function vendorImage(Billboard $billboard)
    {
        $path = $billboard->vendor_image;
        if (!$path) abort(404);

        // Normalize path: Remove /storage/ or storage/ prefix if present (Legacy Data)
        // DB might have: /storage/vendor-images/xyz.jpg
        // Storage Disk (public) expects: vendor-images/xyz.jpg
        $prefix = '/storage/';
        if (str_starts_with($path, $prefix)) {
            $path = substr($path, strlen($prefix));
        }
        $prefix2 = 'storage/';
        if (str_starts_with($path, $prefix2)) {
            $path = substr($path, strlen($prefix2));
        }

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->response($path);
    }

    /**
     * Detect object (Billboard) in Street View using OpenAI Vision.
     */
    public function detectObject(Request $request, Billboard $billboard)
    {
        $request->validate([
            'sv_zoom' => 'required|numeric',
            'sv_heading' => 'required|numeric',
            'sv_pitch' => 'required|numeric',
        ]);

        $mapsKey = Setting::getValue('maps_api_key');
        $openaiKey = Setting::getValue('openai_api_key');

        if (!$mapsKey || !$openaiKey) {
            return response()->json(['success' => false, 'message' => 'API Keys missing.'], 500);
        }

        $zoom = (float) $request->input('sv_zoom');
        $fov = min(120, max(10, 180 / pow(2, $zoom)));

        $url = 'https://maps.googleapis.com/maps/api/streetview?' . http_build_query([
            'size' => '800x600',
            'location' => $billboard->latitude . ',' . $billboard->longitude,
            'heading' => $request->input('sv_heading'),
            'pitch' => $request->input('sv_pitch'),
            'fov' => $fov,
            'key' => $mapsKey,
        ]);

        try {
            $imageContent = Http::get($url)->body();
            if (!$imageContent) throw new \Exception("Empty image from Maps API");
            $base64Image = base64_encode($imageContent);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to fetch Street View: ' . $e->getMessage()], 500);
        }

        try {
            $response = Http::withToken($openaiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o', 
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => 'You are a computer vision assistant. Locate the most prominent advertising billboard in the image. Return a JSON object with: "found" (boolean), and "box" object containing "top", "left", "width", "height" (all in percentages 0-100). If no billboard is clearly visible, set found=false.'
                    ],
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => 'Locate the billboard.'],
                            ['type' => 'image_url', 'image_url' => ['url' => 'data:image/jpeg;base64,' . $base64Image]]
                        ]
                    ]
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.0
            ]);

            if (!$response->successful()) {
                throw new \Exception("OpenAI Validation Error: " . $response->body());
            }

            $result = $response->json();
            $content = json_decode($result['choices'][0]['message']['content'] ?? '{}', true);

            return response()->json([
                'success' => true,
                'data' => $content
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateValidationBox(Request $request, Billboard $billboard)
    {
        $data = $request->validate([
            'validation_box' => 'nullable|array',
            'validation_box.top' => 'required_with:validation_box|numeric',
            'validation_box.left' => 'required_with:validation_box|numeric',
            'validation_box.width' => 'required_with:validation_box|numeric',
            'validation_box.height' => 'required_with:validation_box|numeric',
        ]);

        $billboard->update($data);

        return response()->json(['success' => true]);
    }

}
