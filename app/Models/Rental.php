<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Rental extends Model
{
    /**
     * @var array<string, string>
     */
    public const LABEL_STATUS = [
        'menunggu_bayar' => 'Menunggu Konfirmasi',
        'siap_diambil' => 'Dikonfirmasi',
        'sedang_disewa' => 'Sedang Disewa',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function jadwal(): string
    {
        $mulai = Carbon::parse($this->tanggal_mulai)->locale('id');
        $selesai = $mulai->copy()->addDays($this->durasi_hari);

        return $mulai->translatedFormat('j M').' – '.$selesai->translatedFormat('j M Y')." ({$this->durasi_hari} hari)";
    }

    /**
     * Pembayaran di website hanya untuk transaksi berjalan yang belum dibayar dan tidak memilih bayar di toko.
     */
    public function bisaDibayarOnline(): bool
    {
        return $this->status_pembayaran === 'menunggu'
            && $this->status_sewa !== 'dibatalkan'
            && $this->metode_pembayaran !== 'Bayar di Toko';
    }
}
