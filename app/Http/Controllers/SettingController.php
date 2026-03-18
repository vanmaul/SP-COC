<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $allSettings = Setting::orderBy('group')->orderBy('key')->get();
        $settings = [
            'company' => $allSettings->where('group', 'company')->pluck('value', 'key')->toArray(),
            'email' => $allSettings->where('group', 'email')->pluck('value', 'key')->toArray(),
            'notification' => $allSettings->where('group', 'notification')->pluck('value', 'key')->toArray(),
            'system' => $allSettings->where('group', 'system')->pluck('value', 'key')->toArray(),
        ];
        
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        // Clear all settings cache
        \Cache::flush();

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan');
    }

    public function company()
    {
        return view('settings.company');
    }

    public function updateCompany(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email',
            'company_logo' => 'nullable|image|max:2048',
        ]);

        foreach ($validated as $key => $value) {
            if ($key !== 'company_logo') {
                Setting::set($key, $value, 'string');
            }
        }

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('logos', 'public');
            Setting::set('company_logo', $path, 'string');
        }

        return redirect()->back()->with('success', 'Data perusahaan berhasil diperbarui');
    }
}
