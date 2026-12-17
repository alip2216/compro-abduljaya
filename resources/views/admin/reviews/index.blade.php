@extends('layouts.admin')

@section('title', 'Moderasi Ulasan')
@section('page_title', 'Moderasi Ulasan & Testimoni')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <h1 class="h6 fw-bold mb-0">Daftar Ulasan Pelanggan</h1>
                        <p class="text-muted small mb-0">Setujui ulasan yang layak tampil atau tolak spam.</p>
                    </div>
                </div>

                <div class="px-3 px-md-4 pt-3 border-bottom">
                    <ul class="nav nav-pills gap-2 pb-3">
                        <li class="nav-item">
                            <a
                                href="{{ route('admin.reviews.index', ['status' => 'all']) }}"
                                class="nav-link py-1 px-3 small {{ $statusFilter === 'all' ? 'active' : 'btn-admin-outline' }}"
                            >
                                Semua ({{ $counts['all'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                href="{{ route('admin.reviews.index', ['status' => 'pending']) }}"
                                class="nav-link py-1 px-3 small {{ $statusFilter === 'pending' ? 'active' : 'btn-admin-outline' }}"
                            >
                                Pending ({{ $counts['pending'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                href="{{ route('admin.reviews.index', ['status' => 'approved']) }}"
                                class="nav-link py-1 px-3 small {{ $statusFilter === 'approved' ? 'active' : 'btn-admin-outline' }}"
                            >
                                Approved ({{ $counts['approved'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a
                                href="{{ route('admin.reviews.index', ['status' => 'rejected']) }}"
                                class="nav-link py-1 px-3 small {{ $statusFilter === 'rejected' ? 'active' : 'btn-admin-outline' }}"
                            >
                                Rejected ({{ $counts['rejected'] }})
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th>Pelanggan</th>
                                <th>Rating &amp; Komentar</th>
                                <th>Sumber &amp; Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $review)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($review->photo_path)
                                                <img
                                                    src="{{ asset('storage/' . $review->photo_path) }}"
                                                    alt="{{ $review->customer_name }}"
                                                    width="40"
                                                    height="40"
                                                    class="rounded-circle object-fit-cover border"
                                                >
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $review->customer_name }}</div>
                                                <div class="small text-muted">{{ $review->service_label ?: 'Umum' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="mb-1">
                                            <span class="badge badge-soft-warning">{{ $review->rating }} / 5</span>
                                        </div>
                                        <div class="small text-muted">{{ $review->comment }}</div>
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($review->status === 'approved')
                                            <span class="badge badge-soft-success">Approved</span>
                                        @elseif ($review->status === 'rejected')
                                            <span class="badge badge-soft-danger">Rejected</span>
                                        @else
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @endif
                                        <div class="small text-muted mt-1">{{ $review->source }}</div>
                                        @if ($review->reviewed_at)
                                            <div class="small text-muted">{{ $review->reviewed_at->format('d M Y H:i') }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                            @if ($review->status !== 'approved')
                                                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                                </form>
                                            @endif
                                            @if ($review->status !== 'rejected')
                                                <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-warning">Reject</button>
                                                </form>
                                            @endif
                                            <form
                                                method="POST"
                                                action="{{ route('admin.reviews.destroy', $review) }}"
                                                class="m-0"
                                                onsubmit="return confirm('Hapus ulasan ini secara permanen?');"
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
                                        Belum ada ulasan pada filter ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reviews->hasPages())
                    <div class="card-body border-top py-3">
                        {{ $reviews->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Tambah Testimoni Manual</h2>
                        <p class="text-muted small mb-0">Misalnya testimoni pelanggan dari WhatsApp (otomatis disetujui).</p>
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

                    <form method="POST" action="{{ route('admin.reviews.manual') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="service_label" class="form-label">Layanan yang Dipakai</label>
                            <input
                                type="text"
                                id="service_label"
                                name="service_label"
                                value="{{ old('service_label') }}"
                                class="form-control @error('service_label') is-invalid @enderror"
                                placeholder="Servis Pompa Jet Pump"
                                maxlength="100"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating <span class="text-danger">*</span></label>
                            <select id="rating" name="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                @for ($star = 5; $star >= 1; $star--)
                                    <option value="{{ $star }}" @selected((int) old('rating', 5) === $star)>
                                        {{ $star }} Bintang
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Isi Testimoni <span class="text-danger">*</span></label>
                            <textarea
                                id="comment"
                                name="comment"
                                rows="4"
                                class="form-control @error('comment') is-invalid @enderror"
                                maxlength="2000"
                                required
                            >{{ old('comment') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="photo" class="form-label">Foto Pelanggan / Hasil (opsional, maks 2MB)</label>
                            <input
                                type="file"
                                id="photo"
                                name="photo"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                class="form-control @error('photo') is-invalid @enderror"
                            >
                        </div>

                        <button type="submit" class="btn btn-admin-primary w-100">
                            Simpan Testimoni Manual
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
