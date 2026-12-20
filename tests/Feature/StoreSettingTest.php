<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StoreSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_profile_is_used_until_settings_are_saved(): void
    {
        $this->assertSame('Karunia Bike Purwokerto', StoreSetting::aktif()->nama_toko);
        $this->assertSame(['admin@karuniabike.id'], StoreSetting::aktif()->emails);

        StoreSetting::query()->create(['nama_toko' => 'Toko Baru']);

        $this->assertSame('Toko Baru', StoreSetting::aktif()->nama_toko);
    }

    public function test_saved_settings_survive_logout(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), $this->profile(['emails' => ['satu@example.test'], 'email_baru' => 'dua@example.test']))
            ->assertRedirectToRoute('admin.pengaturan.index')
            ->assertSessionHasNoErrors();
        $this->put(route('admin.pengaturan.update'), $this->profile(['emails' => ['satu@example.test', 'dua@example.test']]));
        $this->assertDatabaseCount('store_settings', 1);

        $this->post(route('logout'));
        $this->flushSession();

        $this->actingAs($admin)
            ->get(route('admin.pengaturan.index'))
            ->assertOk()
            ->assertSee(['Toko Uji', '0857-0000-1111', 'Jl. Kenanga No. 5', 'Senin–Sabtu 09.00–17.00', 'satu@example.test', 'dua@example.test']);
    }

    public function test_invalid_whatsapp_number_is_rejected(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->put(route('admin.pengaturan.update'), $this->profile(['no_wa_admin' => 'belum ada']))
            ->assertSessionHasErrors('no_wa_admin');

        $this->assertDatabaseCount('store_settings', 0);
    }

    public function test_customer_pages_use_the_saved_contact(): void
    {
        StoreSetting::query()->create($this->profile());
        $product = Product::query()->create(['nama_produk' => 'Polygon Xtrada 7', 'kategori' => 'mtb', 'harga' => 5000000, 'stok' => 2]);

        $this->get(route('produk.detail', $product))
            ->assertOk()
            ->assertSee('https://wa.me/6285700001111', false)
            ->assertSee(['Jl. Kenanga No. 5', 'Senin–Sabtu 09.00–17.00', 'WA Owner: 0857-0000-1111'])
            ->assertDontSee('6281227004455');
    }

    public function test_pickup_order_stores_the_saved_address(): void
    {
        StoreSetting::query()->create($this->profile());
        $product = Product::query()->create(['nama_produk' => 'Helm Pacific', 'kategori' => 'helm', 'harga' => 385000, 'stok' => 2]);

        $this->actingAs($this->createUser('customer'))->post(route('keranjang.tambah', $product));
        $this->get(route('checkout.index'))->assertOk()->assertSee('Jl. Kenanga No. 5');
        $this->followingRedirects()->post(route('keranjang.checkout'), [
            'no_wa' => '081234567890',
            'delivery' => 'pickup',
            'metode_pembayaran' => 'QRIS',
        ])->assertOk()->assertSee('https://wa.me/6285700001111', false);

        $this->assertSame('Ambil di Toko (Jl. Kenanga No. 5)', Order::query()->sole()->alamat_pengiriman);
    }

    public function test_customer_cannot_change_settings(): void
    {
        $this->actingAs($this->createUser('customer'))
            ->put(route('admin.pengaturan.update'), $this->profile())
            ->assertRedirectToRoute('admin.login');

        $this->assertDatabaseCount('store_settings', 0);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function profile(array $attributes = []): array
    {
        return [
            'nama_toko' => 'Toko Uji',
            'no_wa_admin' => '0857-0000-1111',
            'alamat_lengkap' => 'Jl. Kenanga No. 5',
            'jam_buka' => 'Senin–Sabtu 09.00–17.00',
            ...$attributes,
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
