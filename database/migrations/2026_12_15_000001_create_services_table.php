<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('kode_servis', 30)->unique();
                $table->string('nama_pelanggan', 120);
                $table->string('no_wa', 30);
                $table->string('jenis_sepeda', 120);
                $table->text('keluhan');
                $table->date('tanggal_booking');
                $table->date('estimasi_selesai')->nullable();
                $table->unsignedBigInteger('estimasi_biaya')->default(0);
                $table->text('catatan_mekanik')->nullable();
                $table->string('status_pembayaran', 30)->default('belum_lunas');
                $table->string('status_servis', 30)->default('antrean_masuk');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};