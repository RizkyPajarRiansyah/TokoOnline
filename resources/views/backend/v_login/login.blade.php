<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke panel pengelolaan Prian Store Part">
    <title>Masuk - Prian Store Part</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('backend/dist/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/dist/css/theme-orange.css') }}?v=7">
</head>

<body>
    <main class="main-wrapper">
        <div class="auth-wrapper d-flex justify-content-center align-items-center">
            <section class="auth-shell">
                <div class="auth-visual">
                    <div class="auth-visual-content">
                        <span class="auth-visual-icon"><i class="fas fa-store"></i></span>
                        <h2>Prian<br>Store Part.</h2>
                        <p>Satu panel untuk mengatur produk, kategori, stok, dan akses pengguna Prian Store Part.</p>

                        <ul class="auth-visual-points">
                            <li><i class="fas fa-check"></i> Katalog produk rapi dan mudah dicari</li>
                            <li><i class="fas fa-check"></i> Pantau stok serta status publikasi</li>
                            <li><i class="fas fa-check"></i> Kelola akun admin dengan aman</li>
                        </ul>
                    </div>

                    <div class="auth-visual-footer">&copy; {{ date('Y') }} Prian Store Part</div>
                </div>

                <div class="auth-box login-card">
                    <header class="login-brand">
                        <span class="theme-page-icon"><i class="fas fa-store"></i></span>
                        <h1><span>Prian</span> Store Part</h1>
                        <p>Masuk ke panel pengelolaan toko</p>
                    </header>

                    @if (session('error'))
                        <div class="alert login-error" role="alert">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('backend.login') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="email">Email</label>
                            <div class="input-group">
                                <span class="login-field-icon"><i class="fas fa-envelope"></i></span>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Masukkan email"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-group">
                                <span class="login-field-icon"><i class="fas fa-lock"></i></span>
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary login-submit" type="submit">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk
                        </button>
                    </form>

                    <p class="login-help">Gunakan akun yang telah terdaftar untuk mengakses panel.</p>
                </div>
            </section>
        </div>
    </main>
</body>

</html>
