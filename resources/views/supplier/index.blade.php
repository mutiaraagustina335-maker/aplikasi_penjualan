@extends('layouts.app')

@section('content')
@php
    $title = 'Daftar Supplier';
@endphp

<div class="card-panel">
    <div class="mb-3">
        <button class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalTambahSupplier">
            <i class="fa-solid fa-circle-plus"></i> Tambah Supplier
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover datatable align-middle">
            <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th width="120">
                    <i class="fa-solid fa-gear"></i>
                </th>
            </tr>
            </thead>

            <tbody>

            @foreach($supplier as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->kode_supplier }}</td>

                <td>{{ $item->nama_supplier }}</td>

                <td>{{ $item->alamat }}</td>

                <td>{{ $item->telepon }}</td>

                <td>{{ $item->email }}</td>

                <td>

                    <button
                        class="btn btn-warning btn-xs btn-edit"
                        data-id="{{ $item->id }}"
                        data-kode="{{ $item->kode_supplier }}"
                        data-nama="{{ $item->nama_supplier }}"
                        data-alamat="{{ $item->alamat }}"
                        data-telepon="{{ $item->telepon }}"
                        data-email="{{ $item->email }}"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditSupplier">

                        <i class="fa-solid fa-pen"></i>

                    </button>

                    <form action="{{ route('supplier.destroy',$item->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Hapus supplier ini?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-xs">
                            <i class="fa-solid fa-trash"></i>
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

            </tbody>

        </table>
    </div>
</div>


<div class="modal fade" id="modalTambahSupplier">

<div class="modal-dialog modal-lg">

<form action="{{ route('supplier.store') }}" method="POST" class="modal-content">

@csrf

<div class="modal-header">

<h5>Tambah Supplier</h5>

<button class="btn-close" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="mb-3">

<label>Kode Supplier</label>

<input type="text" name="kode_supplier" class="form-control" required>

</div>

<div class="mb-3">

<label>Nama Supplier</label>

<input type="text" name="nama_supplier" class="form-control" required>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea name="alamat" class="form-control" required></textarea>

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text" name="telepon" class="form-control" required>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" name="email" class="form-control">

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



<div class="modal fade" id="modalEditSupplier">

<div class="modal-dialog modal-lg">

<form method="POST" class="modal-content" id="formEdit">

@csrf
@method('PUT')

<div class="modal-header">

<h5>Edit Supplier</h5>

<button class="btn-close" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<div class="mb-3">

<label>Kode Supplier</label>

<input type="text" id="kode_supplier" name="kode_supplier" class="form-control">

</div>

<div class="mb-3">

<label>Nama Supplier</label>

<input type="text" id="nama_supplier" name="nama_supplier" class="form-control">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea id="alamat" name="alamat" class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Telepon</label>

<input type="text" id="telepon" name="telepon" class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input type="email" id="email" name="email" class="form-control">

</div>

</div>

<div class="modal-footer">

<button class="btn btn-primary">

Update

</button>

</div>

</form>

</div>

</div>

@endsection


@push('scripts')

<script>

$('.btn-edit').click(function(){

let id=$(this).data('id');

$('#kode_supplier').val($(this).data('kode'));

$('#nama_supplier').val($(this).data('nama'));

$('#alamat').val($(this).data('alamat'));

$('#telepon').val($(this).data('telepon'));

$('#email').val($(this).data('email'));

$('#formEdit').attr('action',"{{ url('supplier') }}/"+id);

});

</script>

@endpush