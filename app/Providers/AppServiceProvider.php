<?php

namespace App\Providers;

use App\Support\SiteSettingsManager;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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
    public function boot(SiteSettingsManager $siteSettings): void
    {
        $siteSettings->applyToConfig();

        RateLimiter::for('login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(
                Str::transliterate(Str::lower($request->string('email')->toString())).'|'.$request->ip()
            );
        });

        RateLimiter::for('contact', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('wa-click', function (Request $request): Limit {
            return Limit::perMinute(60)->by($request->ip());
        });
    }
}
