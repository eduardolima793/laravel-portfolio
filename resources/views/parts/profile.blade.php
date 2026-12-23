@php($profile=App\Models\ProfileSetting::firstOrFail())
@php($paragraphs = preg_split('/\R\h*\R/u', trim($profile->text('bio')), -1, PREG_SPLIT_NO_EMPTY) ?: [])
@if(request()->routeIs('cv'))
    @php($paragraphs = array_slice($paragraphs, 0, 1))
@endif
<section class="split band"><div>
@if($profile->photo_path)<img width="220" src="{{ route('media',[app()->getLocale(),'photo',$profile->id]) }}" alt="">@endif
<h2 class="label">{{ $profile->display_name }}</h2></div>
<div class="profile-narrative">
@foreach($paragraphs as $paragraph)
    <p @class(['statement' => $loop->first])>{{ trim($paragraph) }}</p>
@endforeach
@if(request()->routeIs('cv')&&$profile->cv_approved&&$profile->cv_public_path&&Storage::disk('local')->exists($profile->cv_public_path))
<a class="button mt-6" href="{{ route('media',[app()->getLocale(),'cv',$profile->id]) }}">{{ __('site.download') }} <x-arrow/></a>
@endif</div></section>
@if(isset($aboutProjects) && $aboutProjects->isNotEmpty())
    <section class="band featured-projects" aria-labelledby="about-projects-title">
        <div class="featured-projects-heading">
            <h2 id="about-projects-title">{{ __('home.about_studies') }}</h2>
        </div>
        <div class="featured-projects-grid">
            @foreach($aboutProjects as $project)
                <article class="featured-project">
                    <h3><a href="{{ route('project', [app()->getLocale(), $project->slug]) }}">{{ $project->text('title') }} <x-arrow/></a></h3>
                    <p>{{ $project->text('summary') }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
@isset($jobs)<section class="band"><h2>{{ __('site.experience') }}</h2>@include('parts.jobs')</section>@endisset
@if($skills->count())
<section class="band skills-section" aria-labelledby="skills-heading">
    <h2 id="skills-heading">{{ __('site.skills') }}</h2>
    <div class="skills-groups">
        @foreach($skills as $category => $group)
            <section class="skills-group">
                <h3>{{ $category }}</h3>
                <ul role="list">
                    @foreach($group as $skill)<li>{{ $skill->name }}</li>@endforeach
                </ul>
            </section>
        @endforeach
    </div>
</section>
@endif
@if($education->count())<section class="split band"><h2 class="label">{{ __('site.education') }}</h2><div>
@foreach($education as $course)<div class="mb-6"><h3>{{ $course->institution }}</h3><p>{{ $course->text('degree') }} · {{ $course->start_date }}@if($course->end_date) – {{ $course->end_date }}@endif</p>{{ $course->text('description') }}</div>@endforeach
</div></section>@endif
@if($certificates->count())<section class="split band"><h2 class="label">{{ __('site.certifications') }}</h2><div>
@foreach($certificates as $cert)<p>@if($cert->credential_url)<a href="{{ $cert->credential_url }}">@endif{{ $cert->issuer }} · {{ $cert->title }}@if($cert->credential_url) ↗</a>@endif @if($cert->status==='in_progress') ({{ __('site.in_progress') }})@elseif($cert->achieved_date) · {{ $cert->achieved_date->translatedFormat('M Y') }}@endif</p>@endforeach
</div></section>@endif
