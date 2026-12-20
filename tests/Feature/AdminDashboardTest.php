<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rental;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_being_checked_stays_on_the_dashboard(): void
    {
        $this->createService(['kode_servis' => 'SV-CEK01', 'status_servis' => 'dikonfirmasi']);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('SV-CEK01')
            ->assertSee('Cek Mekanik');
    }

    public function test_revenue_counts_paid_orders_and_rentals_of_this_month(): void
    {
        $this->travelTo('2026-12-20 10:00:00');
        $this->createOrder('BL-LAMA1', ['total_harga' => 200000, 'status_pembayaran' => 'lunas', 'waktu_bayar' => '2026-11-15 09:00:00']);
        $this->createOrder('BL-BARU1', ['total_harga' => 250000, 'status_pembayaran' => 'lunas', 'waktu_bayar' => '2026-12-05 09:00:00']);
        $this->createRental('SW-BARU1', ['total_harga' => 50000, 'status_pembayaran' => 'lunas', 'waktu_bayar' => '2026-12-20 08:00:00']);
        $this->createOrder('BL-BELUM', ['total_harga' => 9000000]);

        $response = $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(['Rp 300.000', '+50% vs bulan lalu', 'Pendapatan Terkumpul (Desember 2026)']);

        $chartValues = $response->viewData('chartValues');
        $this->assertCount(20, $chartValues);
        $this->assertSame([0, 250000, 300000], [$chartValues[3], $chartValues[4], $chartValues[19]]);
    }

    public function test_dashboard_numbers_are_zero_without_transactions(): void
    {
        $response = $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(['Rp 0', 'Belum ada data bulan lalu']);

        $this->assertSame([0, 0, 0, 0], array_column($response->viewData('layananStats'), 'count'));
    }

    public function test_new_orders_are_those_waiting_for_confirmation(): void
    {
        $this->createOrder('BL-BARU1');
        $this->createOrder('BL-BARU2', ['created_at' => now()->subDays(2)]);
        $this->createOrder('BL-BERES', ['status_pesanan' => 'selesai']);

        $kpis = $this->actingAs($this->createUser('admin'))->get(route('admin.dashboard'))->viewData('kpis');

        $this->assertSame([2, 1], [$kpis['pesanan_baru'], $kpis['pesanan_hari_ini']]);
    }

    public function test_orders_are_counted_per_service(): void
    {
        $this->createOrder('BL-SEPEDA');
        $this->createOrder('BL-HELM1', [], 'helm');
        $this->createOrder('BL-HELM2', [], 'helm');
        $this->createRental('SW-SATU');
        $this->createService();

        $response = $this->actingAs($this->createUser('admin'))->get(route('admin.dashboard'));

        $this->assertSame(
            ['Beli Sepeda' => 1, 'Beli Aksesori' => 2, 'Sewa Sepeda' => 1, 'Servis Sepeda' => 1],
            array_column($response->viewData('layananStats'), 'count', 'label'),
        );
    }

    public function test_dashboard_lists_and_notifications_use_stored_data(): void
    {
        $this->createOrder('BL-ASLI1');
        $this->createOrder('BL-ASLI2', ['status_pesanan' => 'selesai']);
        $this->createRental('SW-ASLI1');
        $service = $this->createService(['kode_servis' => 'SV-ASLI1']);

        $response = $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(['BL-ASLI1', 'BL-ASLI2', 'Menunggu Konfirmasi', 'Pengguna customer', '10 Jan – 12 Jan 2027 (2 hari)']);

        $this->assertEqualsCanonicalizing([
            route('admin.pesanan-beli.show', 'BL-ASLI1'),
            route('admin.pesanan-sewa.show', 'SW-ASLI1'),
            route('admin.servis.show', $service->id),
        ], array_column($response->viewData('notifikasiAdmin'), 'url'));
    }

    public function test_cancelled_transactions_are_left_out_of_revenue_and_service_totals(): void
    {
        $lunas = ['status_pembayaran' => 'lunas', 'waktu_bayar' => now()];
        $this->createOrder('BL-AKTIF', ['total_harga' => 250000, ...$lunas]);
        $this->createOrder('BL-BATAL', ['total_harga' => 7000000, 'status_pesanan' => 'dibatalkan', ...$lunas]);
        $this->createRental('SW-BATAL', ['total_harga' => 90000, 'status_sewa' => 'dibatalkan', ...$lunas]);
        $this->createService(['status_servis' => 'dibatalkan']);

        $response = $this->actingAs($this->createUser('admin'))->get(route('admin.dashboard'));

        $this->assertSame(250000, $response->viewData('kpis')['pendapatan']);
        $this->assertSame(
            ['Beli Sepeda' => 1, 'Beli Aksesori' => 0, 'Sewa Sepeda' => 0, 'Servis Sepeda' => 0],
            array_column($response->viewData('layananStats'), 'count', 'label'),
        );
    }

    public function test_search_finds_transactions_outside_the_newest_ones(): void
    {
        $this->createOrder('BL-LAMA1', ['created_at' => now()->subMonth()]);
        foreach (range(1, 5) as $nomor) {
            $this->createOrder("BL-BARU{$nomor}");
        }

        $response = $this->actingAs($this->createUser('admin'))->get(route('admin.dashboard', ['q' => 'lama1']));

        $this->assertSame(['BL-LAMA1'], $response->viewData('pesananTerbaru')->pluck('kode')->all());
    }

    public function test_empty_dashboard_shows_no_sample_data(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tidak ada yang perlu ditangani.')
            ->assertDontSee(['BL-0021', 'SW-0012', 'SV-0007']);
    }

    private function createUser(string $role): User
    {
        return User::query()->create([
            'name' => 'Pengguna '.$role,
            'email' => uniqid($role).'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createService(array $attributes = []): Service
    {
        return Service::query()->create([
            'kode_servis' => 'SV-TES01',
            'nama_pelanggan' => 'Alinda',
            'no_wa' => '081234567890',
            'jenis_sepeda' => 'Polygon Xtrada 7',
            'keluhan' => 'Rem belakang berdecit',
            'tanggal_booking' => '2027-01-10',
            'status_servis' => 'menunggu',
            ...$attributes,
        ]);
    }

    private function createProduct(string $kategori): Product
    {
        return Product::query()->create(['nama_produk' => 'Produk '.$kategori, 'kategori' => $kategori, 'harga' => 100000]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createOrder(string $kode, array $attributes = [], string $kategori = 'mtb'): Order
    {
        $order = Order::query()->create([
            'kode_order' => $kode,
            'user_id' => $this->createUser('customer')->id,
            'no_wa' => '081234567890',
            'metode_pengiriman' => 'ambil_toko',
            'total_harga' => 100000,
            ...$attributes,
        ]);
        $order->items()->create(['product_id' => $this->createProduct($kategori)->id, 'qty' => 1, 'harga_satuan' => 100000]);

        return $order;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createRental(string $kode, array $attributes = []): Rental
    {
        return Rental::query()->create([
            'kode_sewa' => $kode,
            'user_id' => $this->createUser('customer')->id,
            'product_id' => $this->createProduct('mtb')->id,
            'no_wa' => '081234567890',
            'tanggal_mulai' => '2027-01-10',
            'durasi_hari' => 2,
            'total_harga' => 100000,
            ...$attributes,
        ]);
    }
}
