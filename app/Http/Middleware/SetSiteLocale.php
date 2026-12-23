<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetSiteLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale');
        abort_unless(is_string($locale) && array_key_exists($locale, config('app.site_locales')), 404);
        app()->setLocale($locale);

        return $next($request);
    }
}
