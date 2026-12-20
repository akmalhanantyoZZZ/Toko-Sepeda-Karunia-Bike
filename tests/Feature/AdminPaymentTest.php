<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->createUser('Owner Toko', 'admin');
        $this->customer = $this->createUser('Rizky Pratama', 'customer');
    }

    public function test_payment_page_totals_each_status_from_orders_and_rentals(): void
    {
        $this->createOrder('BL-LUNAS', 7000000, 'lunas');
        $this->createRental('SW-LUNAS', 150000, 'lunas');
        $this->createOrder('BL-TUNGGU', 1450000, 'menunggu');
        $this->createRental('SW-GAGAL', 385000, 'kedaluwarsa');

        $this->actingAs($this->admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertViewHas('ringkasan', ['lunas' => 7150000, 'menunggu' => 1450000, 'kedaluwarsa' => 385000])
            ->assertSeeInOrder(['Total Masuk', 'Rp 7.150.000', 'Menunggu Pembayaran', 'Rp 1.450.000', 'Gagal / Kedaluwarsa', 'Rp 385.000'])
            ->assertSee(['BL-LUNAS', 'SW-LUNAS', 'BL-TUNGGU', 'SW-GAGAL', 'Beli Sepeda & Aksesori', 'Sewa Sepeda', 'Rizky Pratama']);
    }

    public function test_payment_page_says_so_when_there_are_no_transactions(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSee('Belum ada transaksi pembayaran.');
    }

    public function test_older_transactions_are_reachable_on_the_next_page(): void
    {
        $this->createOrder('BL-PALINGLAMA', 1000, 'menunggu', now()->subYear());
        foreach (range(1, 20) as $nomor) {
            $this->createOrder("BL-BARU{$nomor}", 1000, 'menunggu');
        }

        $this->actingAs($this->admin)->get(route('admin.pembayaran.index'))->assertDontSee('BL-PALINGLAMA');
        $this->get(route('admin.pembayaran.index', ['page' => 2]))->assertSee('BL-PALINGLAMA');
    }

    public function test_confirmed_order_payment_is_stored_and_shown_to_the_customer(): void
    {
        $this->freezeSecond();
        $order = $this->createOrder('BL-0021', 7250000, 'menunggu');

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'BL-0021'), ['status_pembayaran' => 'lunas'])
            ->assertRedirect(route('admin.pembayaran.index'))
            ->assertSessionHas('success', 'Pembayaran BL-0021 ditandai lunas.');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status_pembayaran' => 'lunas', 'waktu_bayar' => now()->toDateTimeString()]);

        $this->get(route('cek-status', ['kode' => 'BL-0021']))->assertDontSee('Menunggu Pembayaran');
    }

    public function test_confirmed_rental_payment_is_stored(): void
    {
        $rental = $this->createRental('SW-0012', 150000, 'menunggu');

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'SW-0012'), ['status_pembayaran' => 'lunas']);

        $this->assertSame('lunas', $rental->refresh()->status_pembayaran);
        $this->assertNotNull($rental->waktu_bayar);
    }

    public function test_wrong_confirmation_can_be_undone(): void
    {
        $order = $this->createOrder('BL-0021', 7250000, 'lunas');

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'BL-0021'), ['status_pembayaran' => 'menunggu']);

        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);
        $this->assertNull($order->waktu_bayar);
    }

    public function test_cancelled_transactions_cannot_be_paid_and_are_left_out_of_the_totals(): void
    {
        $order = $this->createOrder('BL-BATAL', 7250000, 'menunggu');
        $order->update(['status_pesanan' => 'dibatalkan']);
        $this->createRental('SW-BATAL', 150000, 'lunas')->update(['status_sewa' => 'dibatalkan']);

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'BL-BATAL'), ['status_pembayaran' => 'lunas'])
            ->assertSessionHas('error');
        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);

        $this->get(route('admin.pembayaran.index'))
            ->assertSeeInOrder(['Total Masuk', 'Rp 0', 'Menunggu Pembayaran', 'Rp 0', 'Gagal / Kedaluwarsa', 'Rp 7.400.000'])
            ->assertSee(['BL-BATAL', 'SW-BATAL', 'Dibatalkan'])
            ->assertDontSee('Tandai Lunas');
        $this->assertStringContainsString('Dibatalkan', $this->get(route('admin.pembayaran.export-csv'))->streamedContent());
    }

    public function test_confirming_twice_keeps_the_first_payment_time(): void
    {
        $order = $this->createOrder('BL-0021', 7250000, 'lunas');
        $waktuPertama = now()->subDay()->startOfSecond()->toDateTimeString();
        $order->update(['waktu_bayar' => $waktuPertama]);

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'BL-0021'), ['status_pembayaran' => 'lunas']);

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'waktu_bayar' => $waktuPertama]);
    }

    public function test_unknown_status_and_unknown_code_are_rejected(): void
    {
        $order = $this->createOrder('BL-0021', 7250000, 'menunggu');

        $this->actingAs($this->admin)
            ->put(route('admin.pembayaran.update-status', 'BL-0021'), ['status_pembayaran' => 'gratis'])
            ->assertSessionHasErrors('status_pembayaran');
        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);

        $this->put(route('admin.pembayaran.update-status', 'NGAWUR-99'), ['status_pembayaran' => 'lunas'])->assertNotFound();
    }

    public function test_csv_contains_every_transaction_and_neutralises_formulas(): void
    {
        $this->customer->update(['name' => '=HYPERLINK("http://contoh.test")']);
        $this->createOrder('BL-0021', 7250000, 'lunas');
        $this->createRental('SW-0012', 150000, 'menunggu');

        $response = $this->actingAs($this->admin)->get(route('admin.pembayaran.export-csv'))->assertOk();
        $isi = $response->streamedContent();

        $response->assertDownload();
        $this->assertStringContainsString('BL-0021;"Beli Sepeda & Aksesori"', $isi);
        $this->assertStringContainsString(';7250000;Berhasil;', $isi);
        $this->assertStringContainsString(';150000;Menunggu;', $isi);
        $this->assertStringContainsString("'=HYPERLINK", $isi);
    }

    public function test_customer_and_guest_cannot_manage_payments(): void
    {
        $order = $this->createOrder('BL-0021', 7250000, 'menunggu');
        $url = route('admin.pembayaran.update-status', 'BL-0021');

        $this->put($url, ['status_pembayaran' => 'lunas'])->assertRedirect(route('admin.login'));
        $this->actingAs($this->customer)->put($url, ['status_pembayaran' => 'lunas'])->assertRedirect(route('admin.login'));

        $this->assertSame('menunggu', $order->refresh()->status_pembayaran);
    }

    #[DataProvider('adminPages')]
    public function test_payment_menu_opens_the_payment_page(string $routeName): void
    {
        $this->actingAs($this->admin)
            ->get(route($routeName))
            ->assertOk()
            ->assertSee('href="'.route('admin.pembayaran.index').'"', false)
            ->assertDontSee('href="'.route('cek-status').'"', false);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['admin.dashboard'],
            'servis' => ['admin.servis.index'],
            'pengaturan' => ['admin.pengaturan.index'],
        ];
    }

    private function createUser(string $name, string $role): User
    {
        return User::query()->create([
            'name' => $name,
            'email' => $role.'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    private function createOrder(string $kode, int $total, string $status, ?\DateTimeInterface $dibuat = null): Order
    {
        return Order::query()->create([
            'kode_order' => $kode,
            'user_id' => $this->customer->id,
            'no_wa' => '081234567890',
            'metode_pengiriman' => 'ambil_toko',
            'total_harga' => $total,
            'metode_pembayaran' => 'QRIS',
            'status_pembayaran' => $status,
            'created_at' => $dibuat ?? now(),
        ]);
    }

    private function createRental(string $kode, int $total, string $status): Rental
    {
        $product = Product::query()->create(['nama_produk' => 'Polygon Xtrada 7', 'kategori' => 'mtb', 'is_sewa' => true]);

        return Rental::query()->create([
            'kode_sewa' => $kode,
            'user_id' => $this->customer->id,
            'product_id' => $product->id,
            'no_wa' => '081234567890',
            'tanggal_mulai' => '2026-12-20',
            'durasi_hari' => 3,
            'total_harga' => $total,
            'metode_pembayaran' => 'Transfer Bank BCA',
            'status_pembayaran' => $status,
        ]);
    }
}
