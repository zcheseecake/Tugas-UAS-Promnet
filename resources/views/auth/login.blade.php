<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Halaman Login Toko Buku">
  <title>Login | Toko Buku</title>

  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Ganti tema">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>

  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="/login">
        <span class="brand-icon"><i class="bi bi-book-half" aria-hidden="true"></i></span>
        <span><strong>Toko Buku</strong><small>Masuk ke akun Anda untuk melanjutkan.</small></span>
      </a>

      <div class="auth-visual">
        <img src="{{ asset('asset/images/buku.jpeg') }}" alt="Toko Buku";>
      </div>

      <form action="/login" method="POST">
        @csrf

        <div class="mb-4">
          <p class="eyebrow mb-1">Akses Pengguna</p>
          <h1 class="h3 mb-1">Login</h1>
          <p class="text-muted mb-0">Masukkan email dan password Anda.</p>
        </div>

        @if(session('success'))
          <div class="alert alert-success py-2 small">
            {{ session('success') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3 small">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="mb-3">
          <label class="form-label" for="loginEmail">Alamat Email</label>
          <input class="form-control" id="loginEmail" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
          <label class="form-label" for="loginPassword">Password</label>
          <input class="form-control" id="loginPassword" name="password" type="password" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk
        </button>
      </form>

      <div class="auth-footer">Belum punya akun? <a href="/register">Daftar di sini</a></div>
    </section>
  </main>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('asset/js/main.js') }}"></script>
</body>
</html>