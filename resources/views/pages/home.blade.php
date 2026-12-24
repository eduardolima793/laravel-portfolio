<x-layout :profile="$profile">
<section class="hero engineering-hero">
<div class="lead">
<div class="location">{{ $profile->display_name }} · {{ $profile->text('location') }}</div>
<h1>{{ __('home.role') }}<span>Microsoft Dynamics 365</span></h1>
<p>{{ __('home.intro') }}</p>
</div>
<figure class="architecture-hero">
    <figcaption>{{ __('home.diagram') }}</figcaption>
    <div class="architecture-map">
        <div class="architecture-model">
            <strong>Dynamics 365 · {{ __('home.model_driven') }}</strong>
            <div class="architecture-apps">
                @foreach(['dynamics-sales' => 'Sales', 'dynamics-customer-service' => 'Customer Service', 'dynamics-customer-insights' => 'Marketing'] as $icon => $appName)
                    <div><img src="/architecture-icons/{{ $icon }}.svg" alt="" width="28" height="28"><small>{{ $appName }}</small></div>
                @endforeach
            </div>
        </div>
        <div class="architecture-arrow" aria-hidden="true"></div>
        <div class="architecture-node architecture-core">
            <img src="/architecture-icons/dataverse.svg" alt="" width="42" height="42">
            <div><strong>Dataverse</strong><small>{{ __('home.data') }} · C# plugins</small></div>
        </div>
        <div class="architecture-fork" aria-hidden="true"></div>
        <div class="architecture-output">
            <div class="architecture-node">
                <img src="/architecture-icons/power-automate.svg" alt="" width="37" height="37">
                <div><strong>Power Automate</strong><small>{{ __('home.automation') }}</small></div>
            </div>
            <div class="architecture-node">
                <img src="/architecture-icons/azure-service-bus.svg" alt="" width="37" height="37">
                <div><strong>Azure Cloud</strong><small>Service Bus · Functions</small><small>{{ __('home.events') }}</small></div>
            </div>
        </div>
    </div>
    <a class="architecture-attribution" href="https://learn.microsoft.com/en-us/power-platform/developer/get-started" target="_blank" rel="noopener noreferrer">{{ __('home.reference') }} <span aria-hidden="true">↗</span></a>
</figure>
</section>
@if($projects->isNotEmpty())
    <section class="band featured-projects" aria-labelledby="featured-projects-title">
        <div class="featured-projects-heading">
            <h2 id="featured-projects-title">{{ __('site.selected') }}</h2>
            <a class="textlink" href="{{ route('projects', app()->getLocale()) }}">{{ __('site.view') }} <x-arrow/></a>
        </div>
        <div class="featured-projects-grid">
            @foreach($projects as $project)
                <article class="featured-project">
                    <h3>
                        <a href="{{ route('project', [app()->getLocale(), $project->slug]) }}">
                            {{ $project->text('title') }} <x-arrow/>
                        </a>
                    </h3>
                    <p>{{ $project->text('summary') }}</p>
                    @if($project->technologies)
                        <ul aria-label="{{ __('home.tools') }}" role="list">
                            @foreach($project->technologies as $technology)
                                <li>{{ $technology }}</li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>
    </section>
@endif
<section class="engineering-practice band" aria-labelledby="practice-title">
    <h2 id="practice-title">{{ __('home.practice') }}</h2>
    <div class="engineering-cards">
        @foreach(['dynamics', 'flows', 'azure', 'delivery'] as $area)
            <article>
                <h3>{{ __('home.'.$area.'.title') }}</h3>
                <p>{{ __('home.'.$area.'.body') }}</p>
                <small>{{ __('home.'.$area.'.stack') }}</small>
            </article>
        @endforeach
    </div>
</section>
</x-layout>
