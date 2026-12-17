<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Admin — ABDUL JAYA Service</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/admin.css') }}">
</head>

<body class="admin-auth-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="card account-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <span class="brand-badge mb-3">AJ</span>
                            <h1 class="h5 fw-bold mb-1">Panel Admin ABDUL JAYA</h1>
                            <p class="text-muted small mb-0">Masuk untuk mengelola layanan, proyek, dan ulasan.</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success small py-2 mb-3" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small py-2 mb-3" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login.submit') }}" autocomplete="on">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Email Admin</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="admin@abduljayaservice.com"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan kata sandi"
                                    required
                                >
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat sesi saya
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-admin-primary">
                                    Masuk ke Dashboard
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted small mt-3 mb-0">
                    &copy; {{ date('Y') }} ABDUL JAYA Service Kelapa Gading
                </p>
            </div>
        </div>
    </div>
</body>

</html>
