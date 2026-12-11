@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1">Kelola Data Buku</h4>
      <p class="text-muted mb-0">Daftar koleksi buku yang tersedia di toko.</p>
    </div>
    <a href="/admin/books/create" class="btn btn-primary">+ Tambah Buku</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Sampul</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($books as $index => $book)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>
                @if($book->gambar)
                  <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul_buku }}" width="50" height="70" style="object-fit: cover; border-radius: 4px;">
                @else
                  <span class="badge bg-secondary">No Image</span>
                @endif
              </td>
              <td class="fw-semibold">{{ $book->judul_buku }}</td>
              <td>{{ $book->penulis }}</td>
              <td>{{ $book->kategori }}</td>
              <td>Rp {{ number_format($book->harga, 0, ',', '.') }}</td>
              <td>{{ $book->stok }}</td>
              <td class="text-end">
                <a href="/admin/books/{{ $book->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                <form action="/admin/books/{{ $book->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">Belum ada data buku. Silakan klik tombol "+ Tambah Buku".</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection