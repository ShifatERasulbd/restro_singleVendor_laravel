<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('Backend.Settings.index', compact('setting'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'preloader_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'backend_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'theme_color' => 'required|string',
            'button_color' => 'required|string',
            'text_color' => 'required|string',
            'currency' => 'required|string|max:10',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'admin_email' => 'nullable|email',
            'admin_phone' => 'nullable|string|max:20',
            'delivery_fee' => 'nullable|numeric|min:0|max:999999.99',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'address' => 'nullable|string|max:500',
        ]);

        $setting = Setting::first();
        if (!$setting) {
            $setting = new Setting();
        }

        // Handle logo uploads
        $logos = ['header_logo', 'footer_logo', 'preloader_logo', 'backend_logo'];
        foreach ($logos as $logo) {
            if ($request->hasFile($logo)) {
                // Delete old logo if exists
                if ($setting->$logo && file_exists(public_path($setting->$logo))) {
                    unlink(public_path($setting->$logo));
                }

                // Store new logo
                $fileName = time() . '_' . $logo . '.' . $request->file($logo)->getClientOriginalExtension();
                $request->file($logo)->move(public_path('FrontendSettings'), $fileName);
                $setting->$logo = 'FrontendSettings/' . $fileName;
            }
        }

        // Update other settings
        $setting->theme_color = $request->theme_color;
        $setting->button_color = $request->button_color;
        $setting->text_color = $request->text_color;
        $setting->currency = $request->currency;
        $setting->email = $request->email;
        $setting->phone = $request->phone;
        $setting->admin_email = $request->admin_email;
        $setting->admin_phone = $request->admin_phone;
        $setting->delivery_fee = $request->delivery_fee ?? 0;
        $setting->tax_rate = $request->tax_rate ?? 0;
        $setting->facebook = $request->facebook;
        $setting->twitter = $request->twitter;
        $setting->instagram = $request->instagram;
        $setting->linkedin = $request->linkedin;
        $setting->address = $request->address;

        $setting->save();

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }
}
