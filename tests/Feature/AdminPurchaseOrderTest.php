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

    public function test_order_list_can_be_filtered_by_date_and_shows_the_whatsapp_number(): void
    {
        $this->createOrder('BL-ASLI1', 'Budi Santoso', ['created_at' => '2026-12-19 23:30:00']);
        $this->createOrder('BL-ASLI2', 'Siti Rahma', ['created_at' => '2026-12-20 08:00:00', 'no_wa' => '085711112222']);

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.index', ['tanggal' => '2026-12-20']))
            ->assertSeeInOrder(['No. WA', 'BL-ASLI2', '085711112222'])
            ->assertDontSee('BL-ASLI1');

        $this->get(route('admin.pesanan-beli.index', ['tanggal' => 'ngawur']))
            ->assertOk()
            ->assertSee(['BL-ASLI1', 'BL-ASLI2']);
    }

    public function test_order_list_says_so_when_empty(): void
    {
        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.index'))
            ->assertOk()
            ->assertSee('Belum ada pesanan beli.');
    }

    public function test_admin_header_shows_the_signed_in_admin(): void
    {
        $this->actingAs($this->createUser('Sari Admin', 'admin'))
            ->get(route('admin.pesanan-beli.index'))
            ->assertOk()
            ->assertSee('Sari Admin')
            ->assertDontSee('Hendra Wijaya');
    }

    public function test_order_detail_shows_the_stored_order(): void
    {
        $this->createOrder('BL-ASLI1', 'Budi Santoso');

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.show', 'BL-ASLI1'))
            ->assertOk()
            ->assertSeeInOrder(['Budi Santoso', '085700001111', 'Jl. Kenanga No. 5, Purwokerto'])
            ->assertSeeInOrder(['Helm Pacific (x2)', 'Rp 770.000', 'Ongkir Kurir Toko', 'Rp 15.000', 'Rp 785.000'])
            ->assertSee('https://wa.me/6285700001111', false)
            ->assertDontSee('Polygon Xtrada 7 2026');
    }

    public function test_order_detail_shows_the_payment_and_the_customer_note(): void
    {
        $order = $this->createOrder('BL-ASLI1', 'Budi Santoso', [
            'metode_pembayaran' => 'Bayar Saat Kurir Datang',
            'catatan' => 'Tolong dirakit <b>dulu</b>',
        ]);
        $url = route('admin.pesanan-beli.show', 'BL-ASLI1');

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get($url)
            ->assertSeeInOrder(['Metode Pembayaran', 'Bayar Saat Kurir Datang', 'Status Pembayaran', 'Belum Bayar', 'Catatan Pelanggan', 'Tolong dirakit <b>dulu</b>']);

        $order->update(['status_pembayaran' => 'lunas', 'catatan' => null]);

        $this->get($url)->assertSeeInOrder(['Status Pembayaran', 'Lunas', 'Catatan Pelanggan', 'Tidak ada catatan']);
    }

    public function test_unknown_order_code_is_not_found(): void
    {
        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.show', 'NGAWUR-99'))
            ->assertNotFound();

        $this->put(route('admin.pesanan-beli.update-status', 'NGAWUR-99'), ['status_pesanan' => 'Dikirim'])
            ->assertNotFound();
    }

    public function test_saved_order_status_is_stored_and_shown(): void
    {
        $order = $this->createOrder('BL-ASLI1', 'Budi Santoso');

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => 'Dikirim', 'nomor_resi' => 'KURIR-PWT-012'])
            ->assertRedirectToRoute('admin.pesanan-beli.show', 'BL-ASLI1');

        $this->assertSame('dikirim', $order->refresh()->status_pesanan);

        $order->update(['status_pesanan' => 'selesai']);
        $this->flushSession()
            ->actingAs($this->createUser('Owner Toko', 'admin'))
            ->get(route('admin.pesanan-beli.show', 'BL-ASLI1'))
            ->assertSee('KURIR-PWT-012')
            ->assertSeeInOrder(['value="Selesai"', 'selected'], false);
    }

    public function test_customer_sees_the_tracking_number_once_it_is_filled_in(): void
    {
        $order = $this->createOrder('BL-ASLI1', 'Budi Santoso');
        $pencarian = ['kode' => 'BL-ASLI1', 'no_wa' => $order->no_wa];

        $this->post(route('cek-status.search'), $pencarian)->assertOk()->assertDontSee('Nomor Resi');

        $order->update(['nomor_resi' => 'KURIR-PWT-012']);

        $this->post(route('cek-status.search'), $pencarian)->assertSeeInOrder(['Nomor Resi', 'KURIR-PWT-012']);
    }

    public function test_finishing_marks_a_waiting_payment_as_paid(): void
    {
        $this->freezeSecond();
        $transaksi = $this->createOrder('BL-ASLI1', 'Budi Santoso');
        $this->actingAs($this->createUser('Owner Toko', 'admin'));

        $this->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => 'Dikirim']);
        $this->assertSame('menunggu', $transaksi->refresh()->status_pembayaran);

        $this->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => 'Selesai'])
            ->assertSessionHas('success', fn (string $pesan): bool => str_contains($pesan, 'ditandai lunas'));

        $transaksi->refresh();
        $this->assertSame('selesai', $transaksi->status_pesanan);
        $this->assertSame('lunas', $transaksi->status_pembayaran);
        $this->assertSame(now()->toDateTimeString(), (string) $transaksi->waktu_bayar);
    }

    public function test_finishing_keeps_the_time_of_an_earlier_payment(): void
    {
        $transaksi = $this->createOrder('BL-ASLI1', 'Budi Santoso');
        $transaksi->update(['status_pembayaran' => 'lunas', 'waktu_bayar' => '2026-12-01 09:00:00']);

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => 'Selesai'])
            ->assertSessionHas('success', fn (string $pesan): bool => ! str_contains($pesan, 'ditandai lunas'));

        $this->assertSame('2026-12-01 09:00:00', (string) $transaksi->refresh()->waktu_bayar);
    }

    public function test_unknown_order_status_is_rejected(): void
    {
        $order = $this->createOrder('BL-ASLI1', 'Budi Santoso');

        $this->actingAs($this->createUser('Owner Toko', 'admin'))
            ->put(route('admin.pesanan-beli.update-status', 'BL-ASLI1'), ['status_pesanan' => 'Ngawur'])
            ->assertSessionHasErrors('status_pesanan');

        $this->assertSame('menunggu_konfirmasi', $order->refresh()->status_pesanan);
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
