<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Kode</label>
    <div class="col-sm-7">
        <input type="text" name="kode" id="{{ $prefix }}_kode" class="form-control" required>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Nama</label>
    <div class="col-sm-7">
        <input type="text" name="nama" id="{{ $prefix }}_nama" class="form-control" required>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Kategori</label>
    <div class="col-sm-7">
        <select name="kategori_id" id="{{ $prefix }}_kategori_id" class="form-select" required>
            <option value="">Pilih Kategori</option>
            @foreach ($kategori as $kat)
                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Merk</label>
    <div class="col-sm-7">
        <input type="text" name="merk" id="{{ $prefix }}_merk" class="form-control">
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Harga Beli</label>
    <div class="col-sm-7">
        <input type="number" name="harga_beli" id="{{ $prefix }}_harga_beli" class="form-control" min="0" step="0.01" required>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Harga Jual</label>
    <div class="col-sm-7">
        <input type="number" name="harga_jual" id="{{ $prefix }}_harga_jual" class="form-control" min="0" step="0.01" required>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Diskon</label>
    <div class="col-sm-7">
        <input type="number" name="diskon" id="{{ $prefix }}_diskon" class="form-control" value="0" min="0" max="100" required>
    </div>
</div>

<div class="row mb-3 align-items-center">
    <label class="col-sm-3 col-form-label text-sm-end form-label">Stok</label>
    <div class="col-sm-7">
        <input type="number" name="stok" id="{{ $prefix }}_stok" class="form-control" value="0" min="0" required>
    </div>
</div>
