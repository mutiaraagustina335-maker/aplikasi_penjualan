<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        return view('penjualan.index', [
            'penjualan' => Penjualan::with('produk')->latest()->get(),
            'produk' => Produk::all(),
            'pageTitle' => 'Data Penjualan',
            'title' => 'Data Penjualan'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'qty' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($produk->stok < $request->qty) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $harga = $produk->harga_jual;
        $total = $harga * $request->qty;

        Penjualan::create([
            'kode_penjualan' => 'TRX' . date('YmdHis'),
            'produk_id' => $produk->id,
            'qty' => $request->qty,
            'harga' => $harga,
            'total' => $total,
            'tanggal' => $request->tanggal,
        ]);

        $produk->decrement('stok', $request->qty);

        return redirect()->route('penjualan.index')
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->produk->increment('stok', $penjualan->qty);

        $penjualan->delete();

        return redirect()->route('penjualan.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}