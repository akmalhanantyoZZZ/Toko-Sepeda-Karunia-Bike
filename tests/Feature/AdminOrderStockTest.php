<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminOrderStockTest extends TestCase
{
    use RefreshDatabase;

    private Product $product;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::query()->create([
            'name' => 'Owner Toko',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $this->product = Product::query()->create(['nama_produk' => 'Helm Pacific', 'kategori' => 'helm', 'harga' => 385000, 'stok' => 3]);
        $this->order = Order::query()->create([
            'kode_order' => 'BL-ASLI1',
            'user_id' => $admin->id,
            'no_wa' => '085700001111',
            'metode_pengiriman' => 'ambil_toko',
            'total_harga' => 770000,
            'status_pesanan' => 'menunggu_konfirmasi',
        ]);
        $this->order->items()->create(['product_id' => $this->product->id, 'qty' => 2, 'harga_satuan' => 385000]);

        $this->actingAs($admin);
    }

    public function test_cancelling_an_order_returns_the_stock_once(): void
    {
        $this->simpanStatus('Dibatalkan');
        $this->simpanStatus('Dibatalkan');

        $this->assertSame(5, $this->product->refresh()->stok);
    }

    public function test_other_status_changes_leave_the_stock_alone(): void
    {
        $this->simpanStatus('Diproses');
        $this->simpanStatus('Selesai');

        $this->assertSame(3, $this->product->refresh()->stok);
    }

    public function test_reactivating_a_cancelled_order_takes_the_stock_again(): void
    {
        $this->simpanStatus('Dibatalkan');
        $this->simpanStatus('Diproses');

        $this->assertSame(3, $this->product->refresh()->stok);
        $this->assertSame('diproses', $this->order->refresh()->status_pesanan);
    }

    public function test_cancelled_order_stays_cancelled_when_the_stock_ran_out(): void
    {
        $this->simpanStatus('Dibatalkan');
        $this->product->refresh()->update(['stok' => 1]);

        $this->simpanStatus('Diproses')->assertSessionHas('error');

        $this->assertSame(1, $this->product->refresh()->stok);
        $this->assertSame('dibatalkan', $this->order->refresh()->status_pesanan);
    }

    private function simpanStatus(string $status): TestResponse
    {
        return $this->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => $status]);
    }
}
