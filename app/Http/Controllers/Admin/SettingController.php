<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings');
    }

    public function update(Request $request)
    {
        $request->validate([
            'clinic_name'     => 'required|string|max:100',
            'clinic_phone'    => 'nullable|string|max:30',
            'clinic_email'    => 'nullable|email|max:100',
            'clinic_address'  => 'nullable|string|max:255',
            'clinic_whatsapp' => 'nullable|string|max:20',
            'clinic_hours'    => 'nullable|string|max:100',
        ]);

        foreach (['clinic_name', 'clinic_phone', 'clinic_email', 'clinic_address', 'clinic_whatsapp', 'clinic_hours'] as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->$key);
            }
        }

        // Handle logo upload
        if ($request->hasFile('clinic_logo')) {
            $request->validate(['clinic_logo' => 'nullable|image|mimes:webp,png,jpg|max:512']);
            $logo = $request->file('clinic_logo');
            $filename = 'logo.' . $logo->extension();
            $logo->move(public_path(), $filename);
            Setting::set('clinic_logo', $filename);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
