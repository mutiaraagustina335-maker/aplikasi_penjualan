@extends('layouts.app')

@section('content')
<div class="card-panel">
    <div class="mb-3">
        <button class="btn btn-success btn-xs" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
            <i class="fa-solid fa-circle-plus"></i> Tambah
        </button>
        <button class="btn btn-danger btn-xs" onclick="alert('Checklist produk dulu. Fitur hapus banyak bisa ditambahkan setelah ini.')">
            <i class="fa-solid fa-trash"></i> Hapus
        </button>
        <button class="btn btn-info btn-xs text-white" onclick="alert('Fitur cetak barcode butuh library tambahan seperti picqer/php-barcode-generator.')">
            <i class="fa-solid fa-barcode"></i> Cetak Barcode
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover datatable align-middle">
            <thead>
            <tr>
                <th width="40"><input type="checkbox" id="checkAll"></th>
                <th width="60">No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Merk</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Diskon</th>
                <th>Stok</th>
                <th width="120"><i class="fa-solid fa-gear"></i></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($produk as $item)
                <tr>
                    <td><input type="checkbox" class="checkItem"></td>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>{{ $item->merk ?? '-' }}</td>
                    <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                    <td>{{ $item->diskon }}%</td>
                    <td>{{ $item->stok }}</td>
                    <td>
                        <button
                            class="btn btn-warning btn-xs btn-edit-produk"
                            data-id="{{ $item->id }}"
                            data-kode="{{ $item->kode }}"
                            data-nama="{{ $item->nama }}"
                            data-kategori_id="{{ $item->kategori_id }}"
                            data-merk="{{ $item->merk }}"
                            data-harga_beli="{{ $item->harga_beli }}"
                            data-harga_jual="{{ $item->harga_jual }}"
                            data-diskon="{{ $item->diskon }}"
                            data-stok="{{ $item->stok }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalEditProduk">
                            <i class="fa-solid fa-pen"></i>
                        </button>

                        <form action="{{ route('produk.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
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

<div class="modal fade" id="modalTambahProduk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('produk.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('produk.partials.form', ['prefix' => 'tambah', 'produkItem' => null])
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary btn-sm"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                <button type="button" class="btn btn-warning btn-sm text-white" data-bs-dismiss="modal"><i class="fa-solid fa-circle-xmark"></i> Batal</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalEditProduk" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="POST" class="modal-content" id="formEditProduk">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @include('produk.partials.form', ['prefix' => 'edit', 'produkItem' => null])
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
    $('#checkAll').on('change', function () {
        $('.checkItem').prop('checked', this.checked);
    });

    $(document).on('click', '.btn-edit-produk', function () {
        const id = $(this).data('id');

        $('#edit_kode').val($(this).data('kode'));
        $('#edit_nama').val($(this).data('nama'));
        $('#edit_kategori_id').val($(this).data('kategori_id'));
        $('#edit_merk').val($(this).data('merk'));
        $('#edit_harga_beli').val($(this).data('harga_beli'));
        $('#edit_harga_jual').val($(this).data('harga_jual'));
        $('#edit_diskon').val($(this).data('diskon'));
        $('#edit_stok').val($(this).data('stok'));

        $('#formEditProduk').attr('action', `{{ url('produk') }}/${id}`);
    });
</script>
@endpush
