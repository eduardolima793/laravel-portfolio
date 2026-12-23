<nav class="language flex gap-2" aria-label="{{ __('site.language') }}">
@foreach($localeTags as $lang => $tag)
@if($lang===$locale)<strong aria-current="true">{{ strtoupper($lang) }}</strong>
@else<a lang="{{ $tag }}" href="{{ in_array($lang,$availableLocales,true)?$to($lang):route($current,$lang) }}">{{ strtoupper($lang) }}</a>@endif
@endforeach
</nav>
