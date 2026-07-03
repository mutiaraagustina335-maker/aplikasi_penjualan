@extends('layouts.app')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="info-box bg-primary text-white">
            <div>
                <h3>{{ $totalKategori }}</h3>
                <p>Total Kategori</p>
            </div>
            <i class="fa-solid fa-cubes"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-success text-white">
            <div>
                <h3>{{ $totalProduk }}</h3>
                <p>Total Produk</p>
            </div>
            <i class="fa-solid fa-box"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-warning text-white">
            <div>
                <h3>{{ $totalStok }}</h3>
                <p>Total Stok</p>
            </div>
            <i class="fa-solid fa-layer-group"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-info text-white">
            <div>
                <h3>Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</h3>
                <p>Nilai Stok</p>
            </div>
            <i class="fa-solid fa-wallet"></i>
        </div>
    </div>
</div>

<div class="card-panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Produk Terbaru</h5>
        <a href="{{ route('produk.index') }}" class="btn btn-sm btn-primary">
            <i class="fa-solid fa-box"></i> Lihat Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($produkTerbaru as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $item->stok }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada produk.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
