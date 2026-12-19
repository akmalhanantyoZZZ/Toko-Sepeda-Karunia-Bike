<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPaymentMenuTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('adminPages')]
    public function test_payment_menu_opens_the_payment_page(string $routeName): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route($routeName))
            ->assertOk()
            ->assertSee('href="'.route('admin.pembayaran.index').'"', false)
            ->assertDontSee('href="'.route('cek-status').'"', false);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function adminPages(): array
    {
        return [
            'pesanan beli' => ['admin.pesanan-beli.index'],
            'pesanan sewa' => ['admin.pesanan-sewa.index'],
            'tambah produk' => ['admin.produk.create'],
        ];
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
}
