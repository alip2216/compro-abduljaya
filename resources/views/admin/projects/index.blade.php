@extends('layouts.admin')

@section('title', 'Portofolio Proyek')
@section('page_title', 'Portofolio Proyek')

@section('content')
<div class="container-fluid px-0">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h1 class="h6 fw-bold mb-0">Daftar Proyek</h1>
                <p class="text-muted small mb-0">Dokumentasi pekerjaan servis pompa &amp; pengeboran sumur beserta galeri foto.</p>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-admin-primary">
                + Tambah Proyek
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Judul Proyek</th>
                        <th>Layanan</th>
                        <th>Lokasi</th>
                        <th>Galeri</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>
                                <img
                                    src="{{ asset('storage/' . $project->cover_image) }}"
                                    alt="{{ $project->cover_alt }}"
                                    width="64"
                                    height="46"
                                    class="rounded object-fit-cover border"
                                >
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $project->title }}</div>
                                <div class="small text-muted"><code>{{ $project->slug }}</code></div>
                            </td>
                            <td class="small">{{ $project->service?->title ?: '-' }}</td>
                            <td class="small">{{ $project->location }}</td>
                            <td class="small">{{ $project->images_count }} foto</td>
                            <td class="small text-muted text-nowrap">
                                {{ $project->completed_at?->format('d M Y') ?: '-' }}
                            </td>
                            <td>
                                @if ($project->is_published)
                                    <span class="badge badge-soft-success">Tayang</span>
                                @else
                                    <span class="badge badge-soft-warning">Draft</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-admin-outline">
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.projects.destroy', $project) }}"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus proyek ini beserta cover dan seluruh foto galerinya?');"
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
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada proyek portofolio yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($projects->hasPages())
            <div class="card-body border-top py-3">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
