<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CustomerLoginPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_start_google_login_from_login_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk atau Daftar')
            ->assertSee(route('auth.google', ['portal' => 'customer']));
    }

    public function test_quick_login_is_offered_in_local_environment(): void
    {
        $this->app->detectEnvironment(fn (): string => 'local');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('auth.quick'));
    }

    public function test_quick_login_is_hidden_outside_local_environment(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee(route('auth.quick'));
    }

    #[DataProvider('pagesWithStorePhoto')]
    public function test_store_photo_is_served_from_the_project(string $routeName, string $photo): void
    {
        $this->assertFileExists(public_path($photo));

        $this->get(route($routeName))
            ->assertOk()
            ->assertSee(asset($photo))
            ->assertDontSee('googleusercontent.com');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pagesWithStorePhoto(): array
    {
        return [
            'beranda' => ['beranda', 'images/beranda-hero.jpg'],
            'login pelanggan' => ['login', 'images/toko-karunia-bike.jpg'],
            'login admin' => ['admin.login', 'images/toko-karunia-bike.jpg'],
        ];
    }
}
