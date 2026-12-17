@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Panel Admin')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}</h1>
        <p class="text-muted small mb-0">Ringkasan data layanan, portofolio proyek, ulasan pelanggan, dan FAQ ABDUL JAYA Service Kelapa Gading.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="stat-label">Layanan Aktif</div>
                        <span class="stat-badge stat-badge-primary">LY</span>
                    </div>
                    <div class="stat-value text-primary">{{ $stats['services_active'] }}</div>
                    <div class="stat-meta">Total terdaftar: {{ $stats['services_total'] }} layanan</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-info h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="stat-label">Proyek Dipublikasikan</div>
                        <span class="stat-badge stat-badge-info">PR</span>
                    </div>
                    <div class="stat-value text-info">{{ $stats['projects_published'] }}</div>
                    <div class="stat-meta">Total proyek: {{ $stats['projects_total'] }} proyek</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-success h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="stat-label">Ulasan Disetujui</div>
                        <span class="stat-badge stat-badge-success">UL</span>
                    </div>
                    <div class="stat-value text-success">{{ $stats['reviews_approved'] }}</div>
                    <div class="stat-meta">Menunggu moderasi: {{ $stats['reviews_pending'] }} ulasan</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-slate h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="stat-label">FAQ Aktif</div>
                        <span class="stat-badge stat-badge-slate">FQ</span>
                    </div>
                    <div class="stat-value text-dark">{{ $stats['faqs_active'] }}</div>
                    <div class="stat-meta">Total FAQ: {{ $stats['faqs_total'] }} entri</div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 fw-bold mb-0">Status Keamanan &amp; Fondasi</h2>
            <span class="badge badge-soft-primary rounded-pill px-3 py-2">Fase 2 Aktif</span>
        </div>
        <div class="card-body p-3 p-md-4">
            <ul class="small text-muted mb-0 ps-3">
                <li class="mb-1">Pintu masuk admin aktif hanya di <code>/admin</code> (route publik <code>/login</code> dan <code>/register</code> dinonaktifkan).</li>
                <li class="mb-1">Seluruh respons halaman admin menyertakan header <code>X-Robots-Tag: noindex, nofollow</code> dan meta tag <code>noindex, nofollow</code>.</li>
                <li>Modul CRUD Layanan, Portofolio Proyek, Moderasi Ulasan, FAQ, dan Pengaturan akan dibangun pada fase berikutnya.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
