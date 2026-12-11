@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="mb-4">
    <h4 class="mb-1">Profil Saya</h4>
    <p class="text-muted mb-0">Kelola informasi akun, foto profil, dan kata sandi kamu.</p>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row">
    <div class="col-lg-7">
      <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
          <span class="fw-semibold text-dark">Edit Informasi Akun</span>
          <span class="badge bg-primary text-capitalize px-3 py-2">{{ $user->role ?? 'Pengguna' }}</span>
        </div>
        <div class="card-body p-4">
          <!-- PENTING: Ditambahkan enctype="multipart/form-data" agar bisa upload file -->
          <form action="/profil" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Bagian Unggah Foto Profil -->
            <div class="mb-4 p-3 bg-light rounded-3">
              <label class="form-label fw-semibold text-dark d-block mb-2">Foto Profil</label>
              <div class="d-flex align-items-center gap-3 flex-wrap flex-sm-nowrap">
                @if($user->foto)
                  <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" class="rounded-circle border border-2 border-primary shadow-sm" width="80" height="80" style="object-fit: cover;">
                @else
                  <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-3 shadow-sm" style="width: 80px; height: 80px; min-width: 80px;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                  </div>
                @endif

                <div class="flex-grow-1">
                  <input type="file" id="foto" name="foto" class="form-control form-control-sm" accept="image/png, image/jpeg, image/jpg">
                  <div class="form-text mt-1 text-muted">Format: JPG, JPEG, atau PNG (Maksimal 2 MB).</div>
                </div>
              </div>
            </div>

            <!-- Nama Lengkap -->
            <div class="mb-3">
              <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
              <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <!-- Alamat Email -->
            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Alamat Email</label>
              <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <!-- Password Baru -->
            <div class="mb-4">
              <label for="password" class="form-label fw-semibold">Password Baru <small class="text-muted">(Opsional)</small></label>
              <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
              <div class="form-text">Minimal 6 karakter jika ingin mengubah password lama.</div>
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" class="btn btn-primary px-4 py-2">
              <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection