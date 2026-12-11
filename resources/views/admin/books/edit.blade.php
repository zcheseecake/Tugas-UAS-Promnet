@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
  <div class="mb-4">
    <h4 class="mb-1">Edit Data Buku</h4>
    <p class="text-muted mb-0">Perbarui informasi buku yang dipilih.</p>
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
      <form action="/admin/books/{{ $book->id }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
            <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku', $book->judul_buku) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Penulis <span class="text-danger">*</span></label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $book->penulis) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Kategori <span class="text-danger">*</span></label>
            <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $book->kategori) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
            <input type="number" name="harga" class="form-control" value="{{ old('harga', $book->harga) }}" min="0" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Stok <span class="text-danger">*</span></label>
            <input type="number" name="stok" class="form-control" value="{{ old('stok', $book->stok) }}" min="0" required>
          </div>

          <div class="col-12">
            <label class="form-label">Ganti Sampul Buku (Kosongkan jika tidak diubah)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            @if($book->gambar)
              <div class="mt-2">
                <img src="{{ asset('storage/' . $book->gambar) }}" alt="Sampul saat ini" width="70" style="border-radius: 4px;">
              </div>
            @endif
          </div>

          <div class="col-12">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $book->deskripsi) }}</textarea>
          </div>
        </div>

        <div class="mt-4 d-flex gap-2">
          <button type="submit" class="btn btn-primary">Perbarui Buku</button>
          <a href="/admin/books" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection