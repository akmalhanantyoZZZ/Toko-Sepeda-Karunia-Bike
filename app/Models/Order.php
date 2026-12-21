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

    /**
     * Dipakai juga untuk pesanan sewa.
     *
     * @var array<string, string>
     */
    public const LABEL_PEMBAYARAN = [
        'menunggu' => 'Belum Bayar',
        'lunas' => 'Lunas',
        'kedaluwarsa' => 'Kedaluwarsa',
    ];

    /**
     * Metode yang dibayar langsung ke toko atau kurir, beserta metode pengiriman yang boleh memakainya.
     *
     * @var array<string, string>
     */
    public const BAYAR_LANGSUNG = [
        'Bayar di Toko' => 'ambil_toko',
        'Bayar Saat Kurir Datang' => 'kurir_toko',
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
     * @return list<string>
     */
    public static function metodePembayaranUntuk(string $metodePengiriman): array
    {
        return ['QRIS', 'Transfer Bank BCA', ...array_keys(self::BAYAR_LANGSUNG, $metodePengiriman, true)];
    }

    /**
     * Pembayaran di website hanya untuk transaksi berjalan yang belum dibayar dan tidak memilih bayar langsung.
     */
    public function bisaDibayarOnline(): bool
    {
        return $this->status_pembayaran === 'menunggu'
            && $this->status_pesanan !== 'dibatalkan'
            && ! isset(self::BAYAR_LANGSUNG[$this->metode_pembayaran]);
    }
}
