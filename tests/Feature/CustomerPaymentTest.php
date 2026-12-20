<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CustomerPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = $this->createUser('pembeli@example.test');
        $this->product = Product::query()->create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
        ]);
    }

    public function test_checkout_with_qris_continues_to_the_payment_page(): void
    {
        $this->checkout('QRIS')->assertRedirectToRoute('pembayaran.show', Order::query()->sole()->kode_order);
    }

    public function test_checkout_paid_at_the_store_skips_the_payment_page(): void
    {
        $response = $this->checkout('Bayar di Toko');
        $order = Order::query()->sole();

        $response->assertRedirectToRoute('checkout.berhasil', $order->kode_order);
        $this->get(route('pembayaran.show', $order->kode_order))->assertRedirectToRoute('checkout.berhasil', $order->kode_order);
        $this->get(route('checkout.berhasil', $order->kode_order))->assertDontSee('Bayar Sekarang');
    }

    public function test_payment_page_shows_the_bill_and_says_it_is_a_simulation(): void
    {
        $order = $this->createOrder(['metode_pembayaran' => 'Transfer Bank BCA']);

        $this->actingAs($this->customer)
            ->get(route('pembayaran.show', $order->kode_order))
            ->assertOk()
            ->assertSee(['Rp 5.000.000', 'BL-TES01', 'Halaman ini hanya simulasi.', 'Virtual Account', 'Simulasi Pembayaran Sukses'])
            ->assertSeeInOrder(['value="va"', 'checked', 'value="gopay"'], false);
    }

    public function test_paying_an_order_marks_it_paid_and_stores_the_chosen_method(): void
    {
        $this->freezeSecond();
        $order = $this->createOrder();

        $this->actingAs($this->customer)
            ->post(route('pembayaran.bayar', $order->kode_order), ['metode' => 'gopay'])
            ->assertRedirectToRoute('checkout.berhasil', $order->kode_order);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'GoPay',
            'waktu_bayar' => now()->toDateTimeString(),
            'status_pesanan' => 'menunggu_konfirmasi',
        ]);
        $this->get(route('checkout.berhasil', $order->kode_order))
            ->assertSee(['Pembayaran Berhasil', 'Total Dibayar'])
            ->assertDontSee('Bayar Sekarang');
    }

    public function test_paying_a_rental_marks_it_paid(): void
    {
        $rental = Rental::query()->create([
            'kode_sewa' => 'SW-TES01',
            'user_id' => $this->customer->id,
            'product_id' => $this->product->id,
            'no_wa' => '081234567890',
            'tanggal_mulai' => now()->toDateString(),
            'durasi_hari' => 2,
            'total_harga' => 100000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'menunggu',
            'status_sewa' => 'menunggu_bayar',
        ]);
        $this->actingAs($this->customer);

        $this->get(route('sewa.berhasil', 'SW-TES01'))->assertSee('Bayar Sekarang');
        $this->post(route('pembayaran.bayar', 'SW-TES01'), ['metode' => 'qris'])->assertRedirectToRoute('sewa.berhasil', 'SW-TES01');

        $this->assertSame('lunas', $rental->refresh()->status_pembayaran);
        $this->assertNotNull($rental->waktu_bayar);
        $this->get(route('sewa.berhasil', 'SW-TES01'))->assertSee('Menunggu Konfirmasi')->assertDontSee('Bayar Sekarang');
    }

    /**
     * @param  array<string, string>  $attributes
     */
    #[DataProvider('transaksiTertutup')]
    public function test_closed_transactions_cannot_be_paid(array $attributes): void
    {
        $order = $this->createOrder($attributes);
        $halamanStatus = route('cek-status', ['kode' => $order->kode_order]);
        $this->actingAs($this->customer);

        $this->get(route('pembayaran.show', $order->kode_order))->assertRedirect($halamanStatus);
        $this->post(route('pembayaran.bayar', $order->kode_order), ['metode' => 'qris'])->assertRedirect($halamanStatus);
        $this->get($halamanStatus)->assertOk()->assertDontSee('Bayar Sekarang');

        $this->assertNotSame('lunas', $order->refresh()->status_pembayaran);
    }

    /**
     * @return array<string, array{array<string, string>}>
     */
    public static function transaksiTertutup(): array
    {
        return [
            'dibatalkan' => [['status_pesanan' => 'dibatalkan']],
            'kedaluwarsa' => [['status_pembayaran' => 'kedaluwarsa']],
        ];
    }

    public function test_paying_twice_keeps_the_first_payment(): void
    {
        $waktuPertama = now()->subHour()->startOfSecond()->toDateTimeString();
        $order = $this->createOrder(['status_pembayaran' => 'lunas', 'waktu_bayar' => $waktuPertama]);

        $this->actingAs($this->customer)->post(route('pembayaran.bayar', $order->kode_order), ['metode' => 'gopay']);

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'metode_pembayaran' => 'QRIS', 'waktu_bayar' => $waktuPertama]);
    }

    public function test_unknown_method_is_rejected(): void
    {
        $order = $this->createOrder();

        $this->actingAs($this->customer)
            ->post(route('pembayaran.bayar', $order->kode_order), ['metode' => 'gratis'])
            ->assertSessionHasErrors('metode');

        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);
    }

    public function test_only_the_owner_can_open_and_pay(): void
    {
        $order = $this->createOrder();
        $this->get(route('pembayaran.show', $order->kode_order))->assertRedirectToRoute('login');

        $this->actingAs($this->createUser('lain@example.test'));
        $this->get(route('pembayaran.show', $order->kode_order))->assertNotFound();
        $this->post(route('pembayaran.bayar', $order->kode_order), ['metode' => 'qris'])->assertNotFound();
        $this->post(route('cek-status.search'), ['kode' => $order->kode_order, 'no_wa' => '081234567890'])
            ->assertSee('BL-TES01')
            ->assertDontSee('Bayar Sekarang');

        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);
    }

    private function checkout(string $metode): TestResponse
    {
        $this->actingAs($this->customer)->post(route('keranjang.tambah', $this->product));

        return $this->post(route('keranjang.checkout'), [
            'no_wa' => '081234567890',
            'delivery' => 'pickup',
            'metode_pembayaran' => $metode,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrder(array $attributes = []): Order
    {
        return Order::query()->create([
            'kode_order' => 'BL-TES01',
            'user_id' => $this->customer->id,
            'no_wa' => '081234567890',
            'metode_pengiriman' => 'ambil_toko',
            'alamat_pengiriman' => 'Ambil di Toko',
            'ongkir' => 0,
            'total_harga' => 5000000,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => 'menunggu',
            'status_pesanan' => 'menunggu_konfirmasi',
            ...$attributes,
        ]);
    }

    private function createUser(string $email): User
    {
        return User::query()->create([
            'name' => 'Pembeli',
            'email' => $email,
            'password' => Hash::make('password'),
        ]);
    }
}
