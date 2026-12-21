<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin / Owner
        User::create([
            'name' => 'Owner Toko',
            'email' => 'admin@toko.com',
            'password' => bcrypt('password'),
            'no_wa' => '081227004455',
            'role' => 'admin',
        ]);

        // 2. Akun Pelanggan Dummy
        User::create([
            'name' => 'Rizky Pratama',
            'email' => 'user@toko.com',
            'password' => bcrypt('password'),
            'no_wa' => '081234567890',
            'alamat' => 'Jl. Jenderal Soedirman No. 10, Purwokerto',
            'role' => 'customer',
        ]);

        // 3. Contoh Produk Awal (Sekaligus unit sewa)
        Product::create([
            'nama_produk' => 'Polygon Xtrada 6',
            'kategori' => 'mtb',
            'harga' => 6500000,
            'stok' => 5,
            'berat_gram' => 14000,
            'deskripsi' => 'Sepeda gunung siap jalur tanah maupun aspal.',
            'is_sewa' => true,
            'harga_sewa_per_hari' => 75000,
            'stok_sewa' => 3,
        ]);

        // 4. Contoh Produk Aksesori
        $this->call(AksesoriSeeder::class);
    }
}
