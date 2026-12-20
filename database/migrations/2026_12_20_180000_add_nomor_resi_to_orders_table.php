<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('nomor_resi', 120)->nullable()->after('status_pesanan');
        });
    }

    /**
     * Reverse the migrations. Nomor resi yang tersimpan ikut terhapus.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('nomor_resi');
        });
    }
};
