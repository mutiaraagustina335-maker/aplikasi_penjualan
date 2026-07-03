<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kode',
        'nama',
        'kategori_id',
        'merk',
        'harga_beli',
        'harga_jual',
        'diskon',
        'stok',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
    public function penjualans()
{
    return $this->hasMany(Penjualan::class);
}
}
