@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
<div class="container-fluid px-3 px-lg-4 py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h4 class="mb-1">Daftar Penjualan</h4>
      <p class="text-muted mb-0">Riwayat seluruh transaksi pembelian buku oleh pengunjung.</p>
    </div>

    <div class="card border-success shadow-sm">
      <div class="card-body py-2 px-3">
        <small class="text-muted d-block">Total Pendapatan Toko</small>
        <span class="fw-bold text-success fs-5">
          Rp {{ number_format($transactions->sum('total_harga'), 0, ',', '.') }}
        </span>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal Transaksi</th>
            <th>Nama Pembeli</th>
            <th>Rincian Buku Dibeli</th>
            <th>Total Bayar</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $index => $transactions)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ \Carbon\Carbon::parse($transactions->tanggal_transaksi)->format('d M Y, H:i') }}</td>
              <td>
                <div class="fw-semibold">{{ $transactions->user->name ?? 'Pengguna Terhapus' }}</div>
                <small class="text-muted">{{ $transactions->user->email ?? '-' }}</small>
              </td>
              <td>
                <ul class="mb-0 ps-3">
                  @foreach($transactions->details as $detail)
                    <li>
                      {{ $detail->book->judul_buku ?? 'Buku Dihapus' }}
                      <span class="badge bg-light text-dark border">{{ $detail->jumlah }} pcs</span>
                    </li>
                  @endforeach
                </ul>
              </td>
              <td class="fw-bold text-primary">
                Rp {{ number_format($transactions->total_harga, 0, ',', '.') }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                Belum ada transaksi penjualan yang masuk.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection