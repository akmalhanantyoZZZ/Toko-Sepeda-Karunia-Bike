<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_second_order_does_not_repeat_the_district_and_city(): void
    {
        $customer = User::query()->create([
            'name' => 'Rizky Pratama',
            'email' => 'pelanggan@example.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
        $product = Product::query()->create(['nama_produk' => 'Helm Pacific', 'kategori' => 'helm', 'harga' => 385000, 'stok' => 5]);
        $this->actingAs($customer);

        foreach (range(1, 2) as $pesananKe) {
            $this->post(route('keranjang.tambah', $product), ['qty' => 1]);
            $this->post(route('keranjang.checkout'), [
                'no_wa' => '081234567890',
                'delivery' => 'ship',
                'courier' => 'jne',
                'kota' => 'Kab. Banyumas',
                'kecamatan' => 'Purwokerto Timur',
                'alamat_jalan' => $customer->refresh()->alamat ?? 'Jl. Kenanga No. 5',
                'metode_pembayaran' => 'QRIS',
            ])->assertSessionHasNoErrors();
        }

        $this->assertSame('Jl. Kenanga No. 5', $customer->refresh()->alamat);
        $this->assertSame(
            array_fill(0, 2, 'Jl. Kenanga No. 5, Purwokerto Timur, Kab. Banyumas'),
            Order::query()->pluck('alamat_pengiriman')->all(),
        );
    }
}
