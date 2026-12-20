<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * @var array<string, string>
     */
    public const LABEL_STATUS = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pembayaran di website hanya untuk transaksi berjalan yang belum dibayar dan tidak memilih bayar di toko.
     */
    public function bisaDibayarOnline(): bool
    {
        return $this->status_pembayaran === 'menunggu'
            && $this->status_pesanan !== 'dibatalkan'
            && $this->metode_pembayaran !== 'Bayar di Toko';
    }
}
