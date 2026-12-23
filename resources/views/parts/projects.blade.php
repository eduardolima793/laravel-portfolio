@forelse($projects as $entry)
<x-entry :entry="$entry" type="project"/>
@empty<p class="empty">{{ __('site.empty_projects') }}</p>@endforelse
