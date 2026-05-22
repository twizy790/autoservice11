<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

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
        view()->composer('*', function ($view) {
            $settings = null;

            try {
                if (Schema::hasTable('site_settings')) {
                    $settings = SiteSetting::current();
                }
            } catch (Throwable) {
                $settings = null;
            }

            $view->with('siteSettings', $settings);
        });
    }
}
