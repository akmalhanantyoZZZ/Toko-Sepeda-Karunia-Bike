<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CatalogPageTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('catalogs')]
    public function test_catalog_sends_every_active_product_and_the_page_buttons(string $routeName, string $kategori): void
    {
        foreach (range(1, 8) as $nomor) {
            Product::query()->create(['nama_produk' => "Produk Uji {$nomor}", 'kategori' => $kategori, 'harga' => 100000, 'stok' => 1]);
        }

        $this->get(route($routeName))
            ->assertOk()
            ->assertSee(['Produk Uji 1', 'Produk Uji 8'])
            ->assertSee('id="halaman-katalog"', false);
    }

    public function test_new_categories_can_be_saved_and_shown_in_the_right_catalog(): void
    {
        $admin = User::query()->create([
            'name' => 'Owner Toko',
            'email' => 'admin@example.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $data = ['harga' => 100000, 'stok' => 2, 'is_active' => 1];

        $this->actingAs($admin)
            ->post(route('admin.produk.store'), ['nama_produk' => 'Pacific Crosser', 'kategori' => 'sepeda_anak', ...$data])
            ->assertSessionHasNoErrors();
        $this->post(route('admin.produk.store'), ['nama_produk' => 'Kunci U-Lock', 'kategori' => 'gembok', ...$data])
            ->assertSessionHasNoErrors();
        $this->post(route('admin.produk.store'), ['nama_produk' => 'Ngawur', 'kategori' => 'ngawur', ...$data])
            ->assertSessionHasErrors('kategori');

        $this->get(route('katalog.sepeda'))->assertSee(['Sepeda Anak', 'Pacific Crosser'])->assertDontSee('Kunci U-Lock');
        $this->get(route('katalog.aksesori'))->assertSee(['Gembok', 'Kunci U-Lock'])->assertDontSee('Pacific Crosser');
        $this->get(route('admin.produk.index'))->assertSee(['Sarung Tangan', 'Botol Minum', 'Listrik']);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function catalogs(): array
    {
        return [
            'sepeda' => ['katalog.sepeda', 'mtb'],
            'aksesori' => ['katalog.aksesori', 'helm'],
        ];
    }
}
