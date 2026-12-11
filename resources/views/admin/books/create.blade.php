@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
  <div class="mb-4">
    <h4 class="mb-1">Tambah Buku Baru</h4>
    <p class="text-muted mb-0">Lengkapi informasi buku di bawah ini.</p>
  </div>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form action="/admin/books" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
            <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku') }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Penulis <span class="text-danger">*</span></label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Kategori <span class="text-danger">*</span></label>
            <input type="text" name="kategori" class="form-control" value="{{ old('kategori') }}" placeholder="Contoh: Novel, Teknologi" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" min="0" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Stok <span class="text-danger">*</span></label>
            <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
          </div>

          <div class="col-12">
            <label class="form-label">Sampul Buku</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
          </div>

          <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Simpan Buku</button>
          <a href="/admin/books" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection