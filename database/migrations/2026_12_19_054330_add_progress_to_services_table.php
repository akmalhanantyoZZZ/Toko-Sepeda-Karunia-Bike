<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->enum('status_servis', ['menunggu', 'dikonfirmasi', 'dikerjakan', 'selesai_servis', 'sudah_diambil', 'dibatalkan'])
                ->default('menunggu')
                ->change();

            if (! Schema::hasColumn('services', 'estimasi_selesai')) {
                $table->date('estimasi_selesai')->nullable();
            }

            if (! Schema::hasColumn('services', 'catatan_mekanik')) {
                $table->text('catatan_mekanik')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations. Isi estimasi dan catatan mekanik ikut terhapus.
     */
    public function down(): void
    {
        DB::table('services')->where('status_servis', 'dikonfirmasi')->update(['status_servis' => 'menunggu']);

        Schema::table('services', function (Blueprint $table) {
            $table->enum('status_servis', ['menunggu', 'dikerjakan', 'selesai_servis', 'sudah_diambil', 'dibatalkan'])
                ->default('menunggu')
                ->change();
            $table->dropColumn(['estimasi_selesai', 'catatan_mekanik']);
        });
    }
};
