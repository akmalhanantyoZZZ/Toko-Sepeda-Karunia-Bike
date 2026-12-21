<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderSuccessPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_success_page_shows_the_order_time_in_wib(): void
    {
        $this->travelTo(Carbon::parse('2026-12-21 04:44:00', 'UTC'));
        $order = $this->createOrder();

        $this->actingAs($order->user)
            ->get(route('checkout.berhasil', $order->kode_order))
            ->assertOk()
            ->assertSee('11:44 WIB');
    }

    public function test_total_is_only_called_paid_after_the_payment_is_confirmed(): void
    {
        $order = $this->createOrder();
        $this->actingAs($order->user);

        $this->get(route('checkout.berhasil', $order->kode_order))
            ->assertSee('Total yang Harus Dibayar')
            ->assertDontSee('Total Dibayar');

        $order->update(['status_pembayaran' => 'lunas']);

        $this->get(route('checkout.berhasil', $order->kode_order))
            ->assertSee('Total Dibayar')
            ->assertDontSee('Total yang Harus Dibayar');
    }

    public function test_cancelled_order_is_not_called_successful(): void
    {
        $order = $this->createOrder(['status_pesanan' => 'dibatalkan']);
        $this->actingAs($order->user);

        $this->get(route('checkout.berhasil', $order->kode_order))
            ->assertSee(['Pesanan Dibatalkan', 'Total Pesanan'])
            ->assertDontSeeText(['Berhasil', 'Total yang Harus Dibayar']);

        $order->update(['status_pembayaran' => 'lunas']);

        $this->get(route('checkout.berhasil', $order->kode_order))
            ->assertSee(['Pesanan Dibatalkan', 'Total Dibayar'])
            ->assertDontSeeText('Berhasil');
    }

    public function test_guest_must_sign_in_to_open_success_pages(): void
    {
        $order = $this->createOrder();

        $this->get(route('checkout.berhasil', $order->kode_order))->assertRedirectToRoute('login');
        $this->get(route('sewa.berhasil', 'SW-TES01'))->assertRedirectToRoute('login');
    }

    public function test_other_customer_cannot_open_the_success_page(): void
    {
        $order = $this->createOrder();

        $this->actingAs($this->createUser('lain@example.test'))
            ->get(route('checkout.berhasil', $order->kode_order))
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrder(array $attributes = []): Order
    {
        return Order::query()->create([
            'kode_order' => 'BL-TES01',
            'user_id' => $this->createUser('pembeli@example.test')->id,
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
