<?php

namespace App\Http\Controllers\GenerateImage;

use App\Http\Controllers\Controller;
use App\Models\GenerateImage\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $openai = Setting::getValue('openai_api_key');
        $maps   = Setting::getValue('maps_api_key');

        return view('generate-image.admin.settings', compact('openai', 'maps'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'openai_api_key' => 'nullable|string',
            'maps_api_key'   => 'nullable|string',
        ]);

        Setting::setValue('openai_api_key', $data['openai_api_key'] ?? '');
        Setting::setValue('maps_api_key', $data['maps_api_key'] ?? '');

        return redirect()->route('generate-image.admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
