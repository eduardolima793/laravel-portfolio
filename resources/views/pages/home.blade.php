<x-layout :profile="$profile">
    <section class="signal-hero" data-signal-hero>
        @include('parts.signal-backdrop')
        <div class="signal-intro">
            <p class="signal-location">{{ $profile->display_name }} <span>·</span> {{ $profile->text('location') }}</p>
            <h1>{{ __('home.role') }}<span>Microsoft Dynamics 365</span></h1>
            <p>{{ __('automation.lead') }}</p>
            <a class="signal-cv" href="{{ route('cv', app()->getLocale()) }}">{{ __('site.resume') }} <x-arrow/></a>
        </div>
        @include('parts.workflow')
    </section>

    @if($projects->isNotEmpty())
        <section class="signal-projects" aria-labelledby="featured-projects-title">
            <div class="signal-section-heading">
                <h2 id="featured-projects-title">{{ __('site.selected') }}</h2>
                <a class="signal-link" href="{{ route('projects', app()->getLocale()) }}">{{ __('automation.all') }} <x-arrow/></a>
            </div>
            <div class="signal-project-grid">
                @foreach($projects as $project)
                    <article class="signal-project">
                        <h3><a href="{{ route('project', [app()->getLocale(), $project->slug]) }}">{{ $project->text('title') }} <x-arrow/></a></h3>
                        <p>{{ $project->text('summary') }}</p>
                        @if($project->technologies)
                            <ul aria-label="{{ __('home.tools') }}" role="list">
                                @foreach(array_slice($project->technologies, 0, 4) as $technology)
                                    <li>{{ $technology }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="signal-practice" aria-labelledby="practice-title">
        <div class="signal-section-heading">
            <h2 id="practice-title">{{ __('home.practice') }}</h2>
        </div>
        <div class="signal-practice-grid">
            @foreach(['dynamics', 'flows', 'azure', 'delivery'] as $area)
                <article>
                    <h3>{{ __('home.'.$area.'.title') }}</h3>
                    <p>{{ __('home.'.$area.'.body') }}</p>
                    <small>{{ __('home.'.$area.'.stack') }}</small>
                </article>
            @endforeach
        </div>
        <details class="signal-architecture">
            <summary>{{ __('automation.architecture') }}</summary>
            @include('parts.microsoft-architecture')
        </details>
    </section>
</x-layout>
