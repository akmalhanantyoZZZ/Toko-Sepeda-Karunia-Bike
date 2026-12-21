<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\AksesoriSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessorySeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_accessory_is_shown_in_the_accessory_catalog(): void
    {
        $this->seed();

        $this->get(route('katalog.aksesori'))->assertOk()->assertSee('Helm Pacific');
        $this->get(route('katalog.sepeda'))->assertOk()->assertDontSee('Helm Pacific');
    }

    public function test_running_the_accessory_seeder_again_changes_nothing(): void
    {
        $this->seed(AksesoriSeeder::class);
        $helm = Product::query()->sole();
        $helm->update(['harga' => 300000, 'stok' => 1]);

        $this->seed(AksesoriSeeder::class);

        $this->assertDatabaseCount('products', 1);
        $this->assertDatabaseHas('products', ['id' => $helm->id, 'harga' => 300000, 'stok' => 1]);
    }
}
