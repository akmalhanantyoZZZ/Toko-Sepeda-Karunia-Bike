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

    public function test_service_menu_on_the_product_form_stays_in_the_admin_panel(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.produk.create'))
            ->assertOk()
            ->assertSee('href="'.route('admin.servis.index').'"', false)
            ->assertDontSee('href="'.route('servis.index').'"', false);
    }

    public function test_dashboard_menu_is_highlighted_on_both_dashboard_addresses(): void
    {
        $this->actingAs($this->createUser('admin'));

        foreach (['/admin', '/admin/dashboard'] as $alamat) {
            $this->get($alamat)
                ->assertOk()
                ->assertSeeInOrder(['is-active', 'href="'.route('admin.dashboard').'"', 'href="'.route('admin.produk.index').'"'], false);
        }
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
