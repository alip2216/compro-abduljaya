@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Panel Admin')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}</h1>
        <p class="text-muted small mb-0">Ringkasan performa konten dan antrean moderasi ulasan ABDUL JAYA Service Kelapa Gading.</p>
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
                        <div class="stat-label">Proyek Tayang</div>
                        <span class="stat-badge stat-badge-info">PR</span>
                    </div>
                    <div class="stat-value text-info">{{ $stats['projects_published'] }}</div>
                    <div class="stat-meta">Total portofolio: {{ $stats['projects_total'] }} proyek</div>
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
                    <div class="stat-meta">Rata-rata rating: {{ number_format($stats['reviews_avg_rating'], 1) }} / 5.0</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card stat-slate h-100">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div class="stat-label">Ulasan Pending</div>
                        <span class="stat-badge stat-badge-slate">MD</span>
                    </div>
                    <div class="stat-value text-dark">{{ $stats['reviews_pending'] }}</div>
                    <div class="stat-meta">FAQ aktif: {{ $stats['faqs_active'] }} / {{ $stats['faqs_total'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="admin-card mb-4">
        <div class="admin-card-header">
            <div>
                <h2 class="h6 fw-bold mb-0">5 Ulasan Pending Terbaru</h2>
                <p class="text-muted small mb-0">Tinjau ulasan masuk dari pelanggan sebelum ditayangkan ke publik.</p>
            </div>
            <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="btn btn-sm btn-admin-primary">
                Buka Halaman Moderasi
            </a>
        </div>

        @if ($pendingReviews->isEmpty())
            <div class="card-body p-4 text-center text-muted small">
                Tidak ada ulasan yang menunggu moderasi saat ini.
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table align-middle">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingReviews as $review)
                            <tr>
                                <td class="fw-semibold">{{ $review->customer_name }}</td>
                                <td>{{ $review->service_label ?: '-' }}</td>
                                <td>
                                    <span class="badge badge-soft-warning">{{ $review->rating }} / 5</span>
                                </td>
                                <td class="text-muted">{{ \Illuminate\Support\Str::limit($review->comment, 90) }}</td>
                                <td class="text-nowrap small text-muted">{{ $review->created_at?->format('d M Y H:i') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="btn btn-sm btn-admin-outline">
                                        Moderasi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2 class="h6 fw-bold mb-0">Pintasan Manajemen</h2>
        </div>
        <div class="card-body p-3 p-md-4 d-flex flex-wrap gap-2">
            <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-admin-outline">+ Tambah Layanan</a>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-admin-outline">+ Tambah Proyek</a>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-admin-outline">+ Tambah FAQ</a>
            <a href="{{ route('admin.settings.edit') }}" class="btn btn-sm btn-admin-outline">Edit Pengaturan Situs</a>
        </div>
    </div>
</div>
@endsection
