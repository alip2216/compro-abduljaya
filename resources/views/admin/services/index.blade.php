@extends('layouts.admin')

@section('title', 'Kelola Layanan')
@section('page_title', 'Manajemen Layanan')

@section('content')
<div class="container-fluid px-0">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h1 class="h6 fw-bold mb-0">Daftar Layanan</h1>
                <p class="text-muted small mb-0">Atur jenis jasa pompa air &amp; pengeboran sumur yang tampil di situs.</p>
            </div>
            <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-admin-primary">
                + Tambah Layanan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Gambar</th>
                        <th>Judul Layanan</th>
                        <th>Ikon</th>
                        <th>Proyek</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td class="fw-semibold">{{ $service->sort_order }}</td>
                            <td>
                                @if ($service->image_path)
                                    <img
                                        src="{{ asset('storage/' . $service->image_path) }}"
                                        alt="{{ $service->title }}"
                                        width="56"
                                        height="42"
                                        class="rounded object-fit-cover border"
                                    >
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $service->title }}</div>
                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($service->short_description, 70) }}</div>
                                <div class="text-muted small"><code>{{ $service->slug }}</code></div>
                            </td>
                            <td class="small text-muted">
                                <code>{{ $service->icon_class ?: '-' }}</code>
                            </td>
                            <td class="small">{{ $service->projects_count }}</td>
                            <td>
                                @if ($service->is_active)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-admin-outline">
                                            {{ $service->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-admin-outline">
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.services.destroy', $service) }}"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus layanan ini? Proyek terkait tetap aman namun relasi layanan akan dikosongkan.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="card-body border-top py-3">
                {{ $services->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
