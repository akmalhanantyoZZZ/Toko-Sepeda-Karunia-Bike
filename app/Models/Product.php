<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * @var array<string, string>
     */
    public const KATEGORI_SEPEDA = [
        'mtb' => 'MTB',
        'road_bike' => 'Road Bike',
        'folding_bike' => 'Sepeda Lipat',
        'sepeda_anak' => 'Sepeda Anak',
        'sepeda_listrik' => 'Listrik',
        'sepeda_tidak_utuh' => 'Sepeda Tidak Utuh',
    ];

    /**
     * @var array<string, string>
     */
    public const KATEGORI_AKSESORI = [
        'helm' => 'Helm',
        'lampu' => 'Lampu',
        'gembok' => 'Gembok',
        'pompa' => 'Pompa',
        'sarung_tangan' => 'Sarung Tangan',
        'botol_minum' => 'Botol Minum',
        'sparepart' => 'Sparepart',
        'aksesoris' => 'Aksesoris',
    ];

    protected $guarded = [];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    /**
     * Ubah teks spesifikasi (satu baris "Nama: nilai" per item) menjadi baris tabel,
     * lalu lengkapi dengan merek dan berat kalau admin belum menuliskannya.
     *
     * @return list<array{label: string|null, nilai: string}>
     */
    public function daftarSpesifikasi(): array
    {
        $daftar = [];

        foreach (preg_split('/\R/', (string) $this->spesifikasi) as $baris) {
            $baris = trim($baris);
            if ($baris === '') {
                continue;
            }

            [$label, $nilai] = array_pad(array_map('trim', explode(':', $baris, 2)), 2, '');
            $daftar[] = $label !== '' && $nilai !== ''
                ? ['label' => $label, 'nilai' => $nilai]
                : ['label' => null, 'nilai' => $baris];
        }

        $labelTertulis = array_map(fn (array $item): string => strtolower((string) $item['label']), $daftar);

        if ($this->merek && ! in_array('merek', $labelTertulis, true)) {
            $daftar[] = ['label' => 'Merek', 'nilai' => $this->merek];
        }

        if ($this->berat_gram && ! in_array('berat', $labelTertulis, true)) {
            $daftar[] = ['label' => 'Berat', 'nilai' => number_format($this->berat_gram, 0, ',', '.').' gram'];
        }

        return $daftar;
    }
}
