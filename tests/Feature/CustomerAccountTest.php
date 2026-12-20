<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = $this->createCustomer('Rizky Pratama', 'pelanggan@example.test');
    }

    public function test_guest_has_to_log_in_first(): void
    {
        $this->get(route('akun.index'))->assertRedirect(route('login'));
    }

    public function test_account_page_shows_only_the_customers_own_history(): void
    {
        $this->createHistory($this->customer, 'A');
        $this->createHistory($this->createCustomer('Orang Lain', 'lain@example.test'), 'B');

        $this->actingAs($this->customer)
            ->get(route('akun.index'))
            ->assertOk()
            ->assertSee(['Rizky Pratama', 'pelanggan@example.test', '3 Aktivitas'])
            ->assertSee(['BL-TES-A', 'Diproses', 'SW-TES-A', 'Sewa Polygon Xtrada 7', '12 Des – 15 Des 2026 (3 hari)', 'SV-TES-A', 'Sedang Dikerjakan', 'Lacak Progres'])
            ->assertSee(route('cek-status', ['kode' => 'BL-TES-A']), false)
            ->assertDontSee(['BL-TES-B', 'SW-TES-B', 'SV-TES-B']);
    }

    public function test_account_menu_links_to_the_history_and_logout(): void
    {
        $this->get(route('beranda'))->assertOk()->assertDontSee('Riwayat Saya');

        $this->actingAs($this->customer)
            ->get(route('beranda'))
            ->assertSee(['href="'.route('akun.index').'"', 'Riwayat Saya', 'action="'.route('logout').'"', 'Keluar'], false);
    }

    public function test_account_page_says_so_when_there_is_no_history(): void
    {
        $this->actingAs($this->customer)
            ->get(route('akun.index'))
            ->assertOk()
            ->assertSee(['0 Aktivitas', 'Belum ada riwayat']);
    }

    public function test_whatsapp_number_can_be_saved(): void
    {
        $this->actingAs($this->customer)
            ->put(route('akun.update-no-wa'), ['no_wa' => '0857-2910-1122'])
            ->assertRedirectToRoute('akun.index')
            ->assertSessionHas('success');

        $this->assertSame('0857-2910-1122', $this->customer->refresh()->no_wa);
    }

    #[DataProvider('invalidNumbers')]
    public function test_invalid_whatsapp_number_is_rejected(string $nomor): void
    {
        $this->actingAs($this->customer)
            ->put(route('akun.update-no-wa'), ['no_wa' => $nomor])
            ->assertSessionHasErrors('no_wa');

        $this->assertNull($this->customer->refresh()->no_wa);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidNumbers(): array
    {
        return [
            'kosong' => [''],
            'huruf' => ['nomor saya'],
            'terlalu pendek' => ['0812'],
            'terlalu panjang' => ['081234567890123456789'],
        ];
    }

    private function createCustomer(string $name, string $email): User
    {
        return User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }

    private function createHistory(User $user, string $akhiran): void
    {
        $product = Product::query()->create(['nama_produk' => 'Polygon Xtrada 7', 'kategori' => 'mtb', 'harga' => 7000000, 'is_sewa' => true]);

        $order = Order::query()->create([
            'kode_order' => "BL-TES-{$akhiran}",
            'user_id' => $user->id,
            'no_wa' => '081234567890',
            'metode_pengiriman' => 'ambil_toko',
            'total_harga' => 7000000,
            'metode_pembayaran' => 'QRIS',
            'status_pesanan' => 'diproses',
        ]);
        $order->items()->create(['product_id' => $product->id, 'qty' => 1, 'harga_satuan' => 7000000]);

        Rental::query()->create([
            'kode_sewa' => "SW-TES-{$akhiran}",
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_wa' => '081234567890',
            'tanggal_mulai' => '2026-12-12',
            'durasi_hari' => 3,
            'total_harga' => 150000,
            'status_sewa' => 'siap_diambil',
        ]);

        Service::query()->create([
            'kode_servis' => "SV-TES-{$akhiran}",
            'user_id' => $user->id,
            'nama_pelanggan' => $user->name,
            'no_wa' => '081234567890',
            'jenis_sepeda' => 'Polygon Xtrada 7',
            'keluhan' => 'Rantai bunyi',
            'tanggal_booking' => '2026-12-07',
            'estimasi_biaya' => 85000,
            'status_servis' => 'dikerjakan',
        ]);
    }
}
