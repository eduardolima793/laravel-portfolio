<x-layout :profile="$profile" :item="$item" :available-locales="$availableLocales">
<article class="reading">
<a class="textlink" href="{{ route($article?'journal':'projects',app()->getLocale()) }}">← {{ __('site.'.($article?'journal':'projects')) }}</a>
<h1>{{ $item->text('title') }}</h1>
<p class="dates">{{ $article?$item->published_at->translatedFormat('j M Y'):implode(' · ',$item->technologies??[]) }}</p>
@if($item->cover_path)<img class="cover" src="{{ route('media',[app()->getLocale(),request()->route()->getName(),$item->id]) }}" alt="">@endif
<p class="statement">{{ $item->text($article?'excerpt':'summary') }}</p>
<div class="prose">{!! $content['html'] !!}</div>
@if($content['steps'])
<figure class="project-workflow" aria-labelledby="workflow-title">
    <figcaption><h2 id="workflow-title">{{ __('home.workflow') }}</h2></figcaption>
    <ol role="list">
        @foreach($content['steps'] as $step)
            <li><div><strong>{{ $step['title'] }}</strong><p>{{ $step['description'] }}</p></div></li>
        @endforeach
    </ol>
</figure>
@endif
@if($item->attachment_path)
<p><a class="textlink" href="{{ route('media',[app()->getLocale(),$article?'article-pdf':'project-pdf',$item->id]) }}">{{ __('site.attachment') }} <x-arrow/></a></p>
@endif
@if($article)<label>{{ __('site.share') }}<input readonly value="{{ url()->current() }}"></label>
@else
@foreach(['external_url'=>'external','repository_url'=>'repo'] as $field=>$label)
@if($item->$field)<a class="textlink mr-5" href="{{ $item->$field }}">{{ __('site.'.$label) }} <x-arrow/></a>@endif
@endforeach
@endif</article></x-layout>
