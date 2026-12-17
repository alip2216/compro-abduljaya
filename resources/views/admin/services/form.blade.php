@extends('layouts.admin')

@php
    $isEdit = $service->exists;
@endphp

@section('title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan')
@section('page_title', $isEdit ? 'Edit Layanan' : 'Tambah Layanan Baru')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-admin-outline">&larr; Kembali ke Daftar Layanan</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h1 class="h6 fw-bold mb-0">{{ $isEdit ? 'Perbarui Layanan' : 'Formulir Layanan Baru' }}</h1>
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
                action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label for="title" class="form-label">Judul Layanan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $service->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
                            maxlength="120"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-5">
                        <label for="slug" class="form-label">Slug URL (opsional, otomatis jika kosong)</label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            value="{{ old('slug', $service->slug) }}"
                            class="form-control @error('slug') is-invalid @enderror"
                            placeholder="servis-mesin-pompa-air"
                            maxlength="140"
                        >
                    </div>

                    <div class="col-12">
                        <label for="short_description" class="form-label">Deskripsi Singkat <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="short_description"
                            name="short_description"
                            value="{{ old('short_description', $service->short_description) }}"
                            class="form-control @error('short_description') is-invalid @enderror"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi Lengkap</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="icon_class" class="form-label">Class Ikon (opsional)</label>
                        <input
                            type="text"
                            id="icon_class"
                            name="icon_class"
                            value="{{ old('icon_class', $service->icon_class) }}"
                            class="form-control @error('icon_class') is-invalid @enderror"
                            placeholder="fas fa-tools"
                            maxlength="80"
                        >
                    </div>

                    <div class="col-6 col-md-4">
                        <label for="sort_order" class="form-label">Urutan Tampil</label>
                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                            class="form-control @error('sort_order') is-invalid @enderror"
                            min="0"
                            max="65535"
                        >
                    </div>

                    <div class="col-6 col-md-4 d-flex align-items-end">
                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                class="form-check-input"
                                @checked(old('is_active', $service->is_active ?? true))
                            >
                            <label for="is_active" class="form-check-label small fw-semibold">Aktifkan Layanan</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label for="image" class="form-label">Gambar Layanan (JPG/PNG/WebP, maks 2MB — otomatis dikonversi ke WebP)</label>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        @if ($isEdit && $service->image_path)
                            <div class="mt-3 d-flex align-items-center gap-3 flex-wrap">
                                <img
                                    src="{{ asset('storage/' . $service->image_path) }}"
                                    alt="{{ $service->title }}"
                                    class="rounded border object-fit-cover"
                                    width="140"
                                    height="96"
                                >
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1">
                                    <label for="remove_image" class="form-check-label small text-danger">Hapus gambar saat ini</label>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' }}
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-admin-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
