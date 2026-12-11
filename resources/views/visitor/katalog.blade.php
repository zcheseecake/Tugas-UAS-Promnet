@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="mb-1">Katalog Buku</h4>
      <p class="text-muted mb-0">Pilih buku yang ingin dibeli dan masukkan ke keranjang.</p>
    </div>

    <form action="/katalog" method="GET" class="d-flex gap-2" style="max-width: 380px; width: 100%;">
      <input type="text" name="search" class="form-control" placeholder="Cari judul atau penulis..." value="{{ $search ?? '' }}">
      <button type="submit" class="btn btn-primary">Cari</button>
      @if(!empty($search))
        <a href="/katalog" class="btn btn-outline-secondary">Reset</a>
      @endif
    </form>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row">
    @forelse($books as $book)
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          @if($book->gambar)
            <img src="{{ asset('storage/' . $book->gambar) }}" class="card-img-top" alt="{{ $book->judul_buku }}" style="height: 240px; object-fit: cover;">
          @else
            <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 240px;">
              <span>Tidak ada sampul</span>
            </div>
          @endif

          <div class="card-body d-flex flex-column">
            <span class="badge bg-info text-dark align-self-start mb-2">{{ $book->kategori }}</span>
            <h5 class="card-title mb-1">{{ $book->judul_buku }}</h5>
            <p class="text-muted small mb-2">Penulis: {{ $book->penulis }}</p>
            <p class="card-text small text-secondary flex-grow-1">
              {{ \Illuminate\Support\Str::limit($book->deskripsi, 90) }}
            </p>

            <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
              <span class="fw-bold text-primary">Rp {{ number_format($book->harga, 0, ',', '.') }}</span>
              <span class="badge bg-success">Sisa Stok: {{ $book->stok }}</span>
            </div>

            <form action="/cart/add/{{ $book->id }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-cart-plus me-1"></i> + Keranjang
              </button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-warning text-center py-4">
          Belum ada buku yang tersedia saat ini.
        </div>
      </div>
    @endforelse
  </div>
</div>
@endsection