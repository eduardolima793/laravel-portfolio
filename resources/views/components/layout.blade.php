@props(['item'=>null,'availableLocales'=>null])
@php
$locale=app()->getLocale();
$localeTags=config('app.site_locales');
$availableLocales??=array_keys($localeTags);
$profile=App\Models\ProfileSetting::firstOrFail();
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
<html lang="{{ $localeTags[$locale] }}">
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
@vite('resources/css/app.css')
</head>
<body>
<a href="#main" class="skip">{{ __('site.skip') }}</a>
<header class="wrap flex items-center justify-between">
<a class="brand flex items-center" href="{{ route('home',$locale) }}" aria-label="{{ $profile->display_name }} · {{ __('site.home') }}"><b aria-hidden="true">EL<span>.</span></b></a>
<nav class="desktop flex items-center">
@foreach($links as $link)
<a @if($link===$current) aria-current="page" @endif href="{{ route($link,$locale) }}">{{ __('site.'.$link) }}</a>
@endforeach
</nav>
<div class="flex items-center gap-6">
@include('parts.language')
<details class="mobile"><summary aria-label="{{ __('site.menu') }}"><i></i><i></i></summary>
<nav>
@foreach($links as $link)<a href="{{ route($link,$locale) }}">{{ __('site.'.$link) }} <x-arrow/></a>@endforeach
</nav></details>
</div>
</header>
<main id="main" class="wrap">
{{ $slot }}
@if($name!=='contact')
<section class="band flex justify-between items-center flex-wrap gap-6"><h2>{{ __('site.hello') }}</h2><a class="button" href="{{ route('contact',$locale) }}">{{ __('site.talk') }} <x-arrow/></a></section>
@endif
</main>
<footer class="wrap flex items-center flex-wrap gap-6">
<span class="mr-auto">© {{ date('Y') }} {{ $profile->display_name }}</span>
@include('parts.social')
<a href="{{ route('privacy',$locale) }}">{{ __('site.privacy') }}</a>
@include('parts.language')
</footer>
</body></html>
