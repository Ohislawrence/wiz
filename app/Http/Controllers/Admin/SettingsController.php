<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $heroBackground = Setting::get('hero_background_image');

        return view('admin.settings.index', compact('heroBackground'));
    }

    public function updateHeroBackground(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $current = Setting::get('hero_background_image');

        if ($request->hasFile('hero_background_image')) {
            if ($current) {
                Storage::disk('public')->delete($current);
            }

            $path = $request->file('hero_background_image')->store('hero', 'public');
            Setting::set('hero_background_image', $path);
        } elseif ($request->boolean('remove_hero_background')) {
            if ($current) {
                Storage::disk('public')->delete($current);
            }

            Setting::set('hero_background_image', null);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}
