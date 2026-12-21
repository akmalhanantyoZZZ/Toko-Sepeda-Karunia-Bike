<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminRentalStatusTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string, string}>
     */
    public static function rentalSteps(): array
    {
        return [
            'menunggu konfirmasi' => ['Menunggu Konfirmasi', 'menunggu_bayar'],
            'dikonfirmasi' => ['Dikonfirmasi', 'siap_diambil'],
            'sedang disewa' => ['Sedang Disewa', 'sedang_disewa'],
            'selesai' => ['Selesai', 'selesai'],
            'dibatalkan' => ['Dibatalkan', 'dibatalkan'],
        ];
    }

    #[DataProvider('rentalSteps')]
    public function test_admin_saves_every_rental_step(string $label, string $status): void
    {
        $rental = $this->createRental();

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pesanan-sewa.update-status', $rental->kode_sewa), ['status_sewa' => $label])
            ->assertRedirectToRoute('admin.pesanan-sewa.show', $rental->kode_sewa);

        $this->assertSame($status, $rental->fresh()->status_sewa);
    }

    #[DataProvider('rentalSteps')]
    public function test_rental_detail_shows_the_stored_status(string $label, string $status): void
    {
        $rental = $this->createRental(['status_sewa' => $status]);

        $this->actingAs($this->createUser('admin'))
            ->withSession(['sewa_status_'.$rental->kode_sewa => 'Status Lama'])
            ->get(route('admin.pesanan-sewa.show', $rental->kode_sewa))
            ->assertOk()
            ->assertSeeInOrder(['Status Saat Ini', $label, 'Aksi Langkah Sewa']);
    }

    public function test_rental_detail_selects_the_step_the_admin_is_at(): void
    {
        $rental = $this->createRental();
        $url = route('admin.pesanan-sewa.show', $rental->kode_sewa);
        $this->actingAs($this->createUser('admin'));

        $this->get($url)->assertSee('name="status_sewa" value="Dikonfirmasi"', false)->assertSee('Batalkan Sewa');

        $rental->update(['status_sewa' => 'sedang_disewa']);
        $this->get($url)->assertSee('name="status_sewa" value="Sedang Disewa"', false);

        $rental->update(['status_sewa' => 'selesai']);
        $this->get($url)->assertSee('name="status_sewa" value="Selesai"', false)->assertDontSee('Batalkan Sewa');
    }

    public function test_rental_detail_shows_the_booked_schedule_and_phone_number(): void
    {
        $rental = $this->createRental(['no_wa' => '085700001111']);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.pesanan-sewa.show', $rental->kode_sewa))
            ->assertOk()
            ->assertSee('10 Jan – 12 Jan 2027 (2 hari)')
            ->assertSee('https://wa.me/6285700001111', false);
    }

    public function test_rental_detail_shows_the_payment(): void
    {
        $rental = $this->createRental(['metode_pembayaran' => 'Bayar di Toko']);
        $url = route('admin.pesanan-sewa.show', $rental->kode_sewa);

        $this->actingAs($this->createUser('admin'))
            ->get($url)
            ->assertSeeInOrder(['Metode Pembayaran', 'Bayar di Toko', 'Status Pembayaran', 'Belum Bayar']);

        $rental->update(['status_pembayaran' => 'lunas']);

        $this->get($url)->assertSeeInOrder(['Status Pembayaran', 'Lunas']);
    }

    public function test_rental_list_shows_stored_rentals(): void
    {
        $this->createRental();

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.pesanan-sewa.index'))
            ->assertOk()
            ->assertSee(['SW-TES01', 'Pengguna customer', 'Polygon Xtrada 7', '10 Jan – 12 Jan 2027 (2 hari)', 'Rp 100.000'])
            ->assertSee(route('admin.pesanan-sewa.show', 'SW-TES01'), false)
            ->assertDontSee('SW-0012');
    }

    public function test_rental_list_can_be_searched_and_filtered(): void
    {
        $this->createRental();
        $this->createRental(['kode_sewa' => 'SW-TES02', 'status_sewa' => 'sedang_disewa']);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.pesanan-sewa.index', ['q' => 'tes02']))
            ->assertSee('SW-TES02')
            ->assertDontSee('SW-TES01');

        $this->get(route('admin.pesanan-sewa.index', ['status' => 'menunggu_bayar']))
            ->assertSee('SW-TES01')
            ->assertDontSee('SW-TES02');
    }

    public function test_unknown_rental_code_is_not_found(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.pesanan-sewa.show', 'NGAWUR-99'))
            ->assertNotFound();

        $this->put(route('admin.pesanan-sewa.update-status', 'NGAWUR-99'), ['status_sewa' => 'Selesai'])
            ->assertNotFound();
    }

    public function test_finished_rental_returns_its_unit_only_once(): void
    {
        $rental = $this->createRental(['status_sewa' => 'sedang_disewa']);
        $url = route('admin.pesanan-sewa.update-status', $rental->kode_sewa);

        $this->actingAs($this->createUser('admin'))->put($url, ['status_sewa' => 'Selesai']);
        $this->assertSame(3, $rental->product->fresh()->stok_sewa);

        $this->put($url, ['status_sewa' => 'Selesai']);
        $this->put($url, ['status_sewa' => 'Dibatalkan']);
        $this->assertSame(3, $rental->product->fresh()->stok_sewa);
    }

    public function test_reopened_rental_takes_its_unit_again(): void
    {
        $rental = $this->createRental(['status_sewa' => 'selesai']);

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pesanan-sewa.update-status', $rental->kode_sewa), ['status_sewa' => 'Sedang Disewa']);

        $this->assertSame(1, $rental->product->fresh()->stok_sewa);
    }

    public function test_rental_cannot_be_reopened_when_every_unit_is_out(): void
    {
        $rental = $this->createRental(['status_sewa' => 'selesai']);
        $rental->product->update(['stok_sewa' => 0]);

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pesanan-sewa.update-status', $rental->kode_sewa), ['status_sewa' => 'Sedang Disewa'])
            ->assertSessionHas('error');

        $this->assertSame('selesai', $rental->fresh()->status_sewa);
        $this->assertSame(0, $rental->product->fresh()->stok_sewa);
    }

    public function test_admin_note_is_stored_with_the_rental(): void
    {
        $rental = $this->createRental();

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pesanan-sewa.update-status', $rental->kode_sewa), [
                'status_sewa' => 'Dikonfirmasi',
                'catatan_admin' => 'KTP asli dititipkan',
            ]);

        $this->assertSame('KTP asli dititipkan', $rental->fresh()->catatan_admin);

        $this->flushSession();
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.pesanan-sewa.show', $rental->kode_sewa))
            ->assertSee('KTP asli dititipkan');
    }

    public function test_finishing_marks_a_waiting_payment_as_paid(): void
    {
        $this->freezeSecond();
        $transaksi = $this->createRental();
        $this->actingAs($this->createUser('admin'));

        $this->put(route('admin.pesanan-sewa.update-status', 'SW-TES01'), ['status_sewa' => 'Sedang Disewa']);
        $this->assertSame('menunggu', $transaksi->refresh()->status_pembayaran);

        $this->put(route('admin.pesanan-sewa.update-status', 'SW-TES01'), ['status_sewa' => 'Selesai'])
            ->assertSessionHas('success', fn (string $pesan): bool => str_contains($pesan, 'ditandai lunas'));

        $transaksi->refresh();
        $this->assertSame('selesai', $transaksi->status_sewa);
        $this->assertSame('lunas', $transaksi->status_pembayaran);
        $this->assertSame(now()->toDateTimeString(), (string) $transaksi->waktu_bayar);
    }

    public function test_finishing_keeps_the_time_of_an_earlier_payment(): void
    {
        $transaksi = $this->createRental();
        $transaksi->update(['status_pembayaran' => 'lunas', 'waktu_bayar' => '2026-12-01 09:00:00']);

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pesanan-sewa.update-status', 'SW-TES01'), ['status_sewa' => 'Selesai'])
            ->assertSessionHas('success', fn (string $pesan): bool => ! str_contains($pesan, 'ditandai lunas'));

        $this->assertSame('2026-12-01 09:00:00', (string) $transaksi->refresh()->waktu_bayar);
    }

    public function test_customer_cannot_update_rental_status(): void
    {
        $rental = $this->createRental();

        $this->actingAs($this->createUser('customer'))
            ->put(route('admin.pesanan-sewa.update-status', $rental->kode_sewa), ['status_sewa' => 'Selesai'])
            ->assertRedirectToRoute('admin.login');

        $this->assertSame('menunggu_bayar', $rental->fresh()->status_sewa);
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
    private function createRental(array $attributes = []): Rental
    {
        $product = Product::query()->create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
            'is_sewa' => true,
            'harga_sewa_per_hari' => 50000,
            'stok_sewa' => 2,
        ]);

        return Rental::query()->create([
            'kode_sewa' => 'SW-TES01',
            'user_id' => $this->createUser('customer')->id,
            'product_id' => $product->id,
            'no_wa' => '081234567890',
            'tanggal_mulai' => '2027-01-10',
            'durasi_hari' => 2,
            'total_harga' => 100000,
            'status_sewa' => 'menunggu_bayar',
            ...$attributes,
        ]);
    }
}
