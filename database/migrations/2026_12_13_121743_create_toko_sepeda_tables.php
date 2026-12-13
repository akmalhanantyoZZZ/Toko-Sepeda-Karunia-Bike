<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom role, no_wa, dan alamat di tabel users bawaan Laravel
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_wa', 20)->nullable()->after('email');
            $table->text('alamat')->nullable()->after('no_wa');
            $table->enum('role', ['admin', 'customer'])->default('customer')->after('alamat');
        });

        // 2. Tabel Produk (Sekaligus untuk unit sepeda sewa)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->enum('kategori', ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh', 'sparepart', 'aksesoris', 'helm', 'lampu']);
            $table->string('merek', 100)->nullable();
            $table->integer('harga')->default(0);
            $table->integer('stok')->default(0);
            $table->integer('berat_gram')->default(1000);
            $table->string('gambar')->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_sewa')->default(false);
            $table->integer('harga_sewa_per_hari')->default(0);
            $table->integer('stok_sewa')->default(0);
            $table->timestamps();
        });

        // 3. Tabel Pesanan Beli (Header Transaksi)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('no_wa', 20);
            $table->enum('metode_pengiriman', ['ambil_toko', 'kurir_toko', 'jne', 'jnt']);
            $table->text('alamat_pengiriman')->nullable();
            $table->text('catatan')->nullable();
            $table->integer('ongkir')->default(0);
            $table->integer('total_harga');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->enum('status_pembayaran', ['menunggu', 'lunas', 'kedaluwarsa'])->default('menunggu');
            $table->timestamp('waktu_bayar')->nullable();
            $table->enum('status_pesanan', ['menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_konfirmasi');
            $table->timestamps();
        });

        // 4. Tabel Detail Barang yang Dibeli
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->integer('qty');
            $table->integer('harga_satuan');
            $table->timestamps();
        });

        // 5. Tabel Sewa Sepeda
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sewa', 30)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('no_wa', 20);
            $table->date('tanggal_mulai');
            $table->integer('durasi_hari');
            $table->integer('total_harga');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->enum('status_pembayaran', ['menunggu', 'lunas', 'kedaluwarsa'])->default('menunggu');
            $table->timestamp('waktu_bayar')->nullable();
            $table->enum('status_sewa', ['menunggu_bayar', 'siap_diambil', 'sedang_disewa', 'selesai', 'dibatalkan'])->default('menunggu_bayar');
            $table->timestamps();
        });

        // 6. Tabel Booking Servis
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('kode_servis', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama_pelanggan');
            $table->string('no_wa', 20);
            $table->string('jenis_sepeda');
            $table->text('keluhan');
            $table->date('tanggal_booking');
            $table->integer('estimasi_biaya')->default(0);
            $table->enum('status_pembayaran', ['belum_lunas', 'lunas_di_toko'])->default('belum_lunas');
            $table->enum('status_servis', ['menunggu', 'dikerjakan', 'selesai_servis', 'sudah_diambil', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('rentals');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_wa', 'alamat', 'role']);
        });
    }
};