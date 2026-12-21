<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductPurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_buy_now_puts_product_in_cart_and_opens_checkout(): void
    {
        $product = $this->createProduct();

        $user = User::query()->create([
            'name' => 'Pembeli',
            'email' => 'pembeli@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user)
            ->post(route('keranjang.tambah', $product), ['qty' => 2, 'aksi' => 'beli'])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas("cart.{$product->id}.qty", 2);
    }

    public function test_buying_now_again_uses_the_chosen_quantity_instead_of_adding_it(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 2)]]);

        $this->post(route('keranjang.tambah', $product), ['qty' => 1, 'aksi' => 'beli'])
            ->assertSessionHas("cart.{$product->id}.qty", 1);
    }

    public function test_guest_is_sent_to_login_with_checkout_as_the_next_page(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 1)]]);

        $this->get(route('checkout.index'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('url.intended', route('checkout.index'));
    }

    public function test_add_to_cart_stays_on_product_page_and_adds_to_existing_quantity(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 1)]]);

        $this->from(route('produk.detail', $product))
            ->post(route('keranjang.tambah', $product), ['qty' => 2])
            ->assertRedirect(route('produk.detail', $product))
            ->assertSessionHas("cart.{$product->id}.qty", 3)
            ->assertSessionHas('success', '2x Polygon Xtrada 7 ditambahkan ke keranjang');
    }

    public function test_add_to_cart_reports_only_the_quantity_that_fits_the_stock(): void
    {
        $product = $this->createProduct(['stok' => 3]);
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 2)]]);

        $this->post(route('keranjang.tambah', $product), ['qty' => 2])
            ->assertSessionHas("cart.{$product->id}.qty", 3)
            ->assertSessionHas('success', '1x Polygon Xtrada 7 ditambahkan ke keranjang');
    }

    public function test_add_to_cart_is_rejected_when_cart_already_holds_all_stock(): void
    {
        $product = $this->createProduct(['stok' => 3]);
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 3)]]);

        $this->post(route('keranjang.tambah', $product), ['qty' => 1])
            ->assertSessionHas("cart.{$product->id}.qty", 3)
            ->assertSessionHas('error')
            ->assertSessionMissing('success');
    }

    public function test_out_of_stock_product_cannot_be_bought(): void
    {
        $product = $this->createProduct(['stok' => 0]);

        $this->get(route('produk.detail', $product))
            ->assertOk()
            ->assertDontSee('Beli Sekarang')
            ->assertDontSee('Tambah ke Keranjang');

        $this->post(route('keranjang.tambah', $product), ['qty' => 1, 'aksi' => 'beli'])
            ->assertSessionHas('error')
            ->assertSessionMissing('cart');
    }

    public function test_detail_page_shows_specifications_as_rows(): void
    {
        $product = $this->createProduct([
            'merek' => 'Polygon',
            'spesifikasi' => "Frame: ALX XC Sport Alloy\r\n\r\nRasio: 1:1\r\nGaransi resmi 1 tahun\r\nCatatan <script>alert(1)</script>: aman",
        ]);

        $this->assertSame([
            ['label' => 'Frame', 'nilai' => 'ALX XC Sport Alloy'],
            ['label' => 'Rasio', 'nilai' => '1:1'],
            ['label' => null, 'nilai' => 'Garansi resmi 1 tahun'],
            ['label' => 'Catatan <script>alert(1)</script>', 'nilai' => 'aman'],
            ['label' => 'Merek', 'nilai' => 'Polygon'],
            ['label' => 'Berat', 'nilai' => '14.000 gram'],
        ], $product->daftarSpesifikasi());

        $this->get(route('produk.detail', $product))
            ->assertOk()
            ->assertSeeInOrder(['Spesifikasi Utama', 'Frame', 'ALX XC Sport Alloy', 'Garansi resmi 1 tahun', '14.000 gram'])
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_rent_link_opens_the_rental_form_with_the_same_bike(): void
    {
        $sewa = ['is_sewa' => true, 'harga_sewa_per_hari' => 50000, 'stok_sewa' => 1];
        $product = $this->createProduct(['nama_produk' => 'Pacific Noris 2', ...$sewa]);
        $this->createProduct(['nama_produk' => 'Polygon Xtrada 7', 'created_at' => now()->addMinute(), ...$sewa]);
        $url = route('sewa.index', ['produk' => $product->id]);

        $this->get(route('produk.detail', $product))->assertSee('href="'.$url.'"', false);
        $this->get($url)->assertViewHas('selectedBike', fn (Product $terpilih): bool => $terpilih->is($product));
    }

    public function test_specification_written_by_admin_replaces_the_default_row(): void
    {
        $product = $this->createProduct(['spesifikasi' => 'berat: 245 gram']);

        $this->assertSame([['label' => 'berat', 'nilai' => '245 gram']], $product->daftarSpesifikasi());
    }

    public function test_cart_shows_item_count_and_removes_item_when_reduced_to_zero(): void
    {
        $product = $this->createProduct();
        $this->withSession(['cart' => [$product->id => $this->cartItem($product, 2)]]);

        $this->get(route('keranjang.index'))
            ->assertOk()
            ->assertSee('Keranjang Belanja (2 Item)')
            ->assertSee('Rp 16.900.000');

        $this->patch(route('keranjang.update', $product->id), ['qty' => 0])
            ->assertSessionHas('cart', [])
            ->assertSessionHas('success', 'Produk dihapus dari keranjang.');

        $this->get(route('keranjang.index'))
            ->assertSee('Keranjang Belanja (0 Item)')
            ->assertSee('Keranjang belanja masih kosong');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        return Product::create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 8450000,
            'stok' => 5,
            'berat_gram' => 14000,
            'is_active' => true,
            ...$attributes,
        ]);
    }

    /**
     * @return array{product_id: int, nama_produk: string, harga: int, berat_gram: int, gambar: null, qty: int}
     */
    private function cartItem(Product $product, int $qty): array
    {
        return [
            'product_id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'harga' => $product->harga,
            'berat_gram' => $product->berat_gram,
            'gambar' => null,
            'qty' => $qty,
        ];
    }
}
