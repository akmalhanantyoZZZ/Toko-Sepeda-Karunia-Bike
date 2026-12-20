<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CustomerLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tombol login cepat hanya hidup di mode local, dan di mode itu token form ikut diperiksa.
        $this->app['env'] = 'local';
        $this->withSession(['_token' => 'token-uji'])->withHeader('X-CSRF-TOKEN', 'token-uji');
    }

    public function test_customer_is_not_sent_to_the_admin_page_opened_before_login(): void
    {
        $this->get(route('admin.pesanan-beli.index'))->assertRedirect(route('admin.login'));

        $this->loginPelanggan()->assertRedirect('/');

        $this->assertAuthenticated();
    }

    public function test_customer_still_returns_to_the_checkout_page_after_login(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));

        $this->loginPelanggan()->assertRedirect(route('checkout.index'));
    }

    public function test_admin_still_returns_to_the_admin_page_opened_before_login(): void
    {
        User::query()->create([
            'name' => 'Owner Toko',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $this->get(route('admin.pesanan-beli.index'));

        $this->post(route('auth.quick'), ['email' => 'admin@toko.com', 'name' => 'Owner Toko', 'portal' => 'admin'])
            ->assertRedirect(route('admin.pesanan-beli.index'));
    }

    private function loginPelanggan(): TestResponse
    {
        return $this->post(route('auth.quick'), [
            'email' => 'pelanggan@example.test',
            'name' => 'Rizky Pratama',
            'portal' => 'customer',
        ]);
    }
}
