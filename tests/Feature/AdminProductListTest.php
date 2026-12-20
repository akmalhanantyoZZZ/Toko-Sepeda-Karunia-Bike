<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProductListTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_list_provides_the_token_used_by_the_status_switch(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.produk.index'))
            ->assertOk()
            ->assertSee('<meta name="csrf-token" content="'.csrf_token().'">', false);
    }

    public function test_status_switch_hides_the_product_from_the_catalog_and_shows_it_again(): void
    {
        $product = Product::query()->create([
            'nama_produk' => 'Polygon Saklar',
            'kategori' => 'mtb',
            'harga' => 5000000,
            'stok' => 2,
            'is_active' => true,
        ]);
        $this->actingAs($this->createUser('admin'));

        $this->postJson(route('admin.produk.toggle', $product))->assertOk()->assertJson(['is_active' => false]);
        $this->get(route('katalog.sepeda'))->assertOk()->assertDontSee('Polygon Saklar');

        $this->postJson(route('admin.produk.toggle', $product))->assertOk()->assertJson(['is_active' => true]);
        $this->get(route('katalog.sepeda'))->assertOk()->assertSee('Polygon Saklar');
    }

    public function test_product_list_is_only_open_to_admins(): void
    {
        $this->get('/admin-produk-preview')->assertNotFound();
        $this->get(route('admin.produk.index'))->assertRedirectToRoute('admin.login');
    }

    public function test_product_menu_opens_the_protected_list(): void
    {
        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.produk.index'))
            ->assertSee('href="'.route('admin.produk.index').'"', false);
    }

    private function createUser(string $role): User
    {
        return User::query()->create([
            'name' => 'Pengguna '.$role,
            'email' => $role.'@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
