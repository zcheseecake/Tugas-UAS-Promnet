@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-1">Keranjang Belanja</h4>
      <p class="text-muted mb-0">Periksa daftar belanjaanmu sebelum melakukan checkout.</p>
    </div>
    <a href="/katalog" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(count($cart) > 0)
    <div class="card">
      <div class="card-body table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Sampul</th>
              <th>Judul Buku</th>
              <th>Harga Satuan</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $id => $item)
              @php
                $subtotal = $item['harga'] * $item['qty'];
                $total += $subtotal;
              @endphp
              <tr>
                <td>
                  @if(!empty($item['gambar']))
                    <img src="{{ asset('storage/' . $item['gambar']) }}" alt="{{ $item['judul_buku'] }}" width="50" height="70" style="object-fit: cover; border-radius: 4px;">
                  @else
                    <span class="badge bg-secondary">No Image</span>
                  @endif
                </td>
                <td class="fw-semibold">{{ $item['judul_buku'] }}</td>
                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                <td>{{ $item['qty'] }}</td>
                <td class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                <td class="text-end">
                  <form action="/cart/remove/{{ $id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th colspan="4" class="text-end">Total Keseluruhan:</th>
              <th class="text-primary fs-5">Rp {{ number_format($total, 0, ',', '.') }}</th>
              <th></th>
            </tr>
          </tfoot>
        </table>

        <div class="d-flex justify-content-end mt-3">
          <form action="/checkout" method="POST">
            @csrf
            <button type="submit" class="btn btn-success px-4">
              <i class="bi bi-bag-check me-1"></i> Checkout Sekarang
            </button>
          </form>
        </div>
      </div>
    </div>
  @else
    <div class="card">
      <div class="card-body text-center py-5">
        <p class="text-muted mb-3">Keranjang belanja kamu masih kosong.</p>
        <a href="/katalog" class="btn btn-primary">Mulai Belanja di Katalog</a>
      </div>
    </div>
  @endif
</div>
@endsection