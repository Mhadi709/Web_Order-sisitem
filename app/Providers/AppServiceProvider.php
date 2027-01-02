<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        $identity = static function (Request $request): string {
            $userId = $request->user()?->getAuthIdentifier()
                ?? $request->session()->get('email_verification_user_id')
                ?? $request->session()->getId();

            return $userId.'|'.$request->ip();
        };

        RateLimiter::for('email-verification', static fn (Request $request): array => [
            Limit::perMinute(10)->by('account:'.$identity($request)),
            Limit::perMinute(30)->by('ip:'.$request->ip()),
        ]);

        RateLimiter::for('email-verification-resend', static fn (Request $request): array => [
            Limit::perMinute(3)->by('account:'.$identity($request)),
            Limit::perMinute(10)->by('ip:'.$request->ip()),
        ]);
    }
}
