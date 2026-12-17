@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('page_title', 'Pengaturan Profil & SEO Situs')

@section('content')
<div class="container-fluid px-0">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h1 class="h6 fw-bold mb-0">Pengaturan Identitas, Kontak, &amp; Peta</h1>
                <p class="text-muted small mb-0">Hanya daftar field resmi yang diizinkan disimpan demi keamanan konfigurasi.</p>
            </div>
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

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="site_name" class="form-label">Nama Situs / Usaha <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="site_name"
                            name="site_name"
                            value="{{ old('site_name', $settings['site_name']) }}"
                            class="form-control @error('site_name') is-invalid @enderror"
                            maxlength="120"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="tagline" class="form-label">Tagline <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="tagline"
                            name="tagline"
                            value="{{ old('tagline', $settings['tagline']) }}"
                            class="form-control @error('tagline') is-invalid @enderror"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="whatsapp_number" class="form-label">Nomor WhatsApp (format 628...) <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="whatsapp_number"
                            name="whatsapp_number"
                            value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                            class="form-control @error('whatsapp_number') is-invalid @enderror"
                            placeholder="6281234567890"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="phone_e164" class="form-label">Nomor Telepon E.164 (+62...) <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="phone_e164"
                            name="phone_e164"
                            value="{{ old('phone_e164', $settings['phone_e164']) }}"
                            class="form-control @error('phone_e164') is-invalid @enderror"
                            placeholder="+6281234567890"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="email" class="form-label">Email Kontak <span class="text-danger">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $settings['email']) }}"
                            class="form-control @error('email') is-invalid @enderror"
                            maxlength="120"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="service_area" class="form-label">Area Layanan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="service_area"
                            name="service_area"
                            value="{{ old('service_area', $settings['service_area']) }}"
                            class="form-control @error('service_area') is-invalid @enderror"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="operating_hours" class="form-label">Jam Operasional <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="operating_hours"
                            name="operating_hours"
                            value="{{ old('operating_hours', $settings['operating_hours']) }}"
                            class="form-control @error('operating_hours') is-invalid @enderror"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            class="form-control @error('address') is-invalid @enderror"
                            maxlength="300"
                            required
                        >{{ old('address', $settings['address']) }}</textarea>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="google_maps_url" class="form-label">URL Google Maps (opsional)</label>
                        <input
                            type="url"
                            id="google_maps_url"
                            name="google_maps_url"
                            value="{{ old('google_maps_url', $settings['google_maps_url']) }}"
                            class="form-control @error('google_maps_url') is-invalid @enderror"
                            placeholder="https://maps.google.com/?q=..."
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="google_maps_embed_url" class="form-label">URL Embed Google Maps (HTTPS resmi Google Maps)</label>
                        <input
                            type="url"
                            id="google_maps_embed_url"
                            name="google_maps_embed_url"
                            value="{{ old('google_maps_embed_url', $settings['google_maps_embed_url']) }}"
                            class="form-control @error('google_maps_embed_url') is-invalid @enderror"
                            placeholder="https://www.google.com/maps/embed?pb=..."
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="meta_title" class="form-label">Meta Title Default (SEO)</label>
                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            value="{{ old('meta_title', $settings['meta_title']) }}"
                            class="form-control @error('meta_title') is-invalid @enderror"
                            maxlength="160"
                        >
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="meta_description" class="form-label">Meta Description Default (SEO)</label>
                        <input
                            type="text"
                            id="meta_description"
                            name="meta_description"
                            value="{{ old('meta_description', $settings['meta_description']) }}"
                            class="form-control @error('meta_description') is-invalid @enderror"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-12 border-top pt-3 mt-2">
                        <label for="og_image" class="form-label">OG Image / Thumbnail Share (JPG/PNG/WebP, maks 2MB)</label>
                        <input
                            type="file"
                            id="og_image"
                            name="og_image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="form-control @error('og_image') is-invalid @enderror"
                        >

                        @if (! empty($settings['og_image']))
                            <div class="mt-3 d-flex align-items-center gap-3 flex-wrap">
                                <img
                                    src="{{ asset('storage/' . $settings['og_image']) }}"
                                    alt="OG Image {{ $settings['site_name'] }}"
                                    width="180"
                                    height="95"
                                    class="rounded border object-fit-cover"
                                >
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remove_og_image" name="remove_og_image" value="1">
                                    <label for="remove_og_image" class="form-check-label small text-danger">Hapus OG Image saat ini</label>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-admin-primary">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
