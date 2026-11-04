<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function general()
    {
        $settings = Setting::getMultiple([
            'logo_path',
            'company_name',
            'company_tagline',
            'company_description',
            'address',
            'phone',
            'whatsapp',
            'instagram',
            'operating_hours',
        ]);

        return view('admin.settings.general', compact('settings'));
    }

    public function generalUpdate(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'company_name' => 'nullable|string|max:255',
            'company_tagline' => 'nullable|string|max:255',
            'company_description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:30',
            'instagram' => 'nullable|string|max:255',
            'operating_hours' => 'nullable|string|max:255',
        ]);

        Setting::set('company_name', $request->input('company_name'));
        Setting::set('company_tagline', $request->input('company_tagline'));
        Setting::set('company_description', $request->input('company_description'));
        Setting::set('address', $request->input('address'));
        Setting::set('phone', $request->input('phone'));
        Setting::set('whatsapp', $request->input('whatsapp'));
        Setting::set('instagram', $request->input('instagram'));
        Setting::set('operating_hours', $request->input('operating_hours'));

        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('logo_path');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            Setting::set('logo_path', $logoPath);
        }

        return redirect()->route('admin.settings.general')
            ->with('success', 'Pengaturan umum berhasil disimpan.');
    }

    public function index()
    {
        $settings = Setting::latest()->paginate(15);
        return view('admin.settings.index', compact('settings'));
    }

    public function create()
    {
        return view('admin.settings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255|unique:settings,key',
            'value' => 'nullable|string',
            'type' => 'nullable|string|max:50',
        ]);

        Setting::set($validated['key'], $validated['value']);

        if (!empty($validated['type'])) {
            Setting::where('key', $validated['key'])->update(['type' => $validated['type']]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting created successfully.');
    }

    public function edit(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {
        $validated = $request->validate([
            'key' => 'required|string|max:255|unique:settings,key,' . $setting->id,
            'value' => 'nullable|string',
            'type' => 'nullable|string|max:50',
        ]);

        Cache::forget("setting_{$setting->key}");

        $setting->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting updated successfully.');
    }

    public function destroy(Setting $setting)
    {
        Cache::forget("setting_{$setting->key}");
        $setting->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Setting deleted successfully.');
    }
}
