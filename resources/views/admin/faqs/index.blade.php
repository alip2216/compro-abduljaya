@extends('layouts.admin')

@section('title', 'Kelola FAQ')
@section('page_title', 'Manajemen FAQ')

@section('content')
<div class="container-fluid px-0">
    <div class="admin-card">
        <div class="admin-card-header">
            <div>
                <h1 class="h6 fw-bold mb-0">Daftar Pertanyaan Umum (FAQ)</h1>
                <p class="text-muted small mb-0">Kelola pertanyaan yang sering diajukan calon pelanggan.</p>
            </div>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-sm btn-admin-primary">
                + Tambah FAQ
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle">
                <thead>
                    <tr>
                        <th>Urutan</th>
                        <th>Pertanyaan &amp; Jawaban</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($faqs as $faq)
                        <tr>
                            <td class="fw-semibold">{{ $faq->sort_order }}</td>
                            <td>
                                <div class="fw-semibold">{{ $faq->question }}</div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($faq->answer, 110) }}</div>
                            </td>
                            <td>
                                @if ($faq->is_active)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="{{ route('admin.faqs.toggle', $faq) }}" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-admin-outline">
                                            {{ $faq->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-sm btn-admin-outline">
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.faqs.destroy', $faq) }}"
                                        class="m-0"
                                        onsubmit="return confirm('Hapus FAQ ini?');"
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
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data FAQ.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($faqs->hasPages())
            <div class="card-body border-top py-3">
                {{ $faqs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
