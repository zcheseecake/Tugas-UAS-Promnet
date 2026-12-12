<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Toko Buku')</title>

  <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/vendors/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
</head>

<body>
  <div class="admin-shell">
    <div class="sidebar-backdrop" data-sidebar-close></div>

    <aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
      <div class="sidebar-header">
        <a class="brand-mark" href="{{ auth()->check() && auth()->user()->role === 'admin' ? '/admin/books' : '/katalog' }}">
          <span class="brand-icon"><i class="bi bi-book-half" aria-hidden="true"></i></span>
          <span class="brand-copy">
            <span class="brand-title">Toko Buku</span>
            <span class="brand-subtitle">{{ auth()->check() && auth()->user()->role === 'admin' ? 'Panel Admin' : 'Area Pengunjung' }}</span>
          </span>
        </a>
      </div>

      <nav class="sidebar-nav">
        @if(auth()->check() && auth()->user()->role === 'admin')
          <a class="nav-link {{ request()->is('admin/books*') ? 'active' : '' }}" href="/admin/books">
            <span class="nav-icon"><i class="bi bi-journal-bookmark" aria-hidden="true"></i></span>
            <span class="nav-text">Kelola Buku</span>
          </a>
          <a class="nav-link {{ request()->is('admin/transactions*') ? 'active' : '' }}" href="/admin/transactions">
            <span class="nav-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
            <span class="nav-text">Daftar Penjualan</span>
          </a>
        @else
          <a class="nav-link {{ request()->is('katalog*') ? 'active' : '' }}" href="/katalog">
            <span class="nav-icon"><i class="bi bi-shop" aria-hidden="true"></i></span>
            <span class="nav-text">Katalog Buku</span>
          </a>
          <a class="nav-link {{ request()->is('cart*') ? 'active' : '' }}" href="/cart">
            <span class="nav-icon"><i class="bi bi-cart3" aria-hidden="true"></i></span>
            <span class="nav-text">Keranjang Belanja</span>
          </a>
        @endif

        <a class="nav-link {{ request()->is('profil*') ? 'active' : '' }}" href="/profil">
          <span class="nav-icon"><i class="bi bi-person-circle" aria-hidden="true"></i></span>
          <span class="nav-text">Profil Saya</span>
        </a>

        <form action="/logout" method="POST" class="px-3 mt-2">
          @csrf
          <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
          </button>
        </form>
      </nav>

      <div class="sidebar-user">
       <img class="avatar-img avatar-md sidebar-user-avatar" src="{{ auth()->user()?->foto ? asset('storage/' . auth()->user()->foto) : asset('asset/images/avatar/avatar.jpg') }}" alt="User">
        <strong>{{ auth()->user()->name ?? 'Pengguna' }}</strong>
        <small class="text-capitalize">{{ auth()->user()->role ?? 'pengunjung' }}</small>
      </div>

      <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span class="sidebar-footer-text">Sistem Toko Buku Aktif</span>
      </div>
    </aside>

    <div class="admin-main">
      <nav class="navbar admin-navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-lg-4">
          <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Toggle sidebar">
            <span></span>
            <span></span>
            <span></span>
          </button>

          <div class="navbar-actions ms-auto">
            <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Ganti tema">
              <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
            </button>

            <div class="dropdown">
              <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img class="avatar-img avatar-sm" src="{{ auth()->user()?->foto ? asset('storage/' . auth()->user()->foto) : asset('asset/images/avatar/avatar.jpg') }}" alt="Avatar">
                <span class="profile-name d-none d-sm-inline">{{ auth()->user()->name ?? 'Akun' }}</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="/profil">Profil Saya</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">Keluar (Logout)</button>
                  </form>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </nav>

      <main class="dashboard-content">
        @yield('content')
      </main>

      <footer class="admin-footer">
        <div class="container-fluid px-3 px-lg-4">
          <span>© 2026 Aplikasi Toko Buku</span>
          <span>Tugas UAS Pemrograman Internet</span>
        </div>
      </footer>
    </div>
  </div>

  <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('asset/js/main.js') }}"></script>
</body>
</html>