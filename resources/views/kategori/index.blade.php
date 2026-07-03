@extends('layouts.app')

@section('content')
@php
    $title = 'Daftar Kategori';
@endphp

<div class="card-panel">
    <div class="mb-3">
        <button class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
            <i class="fa-solid fa-circle-plus"></i> Tambah
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover datatable align-middle">
            <thead>
            <tr>
                <th width="60">No</th>
                <th>Kategori</th>
                <th width="120"><i class="fa-solid fa-gear"></i></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($kategori as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>
                        <button
                            class="btn btn-warning btn-xs btn-edit-kategori"
                            data-id="{{ $item->id }}"
                            data-nama="{{ $item->nama }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditKategori">
                            <i class="fa-solid fa-pen"></i>
                        </button>

                        <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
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

<div class="modal fade" id="modalTambahKategori" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('kategori.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-3 col-form-label text-sm-end form-label">Kategori</label>
                    <div class="col-sm-7">
                        <input type="text" name="nama" class="form-control" required autofocus>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <button type="button" class="btn btn-warning btn-sm text-white" data-bs-dismiss="modal"><i class="fa-solid fa-circle-xmark"></i> Batal</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEditKategori" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" class="modal-content" id="formEditKategori">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 align-items-center">
                    <label class="col-sm-3 col-form-label text-sm-end form-label">Kategori</label>
                    <div class="col-sm-7">
                        <input type="text" name="nama" id="edit_nama" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <button type="button" class="btn btn-warning btn-sm text-white" data-bs-dismiss="modal"><i class="fa-solid fa-circle-xmark"></i> Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '.btn-edit-kategori', function () {
        const id = $(this).data('id');
        const nama = $(this).data('nama');

        $('#edit_nama').val(nama);
        $('#formEditKategori').attr('action', `{{ url('kategori') }}/${id}`);
    });
</script>
@endpush
