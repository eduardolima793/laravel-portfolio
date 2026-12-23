@forelse($posts as $entry)
<x-entry :entry="$entry" type="article"/>
@empty<p class="empty">{{ __('site.empty_journal') }}</p>@endforelse
