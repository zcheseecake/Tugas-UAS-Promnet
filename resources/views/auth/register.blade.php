<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Halaman Registrasi Toko Buku">
  <title>Register | Toko Buku</title>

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
        <span><strong>Toko Buku</strong><small>Buat akun baru untuk mulai berbelanja.</small></span>
      </a>

      <div class="auth-visual">
        <img src="{{ asset('asset/images/buku.jpeg') }}" alt="Toko Buku">
      </div>

      <form action="/register" method="POST">
        @csrf

        <div class="mb-4">
          <p class="eyebrow mb-1">Akses Pengguna</p>
          <h1 class="h3 mb-1">Register</h1>
          <p class="text-muted mb-0">Lengkapi data di bawah ini untuk mendaftar.</p>
        </div>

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
          <label class="form-label" for="registerName">Nama Lengkap</label>
          <input class="form-control" id="registerName" name="name" type="text" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="registerEmail">Alamat Email</label>
          <input class="form-control" id="registerEmail" name="email" type="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
          <label class="form-label" for="registerPassword">Password</label>
          <input class="form-control" id="registerPassword" name="password" type="password" minlength="6" required>
        </div>

        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-person-plus" aria-hidden="true"></i> Daftar Akun
        </button>
      </form>

      <div class="auth-footer">Sudah punya akun? <a href="/login">Login di sini</a></div>
    </section>
  </main>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('asset/js/main.js') }}"></script>
</body>
</html>