<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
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
            ->assertSee('Polygon Xtrada 7 — Alinda');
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
            ->assertSeeInOrder(['Estimasi Selesai', '18 Des 2026', 'Tanggal Antar', '16 Des 2026', 'Catatan Mekanik', 'Kampas rem diganti', 'Biaya Servis', 'Rp 85.000']);

        $service->update(['estimasi_biaya' => 0, 'estimasi_selesai' => null, 'catatan_mekanik' => null]);

        $this->post(route('cek-status.search'), $pencarian)
            ->assertOk()
            ->assertSeeInOrder(['Estimasi Selesai', 'Belum ditentukan', 'Belum ada catatan', 'Biaya Servis', 'Belum ditentukan']);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function serviceStages(): array
    {
        return [
            'antrean masuk' => ['menunggu', 'Estimasi Selesai', '1. Antrean Masuk'],
            'cek mekanik' => ['dikonfirmasi', '1. Antrean Masuk', '2. Cek Mekanik'],
            'dikerjakan' => ['dikerjakan', '2. Cek Mekanik', '3. Dikerjakan'],
            'siap diambil' => ['selesai_servis', '3. Dikerjakan', '4. Siap Diambil'],
            'sudah diambil' => ['sudah_diambil', '3. Dikerjakan', '4. Siap Diambil'],
        ];
    }

    #[DataProvider('serviceStages')]
    public function test_customer_sees_the_current_service_stage(string $status, string $before, string $current): void
    {
        $this->createTrackedService($status)
            ->assertSeeInOrder([$before, 'aria-current="step"', $current], false);
    }

    public function test_cancelled_service_shows_a_notice_instead_of_the_stages(): void
    {
        $this->createTrackedService('dibatalkan')
            ->assertSee('Servis ini dibatalkan.')
            ->assertDontSee('3. Dikerjakan');
    }

    private function createTrackedService(string $status): TestResponse
    {
        $service = Service::query()->create([...$this->bookingData(), 'kode_servis' => 'SV-TAHAP', 'status_servis' => $status]);

        return $this->post(route('cek-status.search'), ['kode' => 'SV-TAHAP', 'no_wa' => $service->no_wa])->assertOk();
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
