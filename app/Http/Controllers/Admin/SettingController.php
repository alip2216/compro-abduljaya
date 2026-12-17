<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;
use App\Services\SecureImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Daftar key pengaturan teks yang diizinkan disimpan via dashboard admin.
     *
     * @var list<string>
     */
    private const ALLOWED_KEYS = [
        'site_name',
        'tagline',
        'whatsapp_number',
        'phone_e164',
        'email',
        'address',
        'service_area',
        'operating_hours',
        'meta_title',
        'meta_description',
        'google_maps_url',
        'google_maps_embed_url',
    ];

    public function edit(): View
    {
        $map = Setting::allMap();

        $settings = [
            'site_name' => $map['site_name'] ?? 'ABDUL JAYA Service Kelapa Gading',
            'tagline' => $map['tagline'] ?? ($map['site_tagline'] ?? ''),
            'whatsapp_number' => $map['whatsapp_number'] ?? '6281200000000',
            'phone_e164' => $map['phone_e164'] ?? ('+'.($map['whatsapp_number'] ?? '6281200000000')),
            'email' => $map['email'] ?? ($map['email_contact'] ?? ''),
            'address' => $map['address'] ?? '',
            'service_area' => $map['service_area'] ?? ($map['business_area'] ?? ''),
            'operating_hours' => $map['operating_hours'] ?? '',
            'meta_title' => $map['meta_title'] ?? '',
            'meta_description' => $map['meta_description'] ?? '',
            'google_maps_url' => $map['google_maps_url'] ?? '',
            'google_maps_embed_url' => $map['google_maps_embed_url'] ?? '',
            'og_image' => $map['og_image'] ?? null,
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(UpdateSettingRequest $request, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();

        foreach (self::ALLOWED_KEYS as $key) {
            $value = array_key_exists($key, $validated) && $validated[$key] !== null
                ? trim((string) $validated[$key])
                : null;

            Setting::setValue($key, $value === '' ? null : $value);
        }

        $oldOgImage = Setting::getValue('og_image');

        if ($request->hasFile('og_image')) {
            $newOgImage = $imageService->store($request->file('og_image'), 'settings', 1200);
            Setting::setValue('og_image', $newOgImage);
            $imageService->delete($oldOgImage);
        } elseif ($request->boolean('remove_og_image')) {
            Setting::setValue('og_image', null);
            $imageService->delete($oldOgImage);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
