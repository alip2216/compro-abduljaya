@extends('layouts.admin')

@php
    $isEdit = $faq->exists;
@endphp

@section('title', $isEdit ? 'Edit FAQ' : 'Tambah FAQ')
@section('page_title', $isEdit ? 'Edit FAQ' : 'Tambah FAQ Baru')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-3">
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-sm btn-admin-outline">&larr; Kembali ke Daftar FAQ</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h1 class="h6 fw-bold mb-0">{{ $isEdit ? 'Perbarui FAQ' : 'Formulir FAQ Baru' }}</h1>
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

            <form method="POST" action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label for="question" class="form-label">Pertanyaan <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="question"
                            name="question"
                            value="{{ old('question', $faq->question) }}"
                            class="form-control @error('question') is-invalid @enderror"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="col-12">
                        <label for="answer" class="form-label">Jawaban <span class="text-danger">*</span></label>
                        <textarea
                            id="answer"
                            name="answer"
                            rows="5"
                            class="form-control @error('answer') is-invalid @enderror"
                            required
                        >{{ old('answer', $faq->answer) }}</textarea>
                    </div>

                    <div class="col-6 col-md-4">
                        <label for="sort_order" class="form-label">Urutan Tampil</label>
                        <input
                            type="number"
                            id="sort_order"
                            name="sort_order"
                            value="{{ old('sort_order', $faq->sort_order ?? 0) }}"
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
                                @checked(old('is_active', $faq->is_active ?? true))
                            >
                            <label for="is_active" class="form-check-label small fw-semibold">Aktifkan FAQ</label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-admin-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan FAQ' }}
                    </button>
                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-admin-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
