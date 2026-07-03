<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $totalNilaiStok = Produk::selectRaw('COALESCE(SUM(stok * harga_jual), 0) as total')->value('total');
        $produkTerbaru = Produk::with('kategori')->latest()->limit(5)->get();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'pageTitle' => 'Dashboard',
            'totalKategori' => $totalKategori,
            'totalProduk' => $totalProduk,
            'totalStok' => $totalStok,
            'totalNilaiStok' => $totalNilaiStok,
            'produkTerbaru' => $produkTerbaru,
        ]);
    }
}
