<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && (bool) $this->user()->is_admin === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:200'],
            'whatsapp_number' => ['required', 'string', 'regex:/^628[0-9]{7,13}$/'],
            'phone_e164' => ['required', 'string', 'regex:/^\+62[0-9]{8,14}$/'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'address' => ['required', 'string', 'max:300'],
            'service_area' => ['required', 'string', 'max:200'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'google_maps_url' => ['nullable', 'url:http,https', 'max:500'],
            'google_maps_embed_url' => [
                'nullable',
                'url:http,https',
                'max:1000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }

                    $parts = parse_url((string) $value);
                    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
                    $host = strtolower((string) ($parts['host'] ?? ''));
                    $path = (string) ($parts['path'] ?? '');

                    $isOfficialEmbed = $scheme === 'https' && (
                        ($host === 'www.google.com' && str_starts_with($path, '/maps/embed'))
                        || ($host === 'maps.google.com' && str_starts_with($path, '/maps'))
                    );

                    if (! $isOfficialEmbed) {
                        $fail('URL embed Google Maps harus menggunakan HTTPS resmi Google Maps (www.google.com/maps/embed atau maps.google.com/maps).');
                    }
                },
            ],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
            'remove_og_image' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'whatsapp_number.regex' => 'Nomor WhatsApp harus diawali 628 dan hanya berisi angka (contoh: 6281234567890).',
            'phone_e164.regex' => 'Nomor telepon harus format E.164 Indonesia (+62..., contoh: +6281234567890).',
            'og_image.image' => 'OG Image harus berupa gambar yang valid.',
            'og_image.mimes' => 'Format OG Image harus JPG, JPEG, PNG, atau WebP.',
            'og_image.max' => 'Ukuran OG Image maksimal 2 MB.',
        ];
    }
}
