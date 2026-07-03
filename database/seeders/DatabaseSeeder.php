<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('12345678'),
            ]
        );

        $makanan = Kategori::firstOrCreate(['nama' => 'Makanan']);
        $minuman = Kategori::firstOrCreate(['nama' => 'Minuman']);

        Produk::firstOrCreate(
            ['kode' => 'PRD001'],
            [
                'nama' => 'Roti Coklat',
                'kategori_id' => $makanan->id,
                'merk' => 'Sari Roti',
                'harga_beli' => 4000,
                'harga_jual' => 6000,
                'diskon' => 0,
                'stok' => 20,
            ]
        );

        Produk::firstOrCreate(
            ['kode' => 'PRD002'],
            [
                'nama' => 'Air Mineral',
                'kategori_id' => $minuman->id,
                'merk' => 'Aqua',
                'harga_beli' => 3000,
                'harga_jual' => 5000,
                'diskon' => 0,
                'stok' => 30,
            ]
        );
    }
}
