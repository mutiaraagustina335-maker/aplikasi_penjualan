<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->latest()->get();
        $kategori = Kategori::orderBy('nama')->get();

        return view('produk.index', [
            'produk' => $produk,
            'kategori' => $kategori,
            'title' => 'Daftar Produk',
            'pageTitle' => 'Daftar Produk',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        Produk::create($request->only([
            'kode',
            'nama',
            'kategori_id',
            'merk',
            'harga_beli',
            'harga_jual',
            'diskon',
            'stok',
        ]));

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate($this->rules($produk->id), $this->messages());

        $produk->update($request->only([
            'kode',
            'nama',
            'kategori_id',
            'merk',
            'harga_beli',
            'harga_jual',
            'diskon',
            'stok',
        ]));

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function rules($id = null): array
    {
        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('produk', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'diskon' => ['required', 'integer', 'min:0', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
        ];
    }

    private function messages(): array
    {
        return [
            'kode.required' => 'Kode produk wajib diisi.',
            'kode.unique' => 'Kode produk sudah digunakan.',
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'diskon.required' => 'Diskon wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
        ];
    }
}
