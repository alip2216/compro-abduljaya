<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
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
        $projectId = $this->route('project')?->id;

        return [
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:170',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('projects', 'slug')->ignore($projectId),
            ],
            'location' => ['required', 'string', 'max:120'],
            'client_name' => ['nullable', 'string', 'max:120'],
            'completed_at' => ['nullable', 'date'],
            'description' => ['required', 'string', 'max:10000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
            'cover_alt' => ['required', 'string', 'max:180'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'gallery_images' => ['nullable', 'array', 'max:12'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=5000,max_height=5000'],
            'gallery_alts' => ['nullable', 'array', 'max:12'],
            'gallery_alts.*' => ['nullable', 'string', 'max:180'],
            'existing_images' => ['nullable', 'array'],
            'existing_images.*.alt_text' => ['required_with:existing_images', 'string', 'max:180'],
            'existing_images.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.regex' => 'Format slug hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'cover_image.image' => 'Foto sampul harus berupa gambar yang valid.',
            'cover_image.mimes' => 'Format foto sampul harus JPG, JPEG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran foto sampul maksimal 2 MB.',
            'gallery_images.*.image' => 'Setiap file galeri harus berupa gambar yang valid.',
            'gallery_images.*.mimes' => 'Format foto galeri harus JPG, JPEG, PNG, atau WebP.',
            'gallery_images.*.max' => 'Ukuran tiap foto galeri maksimal 2 MB.',
        ];
    }
}
