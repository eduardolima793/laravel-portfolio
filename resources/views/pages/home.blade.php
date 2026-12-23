@php($profile=App\Models\ProfileSetting::firstOrFail())
<x-layout>
<section class="hero engineering-hero">
<div class="lead">
<div class="location">{{ $profile->display_name }} · {{ $profile->text('location') }}</div>
<h1>{{ __('home.role') }}<span>Microsoft Dynamics 365</span></h1>
<p>{{ __('home.intro') }}</p>
<div class="flex flex-wrap gap-3">
<a class="button" href="{{ route('experience',app()->getLocale()) }}">{{ __('site.experience') }} <x-arrow/></a>
<a class="button secondary" href="{{ route('cv',app()->getLocale()) }}">{{ __('site.resume') }} <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 2h8l4 4v12H4zM11 2v5h5M7 10h6M7 13h5"/></svg></a>
</div>
<div class="hero-social">@include('parts.social')</div>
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
<section class="band engineering-example" aria-labelledby="example-title">
    <div>
        <h2 id="example-title">{{ __('home.diagram') }}</h2>
        <p>{{ __('home.example') }}</p>
        <a class="textlink" href="{{ route('experience', app()->getLocale()) }}">{{ __('site.all') }} <x-arrow/></a>
    </div>
    <ol class="engineering-flow">
        @foreach(['intake' => 'Dynamics 365', 'rules' => 'Dataverse · C#', 'automation' => 'Power Automate', 'integration' => 'Azure Service Bus · Functions'] as $step => $tool)
            <li><div><strong>{{ $tool }}</strong><p>{{ __('home.steps.'.$step) }}</p></div></li>
        @endforeach
    </ol>
</section>
<section class="split band"><h2 class="label">{{ __('site.intro') }}</h2>
<div><p class="statement">{{ Str::before($profile->text('bio'), "\n") }}</p>
<a class="textlink" href="{{ route('about',app()->getLocale()) }}">{{ __('site.more') }} <x-arrow/></a></div>
</section>
@if($jobs->count())<section class="band"><h2>{{ __('site.recent') }}</h2>@include('parts.jobs')<a class="textlink" href="{{ route('experience',app()->getLocale()) }}">{{ __('site.all') }} <x-arrow/></a></section>@endif
@if($posts->count())<section class="band"><h2>{{ __('site.latest') }}</h2>@include('parts.posts')</section>@endif
</x-layout>
