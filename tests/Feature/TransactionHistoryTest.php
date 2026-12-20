<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = $this->createCustomer('pelanggan@example.test');
        Service::query()->create([
            'kode_servis' => 'SV-MILIK',
            'user_id' => $this->customer->id,
            'nama_pelanggan' => 'Rizky Pratama',
            'no_wa' => '081234567890',
            'jenis_sepeda' => 'United Detroit',
            'keluhan' => 'Rantai bunyi',
            'tanggal_booking' => '2026-12-21',
        ]);
    }

    public function test_owner_opens_the_status_straight_from_the_history(): void
    {
        $this->actingAs($this->customer)
            ->get(route('cek-status', ['kode' => 'SV-MILIK']))
            ->assertOk()
            ->assertSee(['Rantai bunyi', 'value="081234567890"'], false);
    }

    public function test_guest_and_other_customer_do_not_see_the_transaction(): void
    {
        $url = route('cek-status', ['kode' => 'SV-MILIK']);

        $this->get($url)->assertOk()->assertDontSee('Rantai bunyi')->assertDontSee('081234567890');

        $this->actingAs($this->createCustomer('lain@example.test'))
            ->get($url)
            ->assertOk()
            ->assertDontSee('Rantai bunyi')
            ->assertDontSee('081234567890');
    }

    private function createCustomer(string $email): User
    {
        return User::query()->create([
            'name' => 'Rizky Pratama',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);
    }
}
