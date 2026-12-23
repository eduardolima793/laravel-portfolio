@props(['entry','type'])
<a class="row split entry" href="{{ route($type,[app()->getLocale(),$entry->slug]) }}">
<div class="dates">
@if($type==='article'){{ $entry->published_at->translatedFormat('j M Y') }}@else{{ implode(' · ',$entry->technologies??[]) }}@endif
</div>
<div>
@if($entry->cover_path)<img class="cover" src="{{ route('media',[app()->getLocale(),$type,$entry->id]) }}" alt="" loading="lazy">@endif
<h3 class="flex justify-between gap-5">{{ $entry->text('title') }} <x-arrow/></h3>
<p>{{ $entry->text($type==='article'?'excerpt':'summary') }}</p></div></a>
