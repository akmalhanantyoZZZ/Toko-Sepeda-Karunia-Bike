<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const KATEGORI_LAMA = ['mtb', 'road_bike', 'folding_bike', 'sepeda_tidak_utuh', 'sparepart', 'aksesoris', 'helm', 'lampu'];

    private const SEPEDA_BARU = ['sepeda_anak', 'sepeda_listrik'];

    private const AKSESORI_BARU = ['gembok', 'pompa', 'sarung_tangan', 'botol_minum'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('kategori', [...self::KATEGORI_LAMA, ...self::SEPEDA_BARU, ...self::AKSESORI_BARU])->change();
        });
    }

    /**
     * Reverse the migrations. Produk berkategori baru dipindah ke MTB atau Aksesoris.
     */
    public function down(): void
    {
        DB::table('products')->whereIn('kategori', self::SEPEDA_BARU)->update(['kategori' => 'mtb']);
        DB::table('products')->whereIn('kategori', self::AKSESORI_BARU)->update(['kategori' => 'aksesoris']);

        Schema::table('products', function (Blueprint $table) {
            $table->enum('kategori', self::KATEGORI_LAMA)->change();
        });
    }
};
