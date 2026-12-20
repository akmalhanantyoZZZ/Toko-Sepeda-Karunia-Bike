<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminServiceStatusTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{int, string}>
     */
    public static function serviceStages(): array
    {
        return [
            'antrean masuk' => [1, 'menunggu'],
            'cek mekanik' => [2, 'dikonfirmasi'],
            'dikerjakan' => [3, 'dikerjakan'],
            'siap diambil' => [4, 'selesai_servis'],
        ];
    }

    #[DataProvider('serviceStages')]
    public function test_admin_saves_every_service_stage_with_its_progress(int $stage, string $status): void
    {
        $service = $this->createService();

        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.servis.update', $service), [
                'tahap_servis' => $stage,
                'estimasi_selesai' => '2027-01-12',
                'biaya_servis' => 90000,
                'catatan_mekanik' => 'Kampas rem diganti',
            ])
            ->assertRedirectToRoute('admin.servis.show', $service);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'status_servis' => $status,
            'estimasi_biaya' => 90000,
            'catatan_mekanik' => 'Kampas rem diganti',
        ]);
        $this->assertStringStartsWith('2027-01-12', $service->fresh()->estimasi_selesai);

        $this->get(route('admin.servis.show', $service))
            ->assertOk()
            ->assertSee('id="tahap-servis-input" value="'.$stage.'"', false)
            ->assertSee('value="2027-01-12"', false)
            ->assertSee('Kampas rem diganti');
    }

    public function test_back_button_returns_to_the_service_list(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.servis.show', $this->createService()))
            ->assertOk()
            ->assertSeeInOrder(['<header', 'href="'.route('admin.servis.index').'"', 'aria-label="Kembali"'], false);
    }

    public function test_new_service_is_not_prefilled_with_sample_progress(): void
    {
        $service = $this->createService();

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.servis.show', $service))
            ->assertOk()
            ->assertDontSee('2026-12-07')
            ->assertDontSee('Penggantian rantai dan setel rem');
    }

    public function test_finished_service_is_listed_by_the_finished_filter(): void
    {
        $this->createService(['kode_servis' => 'SV-DONE1', 'status_servis' => 'selesai_servis']);
        $this->createService(['kode_servis' => 'SV-WAIT1']);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.servis.index', ['status' => 'selesai']))
            ->assertOk()
            ->assertSee('SV-DONE1')
            ->assertDontSee('SV-WAIT1');
    }

    public function test_service_list_is_empty_without_sample_rows(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.servis.index'))
            ->assertOk()
            ->assertSee('Belum ada data antrean servis')
            ->assertDontSee('SV-0007')
            ->assertDontSee('Bagus Setiawan');
    }

    public function test_service_dates_use_indonesian_month_names(): void
    {
        $service = $this->createService(['tanggal_booking' => '2026-12-21', 'estimasi_selesai' => '2026-08-23']);
        $this->actingAs($this->createUser('admin'));

        $this->get(route('admin.servis.index'))->assertSee(['21 Des 2026', '23 Agt 2026'])->assertDontSee('Dec');
        $this->get(route('admin.servis.show', $service))->assertSee(['21 Des 2026', '23 Agt 2026']);
    }

    public function test_updating_a_service_by_code_saves_it_and_returns_404_for_an_unknown_code(): void
    {
        $service = $this->createService(['kode_servis' => 'SV-KODE1']);
        $payload = ['tahap_servis' => 3, 'biaya_servis' => 50000];
        $this->actingAs($this->createUser('admin'));

        $this->put(route('admin.servis.update-kode', 'SV-KODE1'), $payload)
            ->assertRedirectToRoute('admin.servis.show', $service);
        $this->assertSame('dikerjakan', $service->fresh()->status_servis);

        $this->put(route('admin.servis.update-kode', 'SV-0007'), $payload)->assertNotFound();
    }

    public function test_opening_a_service_by_code_returns_404_for_an_unknown_code(): void
    {
        $this->createService(['kode_servis' => 'SV-KODE1']);
        $this->actingAs($this->createUser('admin'));

        $this->get(route('admin.servis.show-kode', 'sv-kode1'))->assertOk()->assertSee('Rem belakang berdecit');
        $this->get(route('admin.servis.show-kode', 'NGAWUR'))->assertNotFound();
    }

    public function test_service_list_shows_the_complaint_instead_of_the_mechanic_note(): void
    {
        $this->createService(['catatan_mekanik' => 'Kampas rem sudah diganti']);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.servis.index'))
            ->assertSee('Rem belakang berdecit')
            ->assertDontSee('Kampas rem sudah diganti');
    }

    public function test_admin_can_cancel_a_service_and_reopen_it(): void
    {
        $service = $this->createService();
        $url = route('admin.servis.update', $service);
        $this->actingAs($this->createUser('admin'));

        $this->put($url, ['tahap_servis' => 1, 'biaya_servis' => 0, 'batalkan' => 1])->assertSessionHasNoErrors();
        $this->assertSame('dibatalkan', $service->fresh()->status_servis);

        $this->get(route('admin.servis.show', $service))
            ->assertSee('Servis ini sudah dibatalkan.')
            ->assertDontSee('name="batalkan"', false);
        $this->get(route('admin.servis.index', ['status' => 'dibatalkan']))->assertSee(['SV-TES01', 'servis-status--dibatalkan'], false);

        $this->put($url, ['tahap_servis' => '', 'biaya_servis' => 0])->assertSessionHasErrors('tahap_servis');
        $this->assertSame('dibatalkan', $service->fresh()->status_servis);

        $this->put($url, ['tahap_servis' => 2, 'biaya_servis' => 0]);
        $this->assertSame('dikonfirmasi', $service->fresh()->status_servis);
    }

    public function test_customer_cannot_update_service_status(): void
    {
        $service = $this->createService();

        $this->actingAs($this->createUser('customer'))
            ->put(route('admin.servis.update', $service), ['tahap_servis' => 4, 'biaya_servis' => 0])
            ->assertRedirectToRoute('admin.login');

        $this->assertSame('menunggu', $service->fresh()->status_servis);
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
}
