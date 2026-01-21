<?php

namespace App\Http\Controllers\GenerateImage;

use App\Http\Controllers\Controller;
use App\Models\GenerateImage\Billboard;
use App\Models\GenerateImage\Setting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function showForm()
    {
        $mapsKey = Setting::getValue('maps_api_key');
        return view('generate-image.public.form', compact('mapsKey'));
    }

    public function storeForm(Request $request)
    {
        $data = $request->validate([
            'vendor_name'      => 'nullable|string',
            'vendor_whatsapp'  => 'nullable|string',
            'media_type'       => 'nullable|string',
            'title'            => 'nullable|string',
            'width_m'          => 'nullable|numeric',
            'height_m'         => 'nullable|numeric',
            'faces'            => 'nullable|integer',
            'orientation'      => 'nullable|string',
            'address'          => 'nullable|string',
            'city'             => 'nullable|string',
            'province'         => 'nullable|string',
            'view_desc'        => 'nullable|string',
            'latitude'         => 'nullable|string',
            'longitude'        => 'nullable|string',
            'maps_link'        => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        $data['source_type'] = 'form';

        Billboard::create($data);

        return redirect()->route('generate-image.form.public')->with('success', 'Data berhasil dikirim!');
    }

    public function parseMapsLink(Request $request)
    {
        $request->validate(['url' => 'required|url']);
        $url = $request->input('url');

        try {
            if (strpos($url, 'goo.gl') !== false || strpos($url, 'g.co') !== false || strpos($url, 'bit.ly') !== false) {
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_HEADER, true);
                curl_setopt($ch, CURLOPT_NOBODY, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                curl_exec($ch);
                $url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
                curl_close($ch);
            }

            $lat = null;
            $lng = null;

            if (preg_match('/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }
            elseif (preg_match('/[?&]q=(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }
            elseif (preg_match('/\/search\/(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }
            elseif (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $url, $matches)) {
                $lat = $matches[1];
                $lng = $matches[2];
            }

            if ($lat && $lng) {
                return response()->json([
                    'ok' => true,
                    'data' => [
                        'latitude'  => $lat,
                        'longitude' => $lng,
                        'resolved_url' => $url
                    ]
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => 'Tidak dapat menemukan koordinat dari link tersebut.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Error parsing URL: ' . $e->getMessage()
            ], 500);
        }
    }
}
