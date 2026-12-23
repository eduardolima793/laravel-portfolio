<x-layout :profile="$profile"><h1>{{ __('site.journal') }}</h1>@include('parts.posts')
<nav class="flex justify-between my-10">@if($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← {{ __('site.previous') }}</a>@endif
@if($posts->nextPageUrl())<a class="ml-auto" href="{{ $posts->nextPageUrl() }}">{{ __('site.next') }} →</a>@endif</nav></x-layout>
