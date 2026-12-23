@foreach($jobs as $job)
<article class="split row">
<p class="dates">@if($job->start_date){{ Carbon\Carbon::createFromFormat('!Y-m',$job->start_date)->translatedFormat('M Y') }} – {{ $job->end_date?Carbon\Carbon::createFromFormat('!Y-m',$job->end_date)->translatedFormat('M Y'):__('site.present') }}@endif</p>
<div><h3>{{ $job->company }}</h3><b>{{ $job->text('role') }}</b><p>{{ $job->text('description') }}</p>
@if(!request()->routeIs('home') && $job->text('highlights'))
<div class="prose"><ul>
@foreach(preg_split('/\R/u', $job->text('highlights')) ?: [] as $highlight)
@if(trim($highlight) !== '')<li>{{ trim($highlight) }}</li>@endif
@endforeach
</ul></div>
@endif</div></article>
@endforeach
