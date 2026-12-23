<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (app()->isProduction()) {
            config(['app.debug' => false, 'session.secure' => true, 'session.http_only' => true, 'session.encrypt' => true]);
        }
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinute(5)->by(hash_hmac('sha256', (string) $request->ip(), config('app.key')))->response(fn (Request $request, array $headers) => response(__('site.busy', [], $request->route('locale')), 429, $headers)));
    }
}
