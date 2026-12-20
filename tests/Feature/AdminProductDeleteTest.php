<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProductDeleteTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::query()->create([
            'name' => 'Owner Toko',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $this->product = Product::query()->create(['nama_produk' => 'Polygon Xtrada 7', 'kategori' => 'mtb', 'harga' => 7000000, 'stok' => 2]);
    }

    public function test_product_without_transactions_can_be_deleted(): void
    {
        $this->actingAs($this->admin)
            ->delete(route('admin.produk.destroy', $this->product))
            ->assertRedirectToRoute('admin.produk.index')
            ->assertSessionHas('success');

        $this->assertModelMissing($this->product);
    }

    public function test_ordered_product_is_kept_together_with_the_order_contents(): void
    {
        $order = Order::query()->create([
            'kode_order' => 'BL-ASLI1',
            'user_id' => $this->admin->id,
            'no_wa' => '085700001111',
            'metode_pengiriman' => 'ambil_toko',
            'total_harga' => 7000000,
        ]);
        $item = $order->items()->create(['product_id' => $this->product->id, 'qty' => 1, 'harga_satuan' => 7000000]);

        $this->actingAs($this->admin)
            ->followingRedirects()
            ->delete(route('admin.produk.destroy', $this->product))
            ->assertSee('Polygon Xtrada 7 tidak bisa dihapus');

        $this->assertModelExists($this->product);
        $this->assertModelExists($item);
    }

    public function test_rented_product_is_kept_together_with_the_rental(): void
    {
        $rental = Rental::query()->create([
            'kode_sewa' => 'SW-ASLI1',
            'user_id' => $this->admin->id,
            'product_id' => $this->product->id,
            'no_wa' => '085700001111',
            'tanggal_mulai' => '2026-12-21',
            'durasi_hari' => 2,
            'total_harga' => 100000,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.produk.destroy', $this->product))
            ->assertSessionHas('error');

        $this->assertModelExists($this->product);
        $this->assertModelExists($rental);
    }
}
