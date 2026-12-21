<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WhatsappNumberTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('nomorSalah')]
    public function test_customer_forms_reject_a_wrong_number(string $nomor): void
    {
        foreach ($this->formulir($nomor) as $namaRoute => $data) {
            $this->post(route($namaRoute), $data)->assertSessionHasErrors([
                'no_wa' => 'Nomor WhatsApp belum benar. Contoh: 0812-3456-7890.',
            ]);
        }

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('rentals', 0);
        $this->assertDatabaseCount('services', 0);
    }

    #[DataProvider('nomorBenar')]
    public function test_customer_forms_accept_the_usual_ways_to_write_a_number(string $nomor): void
    {
        foreach ($this->formulir($nomor) as $namaRoute => $data) {
            $this->post(route($namaRoute), $data)->assertSessionHasNoErrors();
        }

        $this->assertDatabaseHas('orders', ['no_wa' => $nomor]);
        $this->assertDatabaseHas('rentals', ['no_wa' => $nomor]);
        $this->assertDatabaseHas('services', ['no_wa' => $nomor]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function nomorSalah(): array
    {
        return [
            'huruf' => ['abc'],
            'tanda strip' => ['-'],
            'terlalu pendek' => ['0812'],
            'bukan nomor ponsel' => ['0000000000'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function nomorBenar(): array
    {
        return [
            'angka saja' => ['081234567890'],
            'memakai strip' => ['0812-3456-7890'],
            'memakai kode negara' => ['+62 812-3456-7890'],
        ];
    }

    /**
     * Masuk sebagai pelanggan dan siapkan isian checkout, sewa, dan servis dengan nomor yang sama.
     *
     * @return array<string, array<string, mixed>>
     */
    private function formulir(string $nomor): array
    {
        $customer = User::query()->create([
            'name' => 'Rizky Pratama',
            'email' => 'pelanggan@example.test',
            'password' => Hash::make('password'),
        ]);
        $product = Product::query()->create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
            'is_sewa' => true,
            'harga_sewa_per_hari' => 50000,
            'stok_sewa' => 2,
        ]);
        $this->actingAs($customer)->post(route('keranjang.tambah', $product), ['qty' => 1]);

        return [
            'keranjang.checkout' => ['no_wa' => $nomor, 'delivery' => 'pickup', 'metode_pembayaran' => 'QRIS'],
            'sewa.store' => [
                'product_id' => $product->id,
                'nama_lengkap' => $customer->name,
                'no_wa' => $nomor,
                'tanggal_mulai' => today()->toDateString(),
                'durasi_hari' => 1,
                'metode_pembayaran' => 'QRIS',
            ],
            'servis.store' => [
                'nama_pelanggan' => $customer->name,
                'no_wa' => $nomor,
                'jenis_sepeda' => 'Polygon Xtrada 7',
                'tanggal_booking' => today()->toDateString(),
                'keluhan' => 'Rem belakang berdecit',
            ],
        ];
    }
}
