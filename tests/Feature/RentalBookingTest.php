<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RentalBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_form_creates_rental_and_redirects_to_status_pages_with_its_code(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));

        $user = User::query()->create([
            'name' => 'Rizky Pratama',
            'email' => 'rental-customer@example.test',
            'password' => Hash::make('password'),
        ]);
        $product = Product::create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
            'berat_gram' => 14000,
            'is_active' => true,
            'is_sewa' => true,
            'harga_sewa_per_hari' => 50000,
            'stok_sewa' => 2,
        ]);

        $this->actingAs($user);

        $this->get(route('sewa.index'))
            ->assertOk()
            ->assertSee('action="'.route('sewa.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="product_id"', false)
            ->assertSee('name="nama_lengkap"', false)
            ->assertSee('name="no_wa"', false)
            ->assertSee('name="tanggal_mulai"', false)
            ->assertSee('name="durasi_hari"', false)
            ->assertSee('type="submit"', false);

        $this->get(route('cek-status'))
            ->assertOk()
            ->assertSee('Kode Transaksi / Booking')
            ->assertSee('Nomor WhatsApp');

        $response = $this->post(route('sewa.store'), [
            'product_id' => $product->id,
            'nama_lengkap' => $user->name,
            'no_wa' => '081234567890',
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'durasi_hari' => 3,
            'metode_pembayaran' => 'QRIS',
        ]);

        $rental = Rental::query()->sole();

        $response->assertRedirectToRoute('pembayaran.show', $rental->kode_sewa);
        $this->assertModelExists($rental);
        $this->assertSame(1, $product->fresh()->stok_sewa);

        $this->get(route('sewa.berhasil', $rental->kode_sewa))
            ->assertOk()
            ->assertSee($rental->kode_sewa)
            ->assertSee('Polygon Xtrada 7')
            ->assertSee('Rizky Pratama');

        $this->post(route('cek-status.search'), [
            'kode' => $rental->kode_sewa,
            'no_wa' => '+62 812 3456 7890',
        ])
            ->assertOk()
            ->assertSee($rental->kode_sewa)
            ->assertSee('Menunggu Pembayaran');

        foreach ([
            'siap_diambil' => 'Dikonfirmasi · Siap Diambil',
            'sedang_disewa' => 'Sedang Disewa',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ] as $status => $label) {
            $rental->update(['status_sewa' => $status]);

            $this->post(route('cek-status.search'), [
                'kode' => $rental->kode_sewa,
                'no_wa' => '081234567890',
            ])
                ->assertOk()
                ->assertSee($label);
        }

        $this->post(route('cek-status.search'), [
            'kode' => $rental->kode_sewa,
            'no_wa' => '081200000000',
        ])
            ->assertOk()
            ->assertSee('tidak cocok dengan transaksi')
            ->assertDontSee('Polygon Xtrada 7 — Rizky Pratama');

        $this->post(route('cek-status.search'), [
            'kode' => 'SW-TIDAKADA',
            'no_wa' => '081234567890',
        ])
            ->assertOk()
            ->assertSee('tidak cocok dengan transaksi')
            ->assertDontSee('Polygon Xtrada 7 — Rizky Pratama');
    }

    public function test_booking_requires_every_form_field_and_does_not_create_a_rental_when_missing(): void
    {
        $user = User::query()->create([
            'name' => 'Rizky Pratama',
            'email' => 'rental-validation@example.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user)->post(route('sewa.store'), []);

        $response->assertSessionHasErrors([
            'product_id',
            'nama_lengkap',
            'no_wa',
            'tanggal_mulai',
            'durasi_hari',
            'metode_pembayaran',
        ]);
        $this->assertDatabaseCount('rentals', 0);
    }

    public function test_guest_can_browse_rentals_but_must_sign_in_before_booking(): void
    {
        Product::create([
            'nama_produk' => 'Polygon Xtrada 7',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
            'berat_gram' => 14000,
            'is_active' => true,
            'is_sewa' => true,
            'harga_sewa_per_hari' => 50000,
            'stok_sewa' => 2,
        ]);

        $this->get(route('sewa.index'))
            ->assertOk()
            ->assertSee('Silakan')
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('disabled', false);
    }
}
