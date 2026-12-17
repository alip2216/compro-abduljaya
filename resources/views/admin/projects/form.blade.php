@extends('layouts.admin')

@php
    $isEdit = $project->exists;
@endphp

@section('title', $isEdit ? 'Edit Proyek' : 'Tambah Proyek')
@section('page_title', $isEdit ? 'Edit Proyek Portofolio' : 'Tambah Proyek Portofolio')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-admin-outline">&larr; Kembali ke Daftar Proyek</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h1 class="h6 fw-bold mb-0">{{ $isEdit ? 'Perbarui Proyek' : 'Formulir Proyek Baru' }}</h1>
        </div>

        <div class="card-body p-3 p-md-4">
            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label for="title" class="form-label">Judul Proyek <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $project->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="slug" class="form-label">Slug URL (opsional, otomatis jika kosong)</label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug', $project->slug) }}"
                            class="form-control @error('slug') is-invalid @enderror"
                            maxlength="170"
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="service_id" class="form-label">Kategori Layanan</label>
                        <select id="service_id" name="service_id" class="form-select @error('service_id') is-invalid @enderror">
                            <option value="">-- Pilih Layanan (Opsional) --</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id', $project->service_id) === (string) $service->id)>
                                    {{ $service->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="location" class="form-label">Lokasi Pekerjaan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ old('location', $project->location) }}"
                            class="form-control @error('location') is-invalid @enderror"
                            placeholder="Kelapa Gading Barat, Jakarta Utara"
                            maxlength="120"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="client_name" class="form-label">Nama Klien (opsional)</label>
                        <input
                            type="text"
                            id="client_name"
                            name="client_name"
                            value="{{ old('client_name', $project->client_name) }}"
                            class="form-control @error('client_name') is-invalid @enderror"
                            maxlength="120"
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="completed_at" class="form-label">Tanggal Selesai</label>
                        <input
                            type="date"
                            id="completed_at"
                            name="completed_at"
                            value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}"
                            class="form-control @error('completed_at') is-invalid @enderror"
                        >
                    </div>

                    <div class="col-12 col-md-8 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                id="is_published"
                                name="is_published"
                                value="1"
                                class="form-check-input"
                                @checked(old('is_published', $project->is_published ?? true))
                            >
                            <label for="is_published" class="form-check-label small fw-semibold">
                                Tayangkan Proyek di Halaman Publik
                            </label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            class="form-control @error('description') is-invalid @enderror"
                            required
                        >{{ old('description', $project->description) }}</textarea>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="cover_image" class="form-label">
                            Foto Sampul (JPG/PNG/WebP, maks 2MB)
                            @if (! $isEdit)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input
                            type="file"
                            id="cover_image"
                            name="cover_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('cover_image') is-invalid @enderror"
                            @if (! $isEdit) required @endif
                        >
                        @if ($isEdit && $project->cover_image)
                            <div class="mt-2">
                                <img
                                    src="{{ asset('storage/' . $project->cover_image) }}"
                                    alt="{{ $project->cover_alt }}"
                                    width="160"
                                    height="105"
                                    class="rounded border object-fit-cover"
                                >
                            </div>
                        @endif
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="cover_alt" class="form-label">Alt Text Foto Sampul <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="cover_alt"
                            name="cover_alt"
                            value="{{ old('cover_alt', $project->cover_alt) }}"
                            class="form-control @error('cover_alt') is-invalid @enderror"
                            placeholder="Contoh: Pengeboran sumur jet pump di Kelapa Gading"
                            maxlength="180"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="meta_title" class="form-label">Meta Title SEO (opsional)</label>
                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            value="{{ old('meta_title', $project->meta_title) }}"
                            class="form-control @error('meta_title') is-invalid @enderror"
                            maxlength="160"
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="meta_description" class="form-label">Meta Description SEO (opsional)</label>
                        <input
                            type="text"
                            id="meta_description"
                            name="meta_description"
                            value="{{ old('meta_description', $project->meta_description) }}"
                            class="form-control @error('meta_description') is-invalid @enderror"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-12 border-top pt-3 mt-2">
                        <label for="gallery_images" class="form-label">Tambah Foto Galeri (bisa pilih banyak foto, maks 2MB/foto)</label>
                        <input
                            type="file"
                            id="gallery_images"
                            name="gallery_images[]"
                            multiple
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('gallery_images') is-invalid @enderror @error('gallery_images.*') is-invalid @enderror"
                        >
                        <div class="form-text">
                            Semua foto akan divalidasi dan dikonversi otomatis ke format WebP. Anda juga dapat mengisi alt text opsional untuk 3 foto pertama di bawah ini (sisanya mengikuti judul proyek).
                        </div>
                        <div class="row g-2 mt-2">
                            @for ($i = 0; $i < 3; $i++)
                                <div class="col-12 col-md-4">
                                    <input
                                        type="text"
                                        name="gallery_alts[{{ $i }}]"
                                        value="{{ old('gallery_alts.' . $i) }}"
                                        class="form-control form-control-sm"
                                        placeholder="Alt text foto baru #{{ $i + 1 }} (opsional)"
                                        maxlength="180"
                                    >
                                </div>
                            @endfor
                        </div>
                    </div>

                    @if ($isEdit && $project->images->isNotEmpty())
                        <div class="col-12 border-top pt-3 mt-2">
                            <h2 class="h6 fw-bold mb-3">Galeri Foto Saat Ini ({{ $project->images->count() }})</h2>
                            <div class="row g-3">
                                @foreach ($project->images as $img)
                                    <div class="col-12 col-md-6 col-xl-4">
                                        <div class="border rounded p-2 h-100 bg-light bg-opacity-50">
                                            <img
                                                src="{{ asset('storage/' . $img->image_path) }}"
                                                alt="{{ $img->alt_text }}"
                                                class="rounded w-100 object-fit-cover mb-2 border"
                                                height="140"
                                            >
                                            <div class="mb-2">
                                                <label class="form-label small mb-1">Alt Text</label>
                                                <input
                                                    type="text"
                                                    name="existing_images[{{ $img->id }}][alt_text]"
                                                    value="{{ old('existing_images.' . $img->id . '.alt_text', $img->alt_text) }}"
                                                    class="form-control form-control-sm"
                                                    maxlength="180"
                                                    required
                                                >
                                            </div>
                                            <div class="d-flex align-items-end justify-content-between gap-2">
                                                <div>
                                                    <label class="form-label small mb-1">Urutan</label>
                                                    <input
                                                        type="number"
                                                        name="existing_images[{{ $img->id }}][sort_order]"
                                                        value="{{ old('existing_images.' . $img->id . '.sort_order', $img->sort_order) }}"
                                                        class="form-control form-control-sm"
                                                        style="width: 90px;"
                                                        min="0"
                                                        max="65535"
                                                    >
                                                </div>
                                                <button
                                                    type="submit"
                                                    form="delete-gallery-image-{{ $img->id }}"
                                                    class="btn btn-sm btn-outline-danger"
                                                >
                                                    Hapus Foto
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        {{ $isEdit ? 'Simpan Perubahan Proyek' : 'Simpan Proyek' }}
                    </button>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-admin-outline">Batal</a>
                </div>
            </form>

            @if ($isEdit && $project->images->isNotEmpty())
                @foreach ($project->images as $img)
                    <form
                        id="delete-gallery-image-{{ $img->id }}"
                        method="POST"
                        action="{{ route('admin.projects.images.destroy', [$project, $img]) }}"
                        class="d-none"
                        onsubmit="return confirm('Hapus foto galeri ini?');"
                    >
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
