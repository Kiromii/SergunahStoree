<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingsController extends Controller
{
    public function index()
    {
        // Load previously saved settings from cache (if any)
        $settings = Cache::get('app_settings', []);
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'admin_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:1000',
        ]);

        // Persist minimal settings to cache for this example
        Cache::put('app_settings', $data, now()->addDays(365));

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan disimpan.');
    }
}
