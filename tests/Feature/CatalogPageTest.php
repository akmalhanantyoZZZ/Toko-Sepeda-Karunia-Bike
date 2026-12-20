<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
