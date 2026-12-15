<?php

namespace App\Providers;


use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;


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
        Paginator::useBootstrap();

        // Public appointment form: stop bots from flooding the clinic inbox.
        RateLimiter::for('appointment-form', function (Request $request) {
            $tooMany = fn () => back()
                ->withErrors(['name' => 'Trop de demandes envoyées. Veuillez réessayer plus tard.'])
                ->withInput();

            return [
                Limit::perMinute(3)->by($request->ip())->response($tooMany),
                Limit::perDay(20)->by($request->ip())->response($tooMany),
            ];
        });

        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }
    }
}
