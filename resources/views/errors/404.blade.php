@php
    $localeTags = config('app.site_locales');
    $requested = request()->segment(1);
    $lang = isset($localeTags[$requested]) ? $requested : 'en';
@endphp
<!doctype html><html lang="{{ $localeTags[$lang] }}" data-theme="dark"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>404 · Eduardo Lima</title>@include('parts.theme-head')@vite(['resources/css/app.css', 'resources/js/theme.js'])<body class="site-shell"><main class="wrap site-main">@include('parts.section-rail')<h1>404</h1><h2>{{ __('site.not_found',[],$lang) }}</h2><a class="textlink" href="/{{ $lang }}">← {{ __('site.back',[],$lang) }}</a></main></body></html>
