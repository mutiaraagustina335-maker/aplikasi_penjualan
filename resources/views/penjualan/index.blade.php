@extends('layouts.app')

@section('content')

<div class="card-panel">

    <div class="mb-3">
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa fa-plus"></i> Tambah Transaksi
        </button>
    </div>

    <table class="table table-bordered table-hover datatable">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @foreach($penjualan as $item)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->kode_penjualan }}</td>

            <td>{{ $item->tanggal }}</td>

            <td>{{ $item->produk->nama }}</td>

            <td>{{ $item->qty }}</td>

            <td>Rp {{ number_format($item->harga,0,',','.') }}</td>

            <td>Rp {{ number_format($item->total,0,',','.') }}</td>

            <td>

                <form action="{{ route('penjualan.destroy',$item->id) }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button onclick="return confirm('Hapus transaksi?')" class="btn btn-danger btn-sm">

                        <i class="fa fa-trash"></i>

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>


<div class="modal fade" id="modalTambah">

<div class="modal-dialog">

<form action="{{ route('penjualan.store') }}" method="POST" class="modal-content">

@csrf

<div class="modal-header">

<h5>Tambah Transaksi</h5>

</div>

<div class="modal-body">

<div class="mb-3">

<label>Produk</label>

<select name="produk_id" id="produk" class="form-control" required>

<option value="">Pilih Produk</option>

@foreach($produk as $p)

<option
value="{{ $p->id }}"
data-harga="{{ $p->harga_jual }}">

{{ $p->nama }}
(Stok : {{ $p->stok }})

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="text"
id="harga"
class="form-control"
readonly>

</div>

<div class="mb-3">

<label>Qty</label>

<input
type="number"
name="qty"
id="qty"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Total</label>

<input
type="text"
id="total"
class="form-control"
readonly>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="{{ date('Y-m-d') }}">

</div>

</div>

<div class="modal-footer">

<button class="btn btn-primary">

Simpan

</button>

</div>

</form>

</div>

</div>

@endsection


@push('scripts')

<script>

$('#produk').change(function(){

let harga=$(this).find(':selected').data('harga');

$('#harga').val(harga);

hitung();

});

$('#qty').keyup(function(){

hitung();

});

function hitung(){

let harga=parseInt($('#harga').val())||0;

let qty=parseInt($('#qty').val())||0;

$('#total').val(harga*qty);

}

</script>

@endpush