<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_list_shows_stored_orders(): void
    {
        $this->createOrder('BL-ASLI1', 'Budi Santoso');

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.index'))
            ->assertOk()
            ->assertSee(['BL-ASLI1', 'Budi Santoso', 'Helm Pacific (x2)', 'Rp 785.000'])
            ->assertSee(route('admin.pesanan-beli.show', 'BL-ASLI1'), false)
            ->assertDontSee('BL-0021');
    }

    public function test_order_list_can_be_searched_and_filtered(): void
    {
        $this->createOrder('BL-ASLI1', 'Budi Santoso');
        $this->createOrder('BL-ASLI2', 'Siti Rahma', ['status_pesanan' => 'dikirim']);

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.index', ['q' => 'budi']))
            ->assertSee('BL-ASLI1')
            ->assertDontSee('BL-ASLI2');

        $this->get(route('admin.pesanan-beli.index', ['status' => 'dikirim']))
            ->assertSee('BL-ASLI2')
            ->assertDontSee('BL-ASLI1');
    }

    public function test_order_list_says_so_when_empty(): void
    {
        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.index'))
            ->assertOk()
            ->assertSee('Belum ada pesanan beli.');
    }

    private function createUser(string $name, string $role): User
    {
        return User::query()->create([
            'name' => $name,
            'email' => uniqid($role).'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrder(string $kode, string $customerName, array $attributes = []): Order
    {
        $product = Product::query()->create(['nama_produk' => 'Helm Pacific', 'kategori' => 'helm', 'harga' => 385000, 'stok' => 5]);

        $order = Order::query()->create([
            'kode_order' => $kode,
            'user_id' => $this->createUser($customerName, 'customer')->id,
            'no_wa' => '085700001111',
            'metode_pengiriman' => 'kurir_toko',
            'alamat_pengiriman' => 'Jl. Kenanga No. 5, Purwokerto',
            'ongkir' => 15000,
            'total_harga' => 785000,
            'metode_pembayaran' => 'QRIS',
            ...$attributes,
        ]);
        $order->items()->create(['product_id' => $product->id, 'qty' => 2, 'harga_satuan' => 385000]);

        return $order;
    }
}
