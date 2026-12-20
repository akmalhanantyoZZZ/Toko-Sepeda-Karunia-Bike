<?php

namespace App\Providers;

use App\Models\StoreSetting;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'Pelanggan.*'], function (ViewContract $view): void {
            $view->with('toko', StoreSetting::aktif());
        });
    }
}
