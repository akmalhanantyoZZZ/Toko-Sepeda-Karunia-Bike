<?php

namespace Tests\Feature;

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
