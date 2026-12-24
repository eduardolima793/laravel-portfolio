@props(['profile','item'=>null,'availableLocales'=>null])
@php
$locale=app()->getLocale();
$localeTags=config('app.site_locales');
$availableLocales??=array_keys($localeTags);
$name=request()->route()->getName();
$current=$name==='article'?'journal':($name==='project'?'projects':$name);
$links=['about','experience','projects','journal','contact'];
$query=request()->integer('page')>1?['page'=>request()->integer('page')]:[];
$to=fn($lang)=>route($name,['locale'=>$lang,...($item?['slug'=>$item->slug]:[]),...$query]);
$canonical=$to($locale);
$title=$name==='home'?$profile->display_name.' · '.__('home.role').' · Dynamics 365':(($item?($item->text('seo_title')?:$item->text('title')):__('site.'.$name)).' — '.$profile->display_name);
$description=$name==='home'?__('home.intro'):($item?($item->text('seo_description')?:$item->text($name==='article'?'excerpt':'summary')):__('site.'.$name).' · '.$profile->text('seo_description'));
@endphp
<!doctype html>
<html lang="{{ $localeTags[$locale] }}" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }}</title>
<meta name="description" content="{{ Str::limit($description,170) }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ Str::limit($description,170) }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ $name==='article'?'article':'website' }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach($availableLocales as $lang)
<link rel="alternate" hreflang="{{ $localeTags[$lang] }}" href="{{ $to($lang) }}">
@endforeach
<link rel="icon" href="/mark.svg" type="image/svg+xml">
@include('parts.theme-head')
@vite(['resources/css/app.css', 'resources/js/theme.js'])
</head>
<body @class(['site-shell', 'home-shell' => $name === 'home'])>
<a href="#main" class="skip">{{ __('site.skip') }}</a>
<header class="wrap flex items-center justify-between">
<a class="brand flex items-center" href="{{ route('home',$locale) }}" aria-label="{{ $profile->display_name }} · {{ __('site.home') }}"><b aria-hidden="true">EL<span>.</span></b></a>
<nav class="desktop flex items-center" aria-label="{{ __('site.menu') }}">
@foreach($links as $link)
<a @if($link===$current) aria-current="page" @endif href="{{ route($link,$locale) }}">{{ __('site.'.$link) }}</a>
@endforeach
</nav>
<div class="site-actions">
@include('parts.language')
<button type="button" class="theme-toggle" data-theme-toggle
    data-light="{{ __('automation.theme_light') }}" data-dark="{{ __('automation.theme_dark') }}" hidden>
    <svg class="theme-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="19" height="19" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/></svg>
    <svg class="theme-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="19" height="19" aria-hidden="true"><path d="M20.7 14.2A8.8 8.8 0 0 1 9.8 3.3 8.9 8.9 0 1 0 20.7 14.2Z"/></svg>
</button>
<button type="button" class="motion-toggle" data-motion-toggle
    data-pause="{{ __('automation.motion_pause') }}" data-play="{{ __('automation.motion_resume') }}" hidden>
    <svg class="motion-pause" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5v14m6-14v14"/></svg>
    <svg class="motion-play" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 5l11 7-11 7z"/></svg>
</button>
<details class="mobile"><summary aria-label="{{ __('site.menu') }}"><i></i><i></i></summary>
<nav aria-label="{{ __('site.menu') }}">
@foreach($links as $link)<a @if($link===$current) aria-current="page" @endif href="{{ route($link,$locale) }}">{{ __('site.'.$link) }} <x-arrow/></a>@endforeach
</nav></details>
</div>
</header>
<main id="main" class="wrap site-main">
@include('parts.section-rail')
{{ $slot }}
</main>
<footer class="wrap flex items-center flex-wrap gap-6">
<span class="mr-auto">© {{ date('Y') }} {{ $profile->display_name }}</span>
@include('parts.social')
<a href="{{ route('privacy',$locale) }}">{{ __('site.privacy') }}</a>
</footer>
</body></html>
