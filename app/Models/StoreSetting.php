<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $guarded = [];

    /**
     * Profil bawaan yang dipakai sebelum admin menyimpan pengaturan.
     *
     * @var array<string, string>
     */
    protected $attributes = [
        'nama_toko' => 'Karunia Bike Purwokerto',
        'no_wa_admin' => '+62 812-2700-4455',
        'alamat_lengkap' => 'Jl. Jenderal Sudirman No. 412, Purwokerto Timur, Jawa Tengah',
        'jam_buka' => 'Buka setiap hari 08.00–20.00 WIB',
        'emails' => '["admin@karuniabike.id"]',
    ];

    /**
     * Pengaturan toko hanya satu baris. Kalau belum ada, pakai profil bawaan.
     */
    public static function aktif(): self
    {
        return self::query()->first() ?? new self;
    }

    /**
     * Nomor WhatsApp dalam format wa.me, misalnya 6281234567890.
     */
    public function nomorWaLink(): string
    {
        $nomor = preg_replace('/\D+/', '', $this->no_wa_admin);

        return str_starts_with($nomor, '0') ? '62'.substr($nomor, 1) : $nomor;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'emails' => 'array',
        ];
    }
}
