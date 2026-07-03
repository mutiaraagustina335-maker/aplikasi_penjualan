<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'kode_penjualan',
        'produk_id',
        'qty',
        'harga',
        'total',
        'tanggal'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}