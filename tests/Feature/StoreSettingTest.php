<?php

namespace Tests\Feature;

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
