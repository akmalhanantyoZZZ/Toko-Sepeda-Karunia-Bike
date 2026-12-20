<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ServiceBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_page_renders_a_form_without_a_success_card_before_booking(): void
    {
        $this->get(route('servis.index'))
            ->assertOk()
            ->assertSee('action="'.route('servis.store').'"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('type="submit"', false)
            ->assertDontSee('Permintaan Servis Terkirim');
    }

    public function test_guest_booking_is_stored_and_its_code_can_be_tracked(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));

        $response = $this->followingRedirects()->post(route('servis.store'), $this->bookingData());

        $service = Service::query()->sole();

        $response->assertOk()
            ->assertSee('Permintaan Servis Terkirim')
            ->assertSee($service->kode_servis);
        $this->assertNull($service->user_id);
        $this->assertSame('menunggu', $service->status_servis);
        $this->assertSame('Rem belakang berdecit', $service->keluhan);

        $this->post(route('cek-status.search'), [
            'kode' => $service->kode_servis,
            'no_wa' => '+62 812 3456 7890',
        ])
            ->assertOk()
            ->assertSee('Booking Servis — Alinda')
            ->assertSee('Polygon Xtrada 7');
    }

    public function test_signed_in_booking_belongs_to_the_customer(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));
        $customer = User::query()->create([
            'name' => 'Alinda',
            'email' => 'service-customer@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($customer)->post(route('servis.store'), $this->bookingData());

        $this->assertSame($customer->id, Service::query()->sole()->user_id);
    }

    public function test_booking_rejects_missing_fields_and_a_past_date(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));

        $this->post(route('servis.store'), ['tanggal_booking' => '2026-12-14'])
            ->assertSessionHasErrors(['nama_pelanggan', 'no_wa', 'jenis_sepeda', 'tanggal_booking', 'keluhan']);

        $this->assertDatabaseCount('services', 0);
    }

    public function test_customer_sees_the_mechanic_progress(): void
    {
        $service = Service::query()->create([
            ...$this->bookingData(),
            'kode_servis' => 'SV-CATAT',
            'status_servis' => 'dikerjakan',
            'estimasi_biaya' => 85000,
            'estimasi_selesai' => '2026-12-18',
            'catatan_mekanik' => 'Kampas rem diganti',
        ]);
        $pencarian = ['kode' => 'SV-CATAT', 'no_wa' => $service->no_wa];

        $this->post(route('cek-status.search'), $pencarian)
            ->assertOk()
            ->assertSeeInOrder(['16 Des 2026', 'Rp 85.000', 'Estimasi Selesai', '18 Des 2026', 'Catatan Mekanik', 'Kampas rem diganti']);

        $service->update(['estimasi_biaya' => 0, 'estimasi_selesai' => null, 'catatan_mekanik' => null]);

        $this->post(route('cek-status.search'), $pencarian)
            ->assertOk()
            ->assertSeeInOrder(['Estimasi Biaya', 'Belum ditentukan', 'Estimasi Selesai', 'Belum ditentukan', 'Belum ada catatan']);
    }

    /**
     * @return array<string, string>
     */
    private function bookingData(): array
    {
        return [
            'nama_pelanggan' => 'Alinda',
            'no_wa' => '081234567890',
            'jenis_sepeda' => 'Polygon Xtrada 7',
            'tanggal_booking' => '2026-12-16',
            'keluhan' => 'Rem belakang berdecit',
        ];
    }
}
