<?php

namespace Tests\Feature;

use Tests\TestCase;

class AdminProdukPreviewTest extends TestCase
{
    public function test_product_preview_renders_static_figma_sample(): void
    {
        $this->get(route('admin.produk.preview'))
            ->assertOk()
            ->assertSee('Manajemen Produk')
            ->assertSee('Sepeda (12)')
            ->assertSee('Aksesori (24)')
            ->assertSee('Polygon Xtrada 7 2026')
            ->assertSee('Polygon Strattos S5 Disc')
            ->assertSee('Hendra Wijaya');
    }
}
