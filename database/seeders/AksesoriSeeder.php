<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class AksesoriSeeder extends Seeder
{
    /**
     * Isi contoh aksesori. Aman dijalankan ulang: produk yang sudah ada tidak diubah.
     */
    public function run(): void
    {
        Product::query()->firstOrCreate(['nama_produk' => 'Helm Pacific'], [
            'kategori' => 'helm',
            'merek' => 'Pacific',
            'harga' => 275000,
            'stok' => 5,
            'berat_gram' => 300,
            'deskripsi' => 'Helm sepeda ringan dengan ventilasi udara, cocok untuk harian maupun gowes santai.',
        ]);
    }
}
