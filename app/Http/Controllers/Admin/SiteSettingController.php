<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Daftar key setting yang dikelola lewat satu form pengaturan.
     */
    private array $keys = [
        'company_name',
        'company_tagline',
        'hero_image',
        'hero_badge',
        'hero_title_line1',
        'hero_title_line2',
        'hero_subtitle',
        'business_field',
        'about_paragraph_1',
        'about_paragraph_2',
        'vision_text',
        'mission_text',
        'stat_projects',
        'stat_clients',
        'stat_years',
        'stat_satisfaction',
        'contact_address',
        'contact_email',
        'contact_phone',
        'contact_website',
        'social_facebook',
        'social_twitter',
        'social_linkedin',
        'social_instagram',
    ];

    public function edit(): View
    {
        $settings = SiteSetting::allSettings();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(
            collect($this->keys)->mapWithKeys(fn ($key) => [$key => ['nullable', 'string', 'max:5000']])->all()
            + ['hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048']]
        );

        if ($request->hasFile('hero_image_file')) {
            $oldImage = SiteSetting::allSettings()['hero_image'] ?? null;

            if ($oldImage && !Str::startsWith($oldImage, ['http://', 'https://']) && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            $data['hero_image'] = $request->file('hero_image_file')->store('hero', 'public');
        }

        unset($data['hero_image_file']);

        SiteSetting::setMany($data);

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan konten berhasil disimpan.');
    }
}