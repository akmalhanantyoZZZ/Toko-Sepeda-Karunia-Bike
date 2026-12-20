<?php

namespace Tests\Feature;

use App\Models\StoreSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}
