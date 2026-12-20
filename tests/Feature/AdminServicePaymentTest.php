<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AdminServicePaymentTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::query()->create([
            'name' => 'Owner Toko',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]));
        $this->service = Service::query()->create([
            'kode_servis' => 'SV-BAYAR',
            'nama_pelanggan' => 'Siti Rahma',
            'no_wa' => '081234567890',
            'jenis_sepeda' => 'United Detroit',
            'keluhan' => 'Rantai bunyi',
            'tanggal_booking' => now()->toDateString(),
            'estimasi_biaya' => 120000,
            'status_servis' => 'selesai_servis',
        ]);
    }

    public function test_service_with_a_cost_is_listed_as_waiting_without_an_expire_button(): void
    {
        $this->get(route('admin.pembayaran.index'))
            ->assertOk()
            ->assertSeeInOrder(['SV-BAYAR', 'Servis Sepeda', 'Siti Rahma', 'Rp 120.000', 'Menunggu', 'Tandai Lunas'])
            ->assertDontSee('value="kedaluwarsa"', false);
    }

    public function test_service_without_a_cost_is_not_listed_yet(): void
    {
        $this->service->update(['estimasi_biaya' => 0]);

        $this->get(route('admin.pembayaran.index'))->assertDontSee('SV-BAYAR');
    }

    public function test_paid_service_counts_as_income_and_is_shown_to_the_customer(): void
    {
        $this->ubahStatus('lunas')->assertSessionHas('success', 'Pembayaran SV-BAYAR ditandai lunas.');

        $this->assertSame('lunas_di_toko', $this->service->refresh()->status_pembayaran);
        $this->assertNotNull($this->service->waktu_bayar);

        $this->get(route('admin.pembayaran.index'))
            ->assertViewHas('ringkasan', ['lunas' => 120000, 'menunggu' => 0, 'kedaluwarsa' => 0]);
        $this->get(route('admin.dashboard'))->assertSeeInOrder(['Pendapatan Bulan Ini', 'Rp 120.000']);
        $this->post(route('cek-status.search'), ['kode' => 'SV-BAYAR', 'no_wa' => '081234567890'])
            ->assertSee('Lunas di Toko');
    }

    public function test_paid_service_can_be_undone_but_never_expires(): void
    {
        $this->ubahStatus('lunas');
        $this->ubahStatus('menunggu');

        $this->assertSame('belum_lunas', $this->service->refresh()->status_pembayaran);
        $this->assertNull($this->service->waktu_bayar);

        $this->ubahStatus('kedaluwarsa')->assertUnprocessable();
    }

    private function ubahStatus(string $status): TestResponse
    {
        return $this->put(route('admin.pembayaran.update-status', 'SV-BAYAR'), ['status_pembayaran' => $status]);
    }
}
